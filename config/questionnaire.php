<?php

/*
|--------------------------------------------------------------------------
| "Find Your Perfect Major" questionnaire
|--------------------------------------------------------------------------
| Previously all 21 questions were written out by hand in questionnaire.blade.php
| (626 lines). They now live here, in English and Arabic, and the view loops over them.
|
| - 'trait' is the form field name sent to the Python AI service. Do not rename it.
| - Every question uses the same five answer values, in the same order as 'options'.
*/

return [

    'values' => ['0.1', '0.3', '0.5', '0.8', '1.0'],

    'questions' => [
        [
            'trait' => 'math',
            'en' => 'How do you feel about working with numbers, equations or calculations?',
            'ar' => 'ما شعورك تجاه التعامل مع الأرقام والمعادلات والعمليات الحسابية؟',
            'options' => [
                ['en' => 'I avoid them as much as possible', 'ar' => 'أتجنبها قدر الإمكان'],
                ['en' => 'I can handle basic maths but nothing complex', 'ar' => 'أستطيع التعامل مع الرياضيات الأساسية فقط'],
                ['en' => "I'm comfortable with maths when needed", 'ar' => 'أتعامل مع الرياضيات بارتياح عند الحاجة'],
                ['en' => 'I genuinely enjoy maths and find it satisfying', 'ar' => 'أستمتع فعلاً بالرياضيات وأجدها مُرضية'],
                ['en' => 'I love maths, the harder the better', 'ar' => 'أحب الرياضيات، وكلما كانت أصعب كان أفضل'],
            ],
        ],
        [
            'trait' => 'creativity',
            'en' => 'When given a free task, how do you typically approach it?',
            'ar' => 'عندما تُكلَّف بمهمة مفتوحة دون تعليمات محددة، كيف تتعامل معها عادةً؟',
            'options' => [
                ['en' => 'I feel lost and I prefer clear instructions', 'ar' => 'أشعر بالضياع وأفضّل التعليمات الواضحة'],
                ['en' => 'I follow examples rather than creating something new', 'ar' => 'أتبع أمثلة جاهزة بدلاً من ابتكار شيء جديد'],
                ['en' => 'I add small creative touches here and there', 'ar' => 'أضيف لمسات إبداعية بسيطة هنا وهناك'],
                ['en' => 'I enjoy coming up with original ideas', 'ar' => 'أستمتع بابتكار أفكار أصيلة'],
                ['en' => 'I thrive on full creative freedom', 'ar' => 'أتألق عندما أحصل على حرية إبداعية كاملة'],
            ],
        ],
        [
            'trait' => 'problem_solving',
            'en' => "You're stuck on a difficult problem. What would you normally do?",
            'ar' => 'واجهتك مشكلة صعبة وتوقفت عندها. ماذا تفعل عادةً؟',
            'options' => [
                ['en' => 'I ask someone else to handle it', 'ar' => 'أطلب من شخص آخر أن يتولاها'],
                ['en' => 'I try a couple of things then give up', 'ar' => 'أجرب بعض الحلول ثم أستسلم'],
                ['en' => 'I work through it step by step', 'ar' => 'أعمل على حلها خطوة بخطوة'],
                ['en' => 'I enjoy the challenge and try multiple approaches', 'ar' => 'أستمتع بالتحدي وأجرب عدة طرق'],
                ['en' => "I can't stop until I've figured it out", 'ar' => 'لا أتوقف حتى أجد الحل'],
            ],
        ],
        [
            'trait' => 'communication_skills',
            'en' => 'How comfortable are you speaking or presenting ideas to others?',
            'ar' => 'إلى أي مدى ترتاح للتحدث أمام الآخرين أو عرض أفكارك عليهم؟',
            'options' => [
                ['en' => 'Very uncomfortable. I prefer working quietly alone', 'ar' => 'لا أرتاح أبداً، وأفضّل العمل بهدوء وحدي'],
                ['en' => "I manage when I have to, but I don't enjoy it", 'ar' => 'أتدبر الأمر عند الضرورة لكنني لا أستمتع به'],
                ['en' => 'I communicate fine in most situations', 'ar' => 'أتواصل بشكل جيد في معظم المواقف'],
                ['en' => "I'm confident and clear when talking to people", 'ar' => 'أكون واثقاً وواضحاً عند التحدث مع الناس'],
                ['en' => 'I love expressing ideas and connecting with people', 'ar' => 'أحب التعبير عن الأفكار والتواصل مع الناس'],
            ],
        ],
        [
            'trait' => 'technology_interest',
            'en' => 'How do you feel about computers, software, and technology in general?',
            'ar' => 'ما شعورك تجاه الحواسيب والبرمجيات والتقنية بشكل عام؟',
            'options' => [
                ['en' => 'I use technology only when I absolutely have to', 'ar' => 'أستخدم التقنية فقط عند الضرورة القصوى'],
                ['en' => "I know the basics but don't go deeper", 'ar' => 'أعرف الأساسيات ولا أتعمق أكثر'],
                ['en' => "I'm comfortable with tech and learn new tools easily", 'ar' => 'أتعامل مع التقنية بارتياح وأتعلم الأدوات الجديدة بسهولة'],
                ['en' => 'I enjoy exploring new technologies in my free time', 'ar' => 'أستمتع باستكشاف التقنيات الجديدة في وقت فراغي'],
                ['en' => 'Technology fascinates me, I always want to know how things work', 'ar' => 'التقنية تبهرني، وأريد دائماً أن أعرف كيف تعمل الأشياء'],
            ],
        ],
        [
            'trait' => 'leadership',
            'en' => 'In a group project, what role do you typically take?',
            'ar' => 'في المشاريع الجماعية، ما الدور الذي تقوم به عادةً؟',
            'options' => [
                ['en' => 'I prefer to follow and complete assigned tasks', 'ar' => 'أفضّل أن أتبع الآخرين وأنجز المهام المسندة إليّ'],
                ['en' => 'I contribute ideas but let others take charge', 'ar' => 'أساهم بالأفكار وأترك القيادة لغيري'],
                ['en' => 'I step up if no one else does', 'ar' => 'أتولى القيادة إذا لم يبادر أحد'],
                ['en' => 'I naturally organise the group and set direction', 'ar' => 'أنظّم المجموعة وأحدد الاتجاه بشكل طبيعي'],
                ['en' => 'I always lead, I have a clear vision and take charge', 'ar' => 'أقود دائماً، فلديّ رؤية واضحة وأتولى زمام الأمور'],
            ],
        ],
        [
            'trait' => 'analytical_thinking',
            'en' => 'When faced with a complex issue, which describes you best?',
            'ar' => 'عندما تواجه قضية معقدة، أي مما يلي يصفك أكثر؟',
            'options' => [
                ['en' => 'I go with my gut feeling', 'ar' => 'أتبع حدسي'],
                ['en' => 'I consider a few options then decide quickly', 'ar' => 'أفكر في بعض الخيارات ثم أقرر بسرعة'],
                ['en' => 'I weigh pros and cons before deciding', 'ar' => 'أوازن بين الإيجابيات والسلبيات قبل أن أقرر'],
                ['en' => 'I research thoroughly and analyse all angles', 'ar' => 'أبحث بعمق وأحلل الموضوع من جميع الجوانب'],
                ['en' => 'I build structured frameworks before reaching any conclusion', 'ar' => 'أبني إطاراً منظماً قبل الوصول إلى أي استنتاج'],
            ],
        ],
        [
            'trait' => 'attention_to_details',
            'en' => "You've just finished working on a project. What do you do next?",
            'ar' => 'انتهيت للتو من العمل على مشروع. ماذا تفعل بعد ذلك؟',
            'options' => [
                ['en' => "I submit it as soon as it's done", 'ar' => 'أسلّمه فور الانتهاء منه'],
                ['en' => 'I do a quick skim for any mistakes', 'ar' => 'ألقي نظرة سريعة بحثاً عن الأخطاء'],
                ['en' => 'I review it carefully once before submitting', 'ar' => 'أراجعه بعناية مرة واحدة قبل التسليم'],
                ['en' => 'I go through it multiple times checking everything', 'ar' => 'أراجعه عدة مرات وأتحقق من كل شيء'],
                ['en' => "I can't submit until every single detail is perfect", 'ar' => 'لا أستطيع التسليم حتى تكون كل التفاصيل مثالية'],
            ],
        ],
        [
            'trait' => 'biology_interest',
            'en' => 'How do you feel about topics like the human body or living organisms?',
            'ar' => 'ما شعورك تجاه موضوعات مثل جسم الإنسان والكائنات الحية؟',
            'options' => [
                ['en' => "It doesn't interest me at all", 'ar' => 'لا تثير اهتمامي إطلاقاً'],
                ['en' => "I find it okay but wouldn't study it by choice", 'ar' => 'لا بأس بها، لكنني لن أدرسها باختياري'],
                ['en' => 'I find it interesting when it comes up', 'ar' => 'أجدها مثيرة للاهتمام عندما تُطرح'],
                ['en' => 'I actively enjoy learning about biology and health', 'ar' => 'أستمتع فعلاً بتعلم الأحياء والصحة'],
                ['en' => "I'm fascinated by how living things work", 'ar' => 'تبهرني طريقة عمل الكائنات الحية'],
            ],
        ],
        [
            'trait' => 'fitness_interest',
            'en' => 'How important is physical activity or healthy food in your life?',
            'ar' => 'ما مدى أهمية النشاط البدني أو الغذاء الصحي في حياتك؟',
            'options' => [
                ['en' => "It's not something I think about", 'ar' => 'ليس أمراً أفكر فيه'],
                ['en' => "I exercise or eat healthy occasionally but it's not a priority", 'ar' => 'أمارس الرياضة أو آكل بشكل صحي أحياناً لكنه ليس أولوية'],
                ['en' => 'I stay active and care about my health', 'ar' => 'أحافظ على نشاطي وأهتم بصحتي'],
                ['en' => 'Sport or healthy food are a big part of my life', 'ar' => 'الرياضة أو الغذاء الصحي جزء كبير من حياتي'],
                ['en' => "I'm seriously dedicated to physical performance or knowing what to eat", 'ar' => 'أنا ملتزم جداً بالأداء البدني ومعرفة ما يجب أن آكله'],
            ],
        ],
        [
            'trait' => 'teamwork',
            'en' => 'Which environment do you thrive in?',
            'ar' => 'في أي بيئة عمل تتألق أكثر؟',
            'options' => [
                ['en' => 'Alone, I work much better by myself', 'ar' => 'وحدي، فأنا أعمل بشكل أفضل بمفردي'],
                ['en' => 'Mostly alone with occasional collaboration', 'ar' => 'غالباً وحدي مع تعاون من حين لآخر'],
                ['en' => 'A mix of both depending on the task', 'ar' => 'مزيج من الاثنين حسب المهمة'],
                ['en' => 'I prefer working with a team most of the time', 'ar' => 'أفضّل العمل ضمن فريق معظم الوقت'],
                ['en' => 'I thrive in team environments, I love collaborating with others', 'ar' => 'أتألق في بيئات العمل الجماعي وأحب التعاون مع الآخرين'],
            ],
        ],
        [
            'trait' => 'stress_tolerance',
            'en' => 'How do you handle high-pressure situations, such as tight deadlines?',
            'ar' => 'كيف تتعامل مع المواقف عالية الضغط، مثل المواعيد النهائية القريبة؟',
            'options' => [
                ['en' => 'I struggle a lot and feel overwhelmed', 'ar' => 'أعاني كثيراً وأشعر بالإرهاق'],
                ['en' => 'I get through it but it takes a toll on me', 'ar' => 'أتجاوزها لكنها تُتعبني'],
                ['en' => 'I manage okay and recover fairly quickly', 'ar' => 'أتعامل معها بشكل مقبول وأستعيد توازني بسرعة'],
                ['en' => 'I stay calm and work well under pressure', 'ar' => 'أبقى هادئاً وأعمل جيداً تحت الضغط'],
                ['en' => 'Pressure sharpens my focus. I perform better under stress', 'ar' => 'الضغط يزيد تركيزي، وأؤدي بشكل أفضل تحته'],
            ],
        ],
        [
            'trait' => 'ethics',
            'en' => 'How much do questions of right and wrong, fairness or justice matter to you?',
            'ar' => 'ما مدى أهمية قضايا الصواب والخطأ والإنصاف والعدالة بالنسبة لك؟',
            'options' => [
                ['en' => 'I focus on practical outcomes more', 'ar' => 'أركّز أكثر على النتائج العملية'],
                ['en' => "I consider ethics when it's clearly relevant", 'ar' => 'أراعي الجانب الأخلاقي عندما يكون واضح الصلة'],
                ['en' => "I feel strongly about justice and doing what's right", 'ar' => 'أهتم كثيراً بالعدالة وفعل الصواب'],
                ['en' => 'Ethics and fairness are important to me in most decisions', 'ar' => 'الأخلاق والإنصاف مهمان لي في معظم قراراتي'],
                ['en' => 'Ethical integrity is central to everything I do', 'ar' => 'النزاهة الأخلاقية محور كل ما أفعله'],
            ],
        ],
        [
            'trait' => 'patience',
            'en' => 'How do you feel when tasks take a long time to show results?',
            'ar' => 'ما شعورك عندما تستغرق المهام وقتاً طويلاً لتظهر نتائجها؟',
            'options' => [
                ['en' => "I get frustrated quickly if I don't see progress", 'ar' => 'أنزعج بسرعة إذا لم أرَ تقدماً'],
                ['en' => 'I can be patient for a short while', 'ar' => 'أستطيع الصبر لفترة قصيرة'],
                ['en' => 'I stay committed as long as I understand the goal', 'ar' => 'أبقى ملتزماً ما دمت أفهم الهدف'],
                ['en' => "I'm comfortable with long processes and gradual progress", 'ar' => 'أرتاح للعمليات الطويلة والتقدم التدريجي'],
                ['en' => "I'm very patient because I know good things take time", 'ar' => 'أنا صبور جداً لأنني أعلم أن الأشياء الجيدة تحتاج وقتاً'],
            ],
        ],
        [
            'trait' => 'empathy',
            'en' => 'When someone around you is going through a hard time, what do you normally do?',
            'ar' => 'عندما يمر شخص من حولك بوقت صعب، ماذا تفعل عادةً؟',
            'options' => [
                ['en' => "I feel awkward and don't know how to act", 'ar' => 'أشعر بالحرج ولا أعرف كيف أتصرف'],
                ['en' => "I acknowledge it briefly but don't dig deeper", 'ar' => 'أُبدي اهتماماً بسيطاً دون أن أتعمق'],
                ['en' => 'I check in on them and offer help if they need it', 'ar' => 'أطمئن عليه وأعرض المساعدة إن احتاجها'],
                ['en' => "I genuinely feel what they're going through and want to support them", 'ar' => 'أشعر فعلاً بما يمر به وأرغب في دعمه'],
                ['en' => 'I naturally become the person people come to, listening deeply is something I do without thinking', 'ar' => 'أصبح تلقائياً الشخص الذي يلجأ إليه الناس، فالإصغاء العميق جزء مني'],
            ],
        ],
        [
            'trait' => 'spatial_thinking',
            'en' => 'When someone describes a room or building, what happens in your mind?',
            'ar' => 'عندما يصف لك أحدهم غرفة أو مبنى، ماذا يحدث في ذهنك؟',
            'options' => [
                ['en' => "I just hear the words, I don't really picture anything", 'ar' => 'أسمع الكلمات فقط ولا أتخيل شيئاً'],
                ['en' => 'I get a vague, blurry idea of the space', 'ar' => 'تتكون لديّ فكرة غامضة عن المكان'],
                ['en' => 'I can picture it roughly but not in detail', 'ar' => 'أتخيله بشكل عام دون تفاصيل'],
                ['en' => 'I visualise it clearly and naturally', 'ar' => 'أتخيله بوضوح وبشكل طبيعي'],
                ['en' => 'I immediately see it in full 3D detail in my mind', 'ar' => 'أراه فوراً بتفاصيل ثلاثية الأبعاد كاملة في ذهني'],
            ],
        ],
        [
            'trait' => 'research_drive',
            'en' => "If you're curious about something, what do you usually do?",
            'ar' => 'عندما يثير شيء فضولك، ماذا تفعل عادةً؟',
            'options' => [
                ['en' => 'I think about it briefly then move on', 'ar' => 'أفكر فيه قليلاً ثم أنتقل لغيره'],
                ['en' => 'I look it up quickly and stop at the first answer', 'ar' => 'أبحث عنه بسرعة وأكتفي بأول إجابة'],
                ['en' => 'I read a bit until I feel I understand it', 'ar' => 'أقرأ قليلاً حتى أشعر أنني فهمته'],
                ['en' => 'I go deep and read multiple sources and pages', 'ar' => 'أتعمق وأقرأ عدة مصادر وصفحات'],
                ['en' => 'I can spend hours going down rabbit holes until I fully understand something', 'ar' => 'قد أقضي ساعات في البحث حتى أفهم الموضوع فهماً كاملاً'],
            ],
        ],
        [
            'trait' => 'persuasion',
            'en' => 'When trying to convince someone of something, what describes you most?',
            'ar' => 'عندما تحاول إقناع شخص ما بشيء، أي مما يلي يصفك أكثر؟',
            'options' => [
                ['en' => "I avoid trying to convince people; if they don't want to change their mind, that's their choice", 'ar' => 'أتجنب محاولة إقناع الآخرين، فإن لم يرغبوا في تغيير رأيهم فهذا خيارهم'],
                ['en' => "I make my opinion known, and that's it", 'ar' => 'أعبّر عن رأيي وأكتفي بذلك'],
                ['en' => 'I explain the reasoning behind my opinion', 'ar' => 'أشرح الأسباب التي بنيت عليها رأيي'],
                ['en' => 'I enjoy debating and going back and forth', 'ar' => 'أستمتع بالنقاش وتبادل الحجج'],
                ['en' => 'I naturally persuade people and enjoy the challenge', 'ar' => 'أُقنع الناس بشكل طبيعي وأستمتع بهذا التحدي'],
            ],
        ],
        [
            'trait' => 'social_interest',
            'en' => 'How interested are you in understanding why societies or people behave the way they do?',
            'ar' => 'ما مدى اهتمامك بفهم أسباب تصرف المجتمعات والناس بالطريقة التي يتصرفون بها؟',
            'options' => [
                ['en' => 'Not interested at all', 'ar' => 'لا أهتم إطلاقاً'],
                ['en' => 'I sometimes get slightly curious', 'ar' => 'يثير فضولي قليلاً أحياناً'],
                ['en' => "It's interesting when it comes up", 'ar' => 'يكون مثيراً للاهتمام عندما يُطرح'],
                ['en' => 'I enjoy reading about social issues', 'ar' => 'أستمتع بالقراءة عن القضايا الاجتماعية'],
                ['en' => "I'm deeply fascinated by human behaviour and societal patterns", 'ar' => 'يبهرني السلوك البشري وأنماط المجتمعات بشدة'],
            ],
        ],
        [
            'trait' => 'risk_taking',
            'en' => 'When making an important decision with uncertain outcomes, how do you feel?',
            'ar' => 'عند اتخاذ قرار مهم نتائجه غير مضمونة، بماذا تشعر؟',
            'options' => [
                ['en' => 'I avoid risky decisions at all costs', 'ar' => 'أتجنب القرارات المحفوفة بالمخاطر مهما كان الثمن'],
                ['en' => 'I prefer safe options but can take small risks', 'ar' => 'أفضّل الخيارات الآمنة لكن يمكنني تحمل مخاطر صغيرة'],
                ['en' => 'I weigh the risk carefully before deciding', 'ar' => 'أقيّم المخاطر بعناية قبل أن أقرر'],
                ['en' => "I'm comfortable taking calculated risks", 'ar' => 'أرتاح لتحمل المخاطر المحسوبة'],
                ['en' => 'I thrive on risks, uncertainty excites me', 'ar' => 'أتألق مع المخاطرة، فعدم اليقين يحمّسني'],
            ],
        ],
        [
            'trait' => 'aesthetic_sensitivity',
            'en' => 'How much do visual beauty, design, or aesthetics matter to you in your daily life?',
            'ar' => 'ما مدى أهمية الجمال البصري والتصميم في حياتك اليومية؟',
            'options' => [
                ['en' => "I don't really notice or care about it", 'ar' => 'لا ألاحظه ولا أهتم به'],
                ['en' => "I appreciate good aesthetics when I see them but don't seek them out", 'ar' => 'أقدّر الجمال عندما أراه لكنني لا أبحث عنه'],
                ['en' => 'I notice when things look good or bad', 'ar' => 'ألاحظ عندما تبدو الأشياء جميلة أو سيئة'],
                ['en' => "I'm drawn to beautiful things and pay attention to them", 'ar' => 'تجذبني الأشياء الجميلة وأنتبه لها'],
                ['en' => 'Aesthetics are deeply important to me, I always notice visual presentation', 'ar' => 'الجمال مهم جداً بالنسبة لي، وألاحظ دائماً طريقة العرض البصري'],
            ],
        ],
    ],
];
