<?php

$basePath = __DIR__ . '/../../';

// 1. Update config/app.php
$appConfigPath = $basePath . 'config/app.php';
$appConfig = file_get_contents($appConfigPath);
$appConfig = preg_replace("/'locale'\s*=>\s*'en'/", "'locale' => 'ar'", $appConfig);
file_put_contents($appConfigPath, $appConfig);

// 2. Update .env
$envPath = $basePath . '.env';
if (file_exists($envPath)) {
    $env = file_get_contents($envPath);
    $env = preg_replace("/APP_NAME=.*/", "APP_NAME=\"مسارات\"", $env);
    file_put_contents($envPath, $env);
}

// 3. Remove dark mode classes from all marketing views
function removeDarkClasses($dir) {
    $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
    foreach ($files as $file) {
        if ($file->isFile() && $file->getExtension() === 'php') {
            $content = file_get_contents($file->getRealPath());
            // Remove 'dark:bg-xxx', 'dark:text-xxx', etc.
            $content = preg_replace('/\s*dark:[a-zA-Z0-9\-\/]+/i', '', $content);
            file_put_contents($file->getRealPath(), $content);
        }
    }
}

removeDarkClasses($basePath . 'resources/views/landing');
removeDarkClasses($basePath . 'resources/views/components/marketing');
removeDarkClasses($basePath . 'resources/views/layouts');

// 4. Translate Navbar
$navbarPath = $basePath . 'resources/views/components/marketing/navbar.blade.php';
$navbar = file_get_contents($navbarPath);
$navbar = str_replace('EduPlatform', 'مسارات', $navbar);
$navbar = str_replace('>Home<', '>الرئيسية<', $navbar);
$navbar = str_replace('>About<', '>من نحن<', $navbar);
$navbar = str_replace('Courses', 'الكورسات', $navbar);
$navbar = str_replace('>Teachers<', '>المعلمين<', $navbar);
$navbar = str_replace('>Dashboard<', '>لوحة التحكم<', $navbar);
$navbar = str_replace('>Log in<', '>تسجيل الدخول<', $navbar);
$navbar = str_replace('>Sign up<', '>حساب جديد<', $navbar);
$navbar = str_replace('Top Categories', 'أهم التصنيفات', $navbar);
$navbar = str_replace('Premium Mastery', 'الاشتراك المميز', $navbar);
$navbar = str_replace('Unlock all courses with our yearly subscription.', 'افتح جميع الكورسات باشتراك سنوي.', $navbar);
$navbar = str_replace('View Pricing', 'الأسعار', $navbar);
$navbar = str_replace('Programming', 'برمجة', $navbar);
// Remove Design and Business
$navbar = preg_replace('/<li><a href="\{\{ route\(\'courses\'\) \}\}".*?Design<\/a><\/li>/s', '', $navbar);
$navbar = preg_replace('/<li><a href="\{\{ route\(\'courses\'\) \}\}".*?Business<\/a><\/li>/s', '', $navbar);
file_put_contents($navbarPath, $navbar);

// 5. Translate Footer
$footerPath = $basePath . 'resources/views/components/marketing/footer.blade.php';
$footer = file_get_contents($footerPath);
$footer = str_replace('EduPlatform', 'مسارات', $footer);
$footer = str_replace('Empowering the next generation of creators, builders, and thinkers through premium online education.', 'تمكين الجيل القادم من المبدعين والمبرمجين من خلال تعليم إلكتروني متميز.', $footer);
$footer = str_replace('Platform', 'المنصة', $footer);
$footer = str_replace('All Courses', 'جميع الكورسات', $footer);
$footer = str_replace('Our Teachers', 'معلمينا', $footer);
$footer = str_replace('Pricing & Plans', 'الأسعار والخطط', $footer);
$footer = str_replace('FAQ', 'الأسئلة الشائعة', $footer);
$footer = str_replace('Company', 'الشركة', $footer);
$footer = str_replace('About Us', 'من نحن', $footer);
$footer = str_replace('Blog', 'المدونة', $footer);
$footer = str_replace('Contact', 'تواصل معنا', $footer);
$footer = str_replace('Careers', 'الوظائف', $footer);
$footer = str_replace('Subscribe', 'النشرة البريدية', $footer);
$footer = str_replace('Get the latest news and updates delivered to your inbox.', 'احصل على أحدث الأخبار والتحديثات في بريدك الإلكتروني.', $footer);
$footer = str_replace('Email address', 'البريد الإلكتروني', $footer);
$footer = str_replace('All rights reserved.', 'جميع الحقوق محفوظة.', $footer);
$footer = str_replace('Terms of Service', 'شروط الخدمة', $footer);
$footer = str_replace('Privacy Policy', 'سياسة الخصوصية', $footer);
file_put_contents($footerPath, $footer);

// 6. Translate Partials
$partialsDir = $basePath . 'resources/views/landing/partials';

// Hero
$heroPath = $partialsDir . '/hero.blade.php';
$hero = file_get_contents($heroPath);
$hero = str_replace('The Future of Learning is Here', 'مستقبل التعلم يبدأ هنا', $hero);
$hero = str_replace('Master Your Craft with', 'احترف البرمجة مع', $hero);
$hero = str_replace('World-Class Experts', 'نخبة من الخبراء', $hero);
$hero = str_replace('Elevate your skills through premium courses, interactive assignments, and personalized mentorship. Start your journey today.', 'ارتقِ بمهاراتك من خلال كورسات متميزة، مهام تفاعلية، وتوجيه شخصي. ابدأ رحلتك الآن.', $hero);
$hero = str_replace('Start Learning Now', 'ابدأ التعلم الآن', $hero);
$hero = str_replace('Watch Demo', 'شاهد المقدمة', $hero);
$hero = str_replace('from 2,000+ reviews', 'من أكثر من ٢٠٠٠ تقييم', $hero);
$hero = str_replace('UI/UX Design', 'تطوير الويب', $hero);
$hero = str_replace('Bestseller', 'الأكثر مبيعاً', $hero);
$hero = str_replace('Advanced Product Design', 'برمجة المواقع المتقدمة', $hero);
$hero = str_replace('Certificate Earned', 'تم الحصول على الشهادة', $hero);
$hero = str_replace('Just now', 'الآن', $hero);
$hero = str_replace('Course Progress', 'تقدم الكورس', $hero);
file_put_contents($heroPath, $hero);

// Stats
$statsPath = $partialsDir . '/stats.blade.php';
$stats = file_get_contents($statsPath);
$stats = str_replace('Active Students', 'طالب نشط', $stats);
$stats = str_replace('Expert Teachers', 'معلم خبير', $stats);
$stats = str_replace('Premium Courses', 'كورس مميز', $stats);
$stats = str_replace('Average Rating', 'متوسط التقييم', $stats);
file_put_contents($statsPath, $stats);

// Features
$featuresPath = $partialsDir . '/features.blade.php';
$features = file_get_contents($featuresPath);
$features = str_replace('Why Choose Us', 'لماذا تختار مسارات', $features);
$features = str_replace('Everything you need to excel', 'كل ما تحتاجه للتفوق', $features);
$features = str_replace('Our platform is designed to provide the best learning experience with state-of-the-art tools and resources.', 'منصتنا مصممة لتقديم أفضل تجربة تعليمية بأحدث الأدوات والموارد.', $features);
$features = str_replace('4K Video Lessons', 'دروس فيديو 4K', $features);
$features = str_replace('Crystal clear video lessons with adaptive streaming to match your internet connection.', 'دروس فيديو عالية النقاء مع بث تكيفي يتناسب مع سرعة الإنترنت لديك.', $features);
$features = str_replace('Interactive Quizzes', 'اختبارات تفاعلية', $features);
$features = str_replace('Test your knowledge immediately after each lesson with AI-powered interactive quizzes.', 'اختبر معلوماتك فوراً بعد كل درس باختبارات مدعومة بالذكاء الاصطناعي.', $features);
$features = str_replace('Verified Certificates', 'شهادات معتمدة', $features);
$features = str_replace('Earn industry-recognized certificates upon completion to boost your resume and LinkedIn.', 'احصل على شهادات معتمدة مهنياً عند الإتمام لتعزيز سيرتك الذاتية.', $features);
$features = str_replace('Community Support', 'مجتمع داعم', $features);
$features = str_replace('Join a vibrant community of learners. Ask questions, share projects, and network.', 'انضم لمجتمع نابض بالمتعلمين. اطرح أسئلتك، شارك مشاريعك وكوّن شبكة معارف.', $features);
$features = str_replace('Learn Anywhere', 'تعلم في أي مكان', $features);
$features = str_replace('Fully responsive design plus native mobile apps for iOS and Android. Learn on the go.', 'تصميم متجاوب بالكامل للتعلم في أي وقت ومن أي مكان.', $features);
$features = str_replace('Progress Analytics', 'تحليلات التقدم', $features);
$features = str_replace('Detailed insights into your learning journey. Track your performance and stay motivated.', 'رؤى تفصيلية لرحلتك التعليمية. تتبع أداءك وابقَ متحمساً.', $features);
file_put_contents($featuresPath, $features);

// Popular Courses
$coursesPath = $partialsDir . '/popular-courses.blade.php';
$courses = file_get_contents($coursesPath);
$courses = str_replace('Top Rated Courses', 'أفضل الكورسات', $courses);
$courses = str_replace('Discover our most popular courses curated by industry experts.', 'اكتشف أشهر الكورسات لدينا والمقدمة من خبراء المجال.', $courses);
$courses = str_replace('Development', 'برمجة', $courses);
$courses = str_replace('Beginner', 'مبتدئ', $courses);
$courses = preg_replace('/Full-Stack Web Development Bootcamp \{\{ \$i \}\}/', 'بوتكامب تطوير الويب الشامل {{ $i }}', $courses);
$courses = str_replace('Learn to build complete web applications from scratch using Laravel, Vue, and TailwindCSS.', 'تعلم بناء تطبيقات ويب متكاملة من الصفر باستخدام أحدث التقنيات.', $courses);
$courses = str_replace('Hours', 'ساعة', $courses);
$courses = str_replace('Lessons', 'درس', $courses);
$courses = preg_replace('/\$99\.99/', '٩٩ ج.م', $courses);
file_put_contents($coursesPath, $courses);

// Featured Teachers
$teachersPath = $partialsDir . '/featured-teachers.blade.php';
$teachers = file_get_contents($teachersPath);
$teachers = str_replace('Our Instructors', 'معلمينا', $teachers);
$teachers = str_replace('Learn from the experts', 'تعلم من الخبراء', $teachers);
$teachers = str_replace('Our teachers are industry leaders with years of practical experience.', 'معلمونا هم قادة في مجالاتهم بخبرات عملية طويلة.', $teachers);
$teachers = str_replace('Teacher Name', 'أستاذ', $teachers);
$teachers = str_replace('Senior Software Engineer', 'مهندس برمجيات أول', $teachers);
$teachers = str_replace('View All Teachers', 'عرض جميع المعلمين', $teachers);
file_put_contents($teachersPath, $teachers);

// Testimonials
$testimonialsPath = $partialsDir . '/testimonials.blade.php';
$testimonials = file_get_contents($testimonialsPath);
$testimonials = str_replace('Student Success', 'نجاح الطلاب', $testimonials);
$testimonials = str_replace("Don't just take our word for it", 'لا تأخذ بكلامنا فقط', $testimonials);
$testimonials = str_replace('This platform completely changed my career trajectory. The quality of the courses and the support from the community are unmatched. I landed my dream job just 3 months after completing the frontend track.', 'هذه المنصة غيرت مساري المهني بالكامل. جودة الكورسات والدعم استثنائي. حصلت على وظيفة أحلامي بعد ٣ أشهر فقط.', $testimonials);
$testimonials = str_replace('Student Name', 'طالب', $testimonials);
$testimonials = str_replace('Frontend Developer at Tech Corp', 'مطور واجهات أمامية', $testimonials);
file_put_contents($testimonialsPath, $testimonials);

// Learning Journey
$journeyPath = $partialsDir . '/learning-journey.blade.php';
$journey = file_get_contents($journeyPath);
$journey = str_replace('How it works', 'كيف تعمل المنصة', $journey);
$journey = str_replace('Your Path to Mastery', 'طريقك نحو الاحتراف', $journey);
$journey = str_replace('Follow a structured curriculum designed to take you from beginner to job-ready professional in months, not years.', 'اتبع منهجاً منظماً صُمم ليأخذك من مبتدئ إلى محترف جاهز لسوق العمل في أشهر.', $journey);
$journey = str_replace('Choose your path', 'اختر مسارك', $journey);
$journey = str_replace('Select a career track that matches your goals. We offer comprehensive paths for various domains.', 'اختر المسار المهني الذي يناسب أهدافك.', $journey);
$journey = str_replace('Learn by doing', 'تعلم بالممارسة', $journey);
$journey = str_replace('Watch premium videos and immediately apply your knowledge through interactive coding challenges.', 'شاهد الفيديوهات المميزة وطبق معلوماتك فوراً من خلال تحديات برمجية تفاعلية.', $journey);
$journey = str_replace('Get certified & hired', 'احصل على شهادة وتوظف', $journey);
$journey = str_replace('Earn a verified certificate and get access to our career services to land your dream job.', 'احصل على شهادة معتمدة واستفد من خدماتنا المهنية للحصول على وظيفتك المثالية.', $journey);
file_put_contents($journeyPath, $journey);

// CTA
$ctaPath = $partialsDir . '/cta.blade.php';
$cta = file_get_contents($ctaPath);
$cta = str_replace('Ready to transform your future?', 'مستعد لتغيير مستقبلك؟', $cta);
$cta = str_replace('Join over 100,000 students already learning and advancing their careers on EduPlatform.', 'انضم لأكثر من ١٠٠ ألف طالب يتعلمون ويطورون مسيرتهم المهنية على مسارات.', $cta);
$cta = str_replace('Get Started for Free', 'ابدأ الآن مجاناً', $cta);
$cta = str_replace('View Pricing Plans', 'شاهد خطط الأسعار', $cta);
$cta = str_replace('No credit card required for the free tier.', 'لا حاجة لبطاقة ائتمانية للبدء المجاني.', $cta);
file_put_contents($ctaPath, $cta);

echo "Arabic Translation and Theming Complete.\n";
