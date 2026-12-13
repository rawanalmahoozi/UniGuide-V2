<?php

use App\Models\ChangeRequest;
use App\Models\College;
use App\Models\Major;
use App\Models\University;
use App\Models\User;
use App\Models\student_responses;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

function makeUniversity(string $name = 'University of Bahrain', string $type = 'public'): University
{
    $uni = University::create(['name' => $name, 'type' => $type, 'overview' => 'Old overview']);
    $college = College::create(['university_id' => $uni->id, 'name' => 'College of IT']);
    Major::create(['college_id' => $college->id, 'name' => 'Cybersecurity', 'description' => 'About cyber', 'Skills' => ['Networking']]);

    return $uni;
}

function admin(): User
{
    return User::factory()->create(['role' => 'admin']);
}

function rep(University $uni): User
{
    return User::factory()->create(['role' => 'university', 'university_id' => $uni->id]);
}

// ---------- Public site ----------

it('lists universities from the database on the homepage', function () {
    makeUniversity();
    makeUniversity('Gulf University', 'private');

    $this->get('/')->assertOk()->assertSee('University of Bahrain')->assertSee('Gulf University');
});

it('opens university, college and major pages', function () {
    $uni = makeUniversity();
    $this->get('/university/'.$uni->slug)->assertOk()->assertSee('College of IT');
    $this->get('/university/University of Bahrain')->assertRedirect('/university/university-of-bahrain');
    $this->get('/major/'.Major::first()->id)->assertOk()->assertSee('About cyber');
});

it('shows the site in Arabic and falls back to English content', function () {
    $uni = makeUniversity();
    $this->get('/language/ar');
    $this->get('/university/'.$uni->slug)->assertOk()->assertSee('dir="rtl"', false)->assertSee('Old overview');
});

it('filters scholarships by average', function () {
    \App\Models\Scholarship::create(['name' => 'High', 'min_gpa' => 95]);
    \App\Models\Scholarship::create(['name' => 'Medium', 'min_gpa' => 85]);

    $this->get('/scholarships?gpa=90')->assertOk()->assertSee('Medium')->assertDontSee('>High<', false);
    $this->get('/scholarships?gpa=500')->assertSessionHasErrors('gpa');
});

// ---------- AI features ----------

function answers(): array
{
    return collect(config('questionnaire.questions'))->pluck('trait')->mapWithKeys(fn ($t) => [$t => 0.5])->all();
}

it('saves feedback to the student who took the quiz, not the latest row', function () {
    Http::fake(['*' => Http::response(['final_recommendation' => 'Cybersecurity', 'method_used' => 'cosine',
        'top_3' => [['Major' => 'Cybersecurity', 'Percentage' => 90]], 'decision_tree_suggestion' => 'IT'])]);

    $this->post('/predict', answers())->assertOk()->assertSee('Cybersecurity');
    $mine = student_responses::latest('id')->first();

    student_responses::create(answers() + ['recommended_major' => 'Law']); // another student

    $this->postJson('/feedback', ['chosen_majors' => ['Cybersecurity']])->assertJson(['success' => true]);
    expect($mine->fresh()->chosen_major)->toBe('Cybersecurity');
    expect(student_responses::latest('id')->first()->chosen_major)->toBeNull();
});

it('shows a friendly message when the AI service is down', function () {
    Http::fake(['*' => Http::response(null, 500)]);
    $this->from('/find-your-major')->post('/predict', answers())->assertRedirect('/find-your-major')->assertSessionHas('error');
});

it('answers major questions from the database when the AI is down', function () {
    makeUniversity();
    Http::fake(['*' => Http::response(['answer' => "Sorry, I'm having trouble thinking right now."])]);

    $this->postJson('/chatbot', ['message' => 'what is cybersecurity'])->assertJsonFragment(['answer' => "Cybersecurity:\nAbout cyber"]);
    expect(\App\Models\ChatbotLog::first()->handled_by)->toBe('explain');
});

// ---------- Management & review workflow ----------

it('requires sign in for the management area', function () {
    $this->get('/manage')->assertRedirect('/login');
});

it('lets staff sign in, and blocks deactivated accounts', function () {
    $u = User::factory()->create(['role' => 'admin', 'password' => 'secret12345']);
    $this->post('/login', ['email' => $u->email, 'password' => 'secret12345'])->assertRedirect('/manage');
    auth()->logout();

    $u->update(['is_active' => false]);
    $this->post('/login', ['email' => $u->email, 'password' => 'secret12345'])->assertSessionHasErrors('email');
});

it('sends a representative edit to review instead of publishing it', function () {
    $uni = makeUniversity();

    $this->actingAs(rep($uni))
        ->put("/manage/universities/{$uni->slug}", ['overview' => 'New overview'])
        ->assertSessionHas('success');

    expect($uni->fresh()->overview)->toBe('Old overview');
    $cr = ChangeRequest::first();
    expect($cr->status)->toBe('pending')
        ->and($cr->payload)->toBe(['overview' => 'New overview'])
        ->and($cr->original)->toBe(['overview' => 'Old overview']);
});

it('publishes the change when an admin approves it', function () {
    $uni = makeUniversity();
    $this->actingAs(rep($uni))->put("/manage/universities/{$uni->slug}", ['overview' => 'New overview']);
    $cr = ChangeRequest::first();

    $this->actingAs($admin = admin())->post("/manage/reviews/{$cr->id}/approve")->assertRedirect();

    expect($uni->fresh()->overview)->toBe('New overview')
        ->and($uni->fresh()->verified_at)->not->toBeNull()
        ->and($cr->fresh()->status)->toBe('approved')
        ->and($cr->fresh()->reviewer_id)->toBe($admin->id);
});

it('requires a note to reject and leaves live data unchanged', function () {
    $uni = makeUniversity();
    $this->actingAs(rep($uni))->put("/manage/universities/{$uni->slug}", ['overview' => 'Wrong']);
    $cr = ChangeRequest::first();

    $this->actingAs(admin())->post("/manage/reviews/{$cr->id}/reject")->assertSessionHasErrors('note');
    $this->post("/manage/reviews/{$cr->id}/reject", ['note' => 'Please cite the source'])->assertRedirect();

    expect($cr->fresh()->status)->toBe('rejected')->and($uni->fresh()->overview)->toBe('Old overview');
});

it('lets a representative propose a new program, created only on approval', function () {
    $uni = makeUniversity();
    $college = $uni->colleges->first();

    $this->actingAs(rep($uni))->post("/manage/universities/{$uni->slug}/majors", [
        'college_id' => $college->id, 'name' => 'Data Science',
        'study_plan' => "Year 1: Foundations\nYear 2: Statistics", 'skills' => "Python\nSQL",
    ]);
    expect(Major::where('name', 'Data Science')->exists())->toBeFalse();

    $this->actingAs(admin())->post('/manage/reviews/'.ChangeRequest::first()->id.'/approve');
    $major = Major::where('name', 'Data Science')->first();
    expect($major->Study_Plan)->toBe(['Year 1' => 'Foundations', 'Year 2' => 'Statistics'])
        ->and($major->Skills)->toBe(['Python', 'SQL']);
});

it('stops a representative from editing another university', function () {
    $mine = makeUniversity();
    $other = makeUniversity('Gulf University', 'private');

    $this->actingAs(rep($mine))->get("/manage/universities/{$other->slug}/edit")->assertForbidden();
    $this->put("/manage/universities/{$other->slug}", ['overview' => 'x'])->assertForbidden();
    $this->put("/manage/universities/{$mine->slug}", ['overview' => 'Mine']);
    $this->post('/manage/reviews/'.ChangeRequest::first()->id.'/approve')->assertForbidden();
    expect($mine->fresh()->overview)->toBe('Old overview');
    $this->get('/manage/users')->assertForbidden();
});

it('applies admin edits immediately and logs them', function () {
    $uni = makeUniversity();
    $this->actingAs(admin())->put("/manage/universities/{$uni->slug}", [
        'name' => $uni->name, 'type' => 'public', 'overview' => 'Direct edit',
    ]);

    expect($uni->fresh()->overview)->toBe('Direct edit')
        ->and(ChangeRequest::count())->toBe(0)
        ->and(\App\Models\ActivityLog::where('action', 'updated')->exists())->toBeTrue();
});

it('renders every management page for an admin', function () {
    $uni = makeUniversity();
    $this->actingAs(rep($uni))->put("/manage/universities/{$uni->slug}", ['overview' => 'Pending one']);
    $this->actingAs(admin());

    foreach (['/manage', '/manage/reviews', '/manage/reviews/1', '/manage/universities', "/manage/universities/{$uni->slug}/edit",
              '/manage/universities/create', "/manage/universities/{$uni->slug}/majors/create", '/manage/majors/1/edit',
              '/manage/colleges/1/edit', '/manage/scholarships', '/manage/scholarships/create', '/manage/users',
              '/manage/users/create', '/manage/activity', '/manage/insights', '/manage/sign-ups'] as $url) {
        $this->get($url)->assertOk();
    }
});

it('renders the representative dashboard', function () {
    $uni = makeUniversity();
    $this->actingAs(rep($uni))->get('/manage')->assertOk()->assertSee('University of Bahrain');
});

// ---------- University sign-up ----------

it('lets a new university sign up and only creates the account after approval', function () {
    $this->get('/register')->assertOk();
    $this->post('/register', [
        'listed' => 'no', 'university_name' => 'Example Tech University', 'type' => 'private',
        'website' => 'https://example.edu.bh', 'contact_name' => 'Sara Ali', 'email' => 'sara@example.edu.bh',
        'password' => 'Password1234', 'password_confirmation' => 'Password1234',
    ])->assertRedirect('/register/done');

    // Not approved yet: can't sign in, university doesn't exist.
    expect(University::where('name', 'Example Tech University')->exists())->toBeFalse();
    $this->post('/login', ['email' => 'sara@example.edu.bh', 'password' => 'Password1234'])->assertSessionHasErrors('email');

    $app = \App\Models\UniversityApplication::first();
    $this->actingAs(admin())->post("/manage/sign-ups/{$app->id}/approve")->assertRedirect();
    auth()->logout();

    $uni = University::where('name', 'Example Tech University')->first();
    expect($uni)->not->toBeNull()->and($uni->type)->toBe('private');
    $this->post('/login', ['email' => 'sara@example.edu.bh', 'password' => 'Password1234'])->assertRedirect('/manage');
    expect(auth()->user()->university_id)->toBe($uni->id);
});

it('links a sign-up to a university that is already listed', function () {
    $uni = makeUniversity();
    $this->post('/register', [
        'listed' => 'yes', 'university_id' => $uni->id, 'contact_name' => 'Ali', 'email' => 'ali@uob.edu.bh',
        'password' => 'Password1234', 'password_confirmation' => 'Password1234',
    ]);
    $this->actingAs(admin())->post('/manage/sign-ups/'.\App\Models\UniversityApplication::first()->id.'/approve');

    expect(University::count())->toBe(1)
        ->and(User::where('email', 'ali@uob.edu.bh')->first()->university_id)->toBe($uni->id);
});

it('rejects duplicate sign-ups and needs a note to reject', function () {
    $data = ['listed' => 'no', 'university_name' => 'New U', 'type' => 'public', 'contact_name' => 'A',
        'email' => 'a@newu.bh', 'password' => 'Password1234', 'password_confirmation' => 'Password1234'];
    $this->post('/register', $data);
    $this->post('/register', $data)->assertSessionHasErrors('email');

    $app = \App\Models\UniversityApplication::first();
    $this->actingAs(admin())->post("/manage/sign-ups/{$app->id}/reject")->assertSessionHasErrors('note');
    $this->post("/manage/sign-ups/{$app->id}/reject", ['note' => 'Please use your university email'])->assertRedirect();
    expect($app->fresh()->status)->toBe('rejected')->and(User::where('email', 'a@newu.bh')->exists())->toBeFalse();
});

it('does not let a university representative see sign-ups', function () {
    $this->actingAs(rep(makeUniversity()))->get('/manage/sign-ups')->assertForbidden();
});

// ---------- Program videos ----------

it('uploads an explanatory video with a program edit', function () {
    $uni = makeUniversity();
    $major = Major::first();
    $video = \Illuminate\Http\UploadedFile::fake()->create('intro.mp4', 500, 'video/mp4');

    $this->actingAs(admin())->put("/manage/majors/{$major->id}", [
        'college_id' => $major->college_id, 'name' => $major->name, 'description' => 'About cyber', 'video_file' => $video,
    ])->assertSessionHas('success');

    $path = $major->fresh()->video_link;
    expect($path)->toStartWith('Videos/uploads/')->and(is_file(public_path($path)))->toBeTrue();
    $this->get("/major/{$major->id}")->assertSee($path);

    $this->put("/manage/majors/{$major->id}", ['college_id' => $major->college_id, 'name' => $major->name, 'remove_video' => 1]);
    expect($major->fresh()->video_link)->toBeNull();
    @unlink(public_path($path));
});

it('deletes the uploaded video when a representative’s change is rejected', function () {
    $uni = makeUniversity();
    $major = Major::first();
    $this->actingAs(rep($uni))->put("/manage/majors/{$major->id}", [
        'college_id' => $major->college_id, 'name' => $major->name, 'description' => 'About cyber',
        'video_file' => \Illuminate\Http\UploadedFile::fake()->create('intro.mp4', 200, 'video/mp4'),
    ]);
    $cr = ChangeRequest::first();
    $path = $cr->payload['video_link'];
    expect(is_file(public_path($path)))->toBeTrue()->and($major->fresh()->video_link)->toBeNull();

    $this->actingAs(admin())->post("/manage/reviews/{$cr->id}/reject", ['note' => 'Video is blurry']);
    expect(is_file(public_path($path)))->toBeFalse();
});
