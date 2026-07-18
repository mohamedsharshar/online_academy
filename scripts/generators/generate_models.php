<?php

$dir = __DIR__ . '/app/Models';
$files = scandir($dir);

// For simplicity, we define the content directly to replace inside the class body
$modelContents = [
    'User' => "
    protected \$fillable = [
        'uuid', 'name', 'email', 'phone', 'password', 'avatar', 'gender', 'birth_date', 'status', 'language', 'theme', 'last_login_at', 'email_verified_at',
    ];
    protected \$hidden = ['password', 'remember_token'];
    protected function casts(): array {
        return ['email_verified_at' => 'datetime', 'last_login_at' => 'datetime', 'password' => 'hashed', 'birth_date' => 'date'];
    }
    public function roles() { return \$this->belongsToMany(Role::class); }
    public function student() { return \$this->hasOne(Student::class); }
    public function teacher() { return \$this->hasOne(Teacher::class); }
    public function sentMessages() { return \$this->hasMany(Message::class, 'sender_id'); }
    public function receivedMessages() { return \$this->hasMany(Message::class, 'receiver_id'); }
    public function notifications() { return \$this->hasMany(Notification::class); }
    public function activityLogs() { return \$this->hasMany(ActivityLog::class); }
    ",
    
    'Role' => "
    protected \$fillable = ['name', 'slug', 'description'];
    public function users() { return \$this->belongsToMany(User::class); }
    public function permissions() { return \$this->belongsToMany(Permission::class); }
    ",

    'Permission' => "
    protected \$fillable = ['name', 'slug', 'description'];
    public function roles() { return \$this->belongsToMany(Role::class); }
    ",

    'Grade' => "
    protected \$fillable = ['name', 'slug', 'description', 'sort_order', 'status'];
    public function subjects() { return \$this->hasMany(Subject::class); }
    public function courses() { return \$this->hasMany(Course::class); }
    public function students() { return \$this->hasMany(Student::class); }
    ",

    'Subject' => "
    protected \$fillable = ['grade_id', 'name', 'slug', 'icon', 'color', 'description', 'status'];
    public function grade() { return \$this->belongsTo(Grade::class); }
    public function courses() { return \$this->hasMany(Course::class); }
    ",

    'Category' => "
    protected \$fillable = ['parent_id', 'name', 'slug', 'icon', 'image', 'description', 'status'];
    public function parent() { return \$this->belongsTo(Category::class, 'parent_id'); }
    public function children() { return \$this->hasMany(Category::class, 'parent_id'); }
    public function courses() { return \$this->hasMany(Course::class); }
    ",

    'Teacher' => "
    protected \$fillable = ['user_id', 'bio', 'experience', 'specialization', 'nationality', 'rating', 'students_count', 'courses_count', 'social_links', 'status'];
    protected \$casts = ['social_links' => 'array'];
    public function user() { return \$this->belongsTo(User::class); }
    public function courses() { return \$this->hasMany(Course::class); }
    ",

    'Student' => "
    protected \$fillable = ['user_id', 'grade_id', 'school', 'parent_name', 'parent_phone', 'points', 'level'];
    public function user() { return \$this->belongsTo(User::class); }
    public function grade() { return \$this->belongsTo(Grade::class); }
    public function enrollments() { return \$this->hasMany(Enrollment::class); }
    public function orders() { return \$this->hasMany(Order::class); }
    public function lessonProgress() { return \$this->hasMany(LessonProgress::class); }
    public function quizAttempts() { return \$this->hasMany(QuizAttempt::class); }
    public function assignmentSubmissions() { return \$this->hasMany(AssignmentSubmission::class); }
    public function certificates() { return \$this->hasMany(Certificate::class); }
    public function reviews() { return \$this->hasMany(Review::class); }
    public function wishlists() { return \$this->hasMany(Wishlist::class); }
    public function favorites() { return \$this->hasMany(Favorite::class); }
    ",

    'Course' => "
    protected \$fillable = ['teacher_id', 'category_id', 'grade_id', 'subject_id', 'title', 'slug', 'short_description', 'description', 'thumbnail', 'cover', 'price', 'discount', 'is_free', 'status', 'published_at'];
    protected \$casts = ['published_at' => 'datetime', 'is_free' => 'boolean'];
    public function teacher() { return \$this->belongsTo(Teacher::class); }
    public function category() { return \$this->belongsTo(Category::class); }
    public function grade() { return \$this->belongsTo(Grade::class); }
    public function subject() { return \$this->belongsTo(Subject::class); }
    public function sections() { return \$this->hasMany(CourseSection::class); }
    public function enrollments() { return \$this->hasMany(Enrollment::class); }
    public function quizzes() { return \$this->hasMany(Quiz::class); }
    public function assignments() { return \$this->hasMany(Assignment::class); }
    public function reviews() { return \$this->hasMany(Review::class); }
    ",

    'CourseSection' => "
    protected \$fillable = ['course_id', 'title', 'sort_order'];
    public function course() { return \$this->belongsTo(Course::class); }
    public function lessons() { return \$this->hasMany(Lesson::class, 'section_id'); }
    ",

    'Lesson' => "
    protected \$fillable = ['section_id', 'title', 'slug', 'lesson_type', 'duration', 'preview', 'sort_order'];
    public function section() { return \$this->belongsTo(CourseSection::class, 'section_id'); }
    public function video() { return \$this->hasOne(Video::class); }
    public function pdfs() { return \$this->hasMany(Pdf::class); }
    public function files() { return \$this->hasMany(File::class); }
    public function progress() { return \$this->hasMany(LessonProgress::class); }
    ",

    'Video' => "
    protected \$fillable = ['lesson_id', 'provider', 'video_url', 'video_key', 'duration', 'watermark'];
    public function lesson() { return \$this->belongsTo(Lesson::class); }
    ",

    'Pdf' => "
    protected \$fillable = ['lesson_id', 'title', 'file', 'pages', 'size'];
    public function lesson() { return \$this->belongsTo(Lesson::class); }
    ",

    'File' => "
    protected \$fillable = ['lesson_id', 'title', 'path', 'type', 'size'];
    public function lesson() { return \$this->belongsTo(Lesson::class); }
    ",

    'Enrollment' => "
    protected \$fillable = ['student_id', 'course_id', 'order_id', 'status', 'progress', 'completed_at'];
    protected \$casts = ['completed_at' => 'datetime'];
    public function student() { return \$this->belongsTo(Student::class); }
    public function course() { return \$this->belongsTo(Course::class); }
    public function order() { return \$this->belongsTo(Order::class); }
    ",

    'LessonProgress' => "
    protected \$fillable = ['student_id', 'lesson_id', 'completed', 'watch_time', 'last_position'];
    public function student() { return \$this->belongsTo(Student::class); }
    public function lesson() { return \$this->belongsTo(Lesson::class); }
    ",

    'Quiz' => "
    protected \$fillable = ['course_id', 'lesson_id', 'title', 'description', 'duration', 'passing_score', 'status'];
    public function course() { return \$this->belongsTo(Course::class); }
    public function lesson() { return \$this->belongsTo(Lesson::class); }
    public function questions() { return \$this->hasMany(Question::class); }
    public function attempts() { return \$this->hasMany(QuizAttempt::class); }
    ",

    'Question' => "
    protected \$fillable = ['quiz_id', 'type', 'question', 'points', 'sort_order'];
    public function quiz() { return \$this->belongsTo(Quiz::class); }
    public function options() { return \$this->hasMany(QuestionOption::class); }
    ",

    'QuestionOption' => "
    protected \$fillable = ['question_id', 'option', 'is_correct'];
    public function question() { return \$this->belongsTo(Question::class); }
    ",

    'QuizAttempt' => "
    protected \$fillable = ['student_id', 'quiz_id', 'score', 'status', 'started_at', 'finished_at'];
    protected \$casts = ['started_at' => 'datetime', 'finished_at' => 'datetime'];
    public function student() { return \$this->belongsTo(Student::class); }
    public function quiz() { return \$this->belongsTo(Quiz::class); }
    ",

    'Assignment' => "
    protected \$fillable = ['course_id', 'lesson_id', 'title', 'description', 'deadline', 'max_grade'];
    protected \$casts = ['deadline' => 'datetime'];
    public function course() { return \$this->belongsTo(Course::class); }
    public function lesson() { return \$this->belongsTo(Lesson::class); }
    public function submissions() { return \$this->hasMany(AssignmentSubmission::class); }
    ",

    'AssignmentSubmission' => "
    protected \$fillable = ['assignment_id', 'student_id', 'file', 'grade', 'feedback', 'submitted_at'];
    protected \$casts = ['submitted_at' => 'datetime'];
    public function assignment() { return \$this->belongsTo(Assignment::class); }
    public function student() { return \$this->belongsTo(Student::class); }
    ",

    'Order' => "
    protected \$fillable = ['student_id', 'subtotal', 'discount', 'tax', 'total', 'status'];
    public function student() { return \$this->belongsTo(Student::class); }
    public function items() { return \$this->hasMany(OrderItem::class); }
    public function payments() { return \$this->hasMany(Payment::class); }
    ",

    'OrderItem' => "
    protected \$fillable = ['order_id', 'course_id', 'price', 'discount'];
    public function order() { return \$this->belongsTo(Order::class); }
    public function course() { return \$this->belongsTo(Course::class); }
    ",

    'Payment' => "
    protected \$fillable = ['order_id', 'method', 'transaction_id', 'status', 'paid_at'];
    protected \$casts = ['paid_at' => 'datetime'];
    public function order() { return \$this->belongsTo(Order::class); }
    ",

    'Coupon' => "
    protected \$fillable = ['code', 'type', 'value', 'usage_limit', 'expires_at', 'status'];
    protected \$casts = ['expires_at' => 'datetime'];
    ",

    'Certificate' => "
    protected \$fillable = ['student_id', 'course_id', 'certificate_number', 'verification_code', 'pdf', 'issued_at'];
    protected \$casts = ['issued_at' => 'datetime'];
    public function student() { return \$this->belongsTo(Student::class); }
    public function course() { return \$this->belongsTo(Course::class); }
    ",

    'Review' => "
    protected \$fillable = ['student_id', 'course_id', 'rating', 'comment'];
    public function student() { return \$this->belongsTo(Student::class); }
    public function course() { return \$this->belongsTo(Course::class); }
    ",

    'Wishlist' => "
    protected \$fillable = ['student_id', 'course_id'];
    public function student() { return \$this->belongsTo(Student::class); }
    public function course() { return \$this->belongsTo(Course::class); }
    ",

    'Favorite' => "
    protected \$fillable = ['student_id', 'course_id'];
    public function student() { return \$this->belongsTo(Student::class); }
    public function course() { return \$this->belongsTo(Course::class); }
    ",

    'Message' => "
    protected \$fillable = ['sender_id', 'receiver_id', 'message', 'read_at'];
    protected \$casts = ['read_at' => 'datetime'];
    public function sender() { return \$this->belongsTo(User::class, 'sender_id'); }
    public function receiver() { return \$this->belongsTo(User::class, 'receiver_id'); }
    ",

    'Notification' => "
    protected \$fillable = ['user_id', 'title', 'body', 'type', 'read_at'];
    protected \$casts = ['read_at' => 'datetime'];
    public function user() { return \$this->belongsTo(User::class); }
    ",

    'Announcement' => "
    protected \$fillable = ['title', 'content', 'start_date', 'end_date', 'status'];
    protected \$casts = ['start_date' => 'datetime', 'end_date' => 'datetime'];
    ",

    'Blog' => "
    protected \$fillable = ['title', 'slug', 'image', 'content', 'author_id', 'status', 'published_at'];
    protected \$casts = ['published_at' => 'datetime'];
    public function author() { return \$this->belongsTo(User::class, 'author_id'); }
    ",

    'Faq' => "
    protected \$fillable = ['question', 'answer', 'sort_order', 'status'];
    ",

    'Setting' => "
    protected \$fillable = ['key', 'value', 'type', 'group'];
    ",

    'Banner' => "
    protected \$fillable = ['title', 'image', 'link', 'position', 'status'];
    ",

    'ActivityLog' => "
    protected \$fillable = ['user_id', 'action', 'model', 'model_id', 'ip', 'device', 'browser', 'platform'];
    public function user() { return \$this->belongsTo(User::class); }
    "
];

foreach ($files as $file) {
    if (str_ends_with($file, '.php')) {
        $modelName = str_replace('.php', '', $file);
        if (isset($modelContents[$modelName])) {
            $path = $dir . '/' . $file;
            $content = file_get_contents($path);
            
            // Insert content inside the class body, right after `use HasFactory;`
            $pattern = '/(use HasFactory;)/';
            $replacement = "\$1\n" . $modelContents[$modelName];
            
            $newContent = preg_replace($pattern, $replacement, $content);
            file_put_contents($path, $newContent);
            echo "Updated $modelName\n";
        }
    }
}
echo "Done replacing models.\n";
