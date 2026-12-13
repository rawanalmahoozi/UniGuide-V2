<?php

namespace App\Http\Controllers\Manage;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;

class ActivityController extends Controller
{
    public function index()
    {
        return view('manage.activity', ['logs' => ActivityLog::with('user')->latest()->paginate(30)]);
    }
}
