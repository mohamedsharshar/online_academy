<x-marketing-layout>
    <!-- Hero Section -->
    <section class="relative pt-12 pb-20 lg:pt-20 lg:pb-32 overflow-hidden">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                
                <!-- Right Side: Text & CTA -->
                <div class="text-center lg:text-right mt-10 lg:mt-0 order-2 lg:order-1">
                    <h1 class="text-4xl md:text-5xl lg:text-7xl font-black leading-[1.2] mb-6 tracking-tight text-textColor dark:text-white">
                        مساراتك التعليمية<br>
                        بأسهل الطرق
                    </h1>
                    <p class="text-base md:text-lg lg:text-xl text-slate-600 dark:text-slate-300 mb-10 leading-relaxed max-w-lg mx-auto lg:mx-0 font-medium">
                        مسارات هي نقطة انطلاقك نحو التفوق. نوفر لك خطة دراسية واضحة ومحتوى تعليمي متكامل لطلاب الثانوية العامة لتصل إلى هدفك بثقة.
                    </p>
                    
                    <!-- Primary Outline Button -->
                    @auth
                        @if(auth()->user()->hasRole('teacher') || auth()->user()->hasRole('admin'))
                            {{-- Teacher / Admin: go directly to dashboard --}}
                            <a href="{{ route('teacher.dashboard') }}" class="group relative inline-flex items-center justify-center gap-3 py-3 px-10 rounded-full font-extrabold text-xl w-max mx-auto lg:mx-0
                                bg-primary/30 text-textColor ring-2 ring-textColor ring-offset-[4px] ring-offset-white
                                dark:bg-primary/20 dark:text-white dark:ring-primary dark:ring-offset-darkBg
                                hover:bg-primary/40 dark:hover:bg-primary/30 transition-all hover:-translate-y-1">
                                لوحة التحكم
                                <!-- Dashboard Icon -->
                                <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
                                    <path d="M13 3v7h8V3m-8 18h8V12h-8M3 21h8v-7H3m0-11v7h8V3H3Z" />
                                </svg>
                            </a>
                        @else
                            {{-- Student: go to my courses --}}
                            <a href="{{ route('student.my-courses') }}" class="group relative inline-flex items-center justify-center gap-3 py-3 px-10 rounded-full font-extrabold text-xl w-max mx-auto lg:mx-0
                                bg-primary/30 text-textColor ring-2 ring-textColor ring-offset-[4px] ring-offset-white
                                dark:bg-primary/20 dark:text-white dark:ring-primary dark:ring-offset-darkBg
                                hover:bg-primary/40 dark:hover:bg-primary/30 transition-all hover:-translate-y-1">
                                كورساتي
                                <!-- Book Icon -->
                                <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
                                    <path d="M18,22A2,2 0 0,0 20,20V4C20,2.89 19.1,2 18,2H12V9L9.5,7.5L7,9V2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18Z" />
                                </svg>
                            </a>
                        @endif
                    @else
                        {{-- Guest: go to login --}}
                        <a href="{{ route('login') }}" class="group relative inline-flex items-center justify-center gap-3 py-3 px-10 rounded-full font-extrabold text-xl w-max mx-auto lg:mx-0
                            bg-primary/30 text-textColor ring-2 ring-textColor ring-offset-[4px] ring-offset-white
                            dark:bg-primary/20 dark:text-white dark:ring-primary dark:ring-offset-darkBg
                            hover:bg-primary/40 dark:hover:bg-primary/30 transition-all hover:-translate-y-1">
                            ابدأ الآن
                            <!-- Arrow Icon -->
                            <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
                                <path d="M4 12l1.41 1.41L11 7.83V20h2V7.83l5.58 5.59L20 12l-8-8-8 8z" transform="rotate(90 12 12)" />
                            </svg>
                        </a>
                    @endauth
                </div>

                <!-- Left Side: Image Composition -->
                <div class="relative order-1 lg:order-2 flex justify-center lg:justify-start items-center h-[350px] sm:h-[450px]">
                    
                    <!-- Circular Teal Background Backdrop -->
                    <div class="absolute w-[280px] h-[280px] sm:w-[350px] sm:h-[350px] bg-primary/20 dark:bg-primary/10 rounded-full top-10 left-1/2 transform -translate-x-1/2 lg:left-20 lg:translate-x-0 border-2 border-primary/30 border-dashed"></div>
                    
                    <!-- Decorative Floating Elements -->
                    <div class="absolute top-10 right-[5%] sm:top-20 sm:right-[10%] lg:right-[30%] animate-bounce bg-white dark:bg-darkSurface p-3 rounded-2xl shadow-lg border border-slate-100 dark:border-slate-800 rotate-12" style="animation-duration: 4s;">
                        <svg class="w-6 h-6 sm:w-8 sm:h-8 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>
                    </div>
                    <div class="absolute bottom-20 left-[5%] sm:bottom-40 sm:left-[10%] lg:-left-4 animate-bounce bg-white dark:bg-darkSurface p-3 rounded-2xl shadow-lg border border-slate-100 dark:border-slate-800 -rotate-12" style="animation-duration: 5s;">
                        <svg class="w-6 h-6 sm:w-8 sm:h-8 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 14c.2-1 .7-1.7 1.5-2.5 1-.9 1.5-2.2 1.5-3.5A6 6 0 0 0 6 8c0 1 .2 2.2 1.5 3.5.7.9 1.2 1.5 1.5 2.5"></path><path d="M9 18h6"></path><path d="M10 22h4"></path></svg>
                    </div>

                    <!-- Student Image Container -->
                    <div class="relative z-10 h-full flex flex-col justify-center items-center">
                        
                        <!-- Abstract Path Lines (Rotating behind student) -->
                        <div class="absolute w-[120%] h-[120%] top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 -z-10 animate-spin-slow">
                            <svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg" class="w-full h-full text-primary/30 dark:text-primary/20" fill="transparent" stroke="currentColor" stroke-width="2" stroke-dasharray="8 4">
                                <path d="M 40,100 C 40,30 160,30 160,100 C 160,170 40,170 40,100 Z" />
                                <path d="M 20,100 C 20,10 180,10 180,100 C 180,190 20,190 20,100 Z" transform="rotate(45 100 100)" />
                            </svg>
                        </div>

                        <img src="{{ asset('images/hero_image.png') }}" alt="طالب مسارات" class="w-full max-w-[500px] h-auto object-contain drop-shadow-2xl relative z-0 mt-8">
                    </div>
                </div>

            </div>
        </div>
    </section>



    <!-- Features Stats -->
    <section class="relative z-20 max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 mb-20 -mt-10 lg:-mt-16">
        <div class="bg-white dark:bg-darkSurface rounded-[2rem] shadow-xl dark:shadow-2xl border border-slate-100 dark:border-slate-800 p-8 grid grid-cols-1 md:grid-cols-3 gap-8 divide-y md:divide-y-0 md:divide-x-reverse md:divide-x divide-slate-100 dark:divide-slate-800 transition-colors duration-300">
            <!-- Feature 1 -->
            <div class="flex items-center gap-6 px-4 hover:-translate-y-1 transition-transform">
                <div class="w-16 h-16 rounded-2xl bg-primary/10 flex items-center justify-center text-primary shrink-0">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-1">مرونة في التعلم</h3>
                    <p class="text-sm text-slate-500 dark:text-slate-400 font-medium">ذاكر في أي وقت وأي مكان براحتك.</p>
                </div>
            </div>
            <!-- Feature 2 -->
            <div class="flex items-center gap-6 px-4 pt-6 md:pt-0 hover:-translate-y-1 transition-transform">
                <div class="w-16 h-16 rounded-2xl bg-primary/10 flex items-center justify-center text-primary shrink-0">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-1">باقات مخصصة</h3>
                    <p class="text-sm text-slate-500 dark:text-slate-400 font-medium">اختار المواد اللي محتاجها وخد خصم.</p>
                </div>
            </div>
            <!-- Feature 3 -->
            <div class="flex items-center gap-6 px-4 pt-6 md:pt-0 hover:-translate-y-1 transition-transform">
                <div class="w-16 h-16 rounded-2xl bg-primary/10 flex items-center justify-center text-primary shrink-0">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path></svg>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-1">شهادات معتمدة</h3>
                    <p class="text-sm text-slate-500 dark:text-slate-400 font-medium">احصل على شهادات إتمام لكل كورس.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Courses Section -->
    <section id="courses" class="py-16">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
            <livewire:landing.course-grid />
        </div>
    </section>

    <!-- Teachers Section -->
    <section id="teachers" class="py-20 bg-white dark:bg-darkSurface border-y border-slate-100 dark:border-slate-800 transition-colors duration-300">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12 sm:mb-16">
                <span class="text-primary font-bold bg-primary/10 px-4 py-1.5 rounded-full text-xs sm:text-sm mb-4 inline-block">نخبة التعليم</span>
                <h2 class="text-3xl md:text-4xl font-black mb-4">أفضل المدرسين في مصر</h2>
                <p class="text-slate-500 dark:text-slate-400 font-medium max-w-2xl mx-auto text-base sm:text-lg">خبراء في مجالاتهم مستعدين لدعمك، وتوفير شروحات مميزة، والإجابة على استفساراتك لتصل إلى هدفك.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Teacher 1 -->
                <div class="bg-lightBg dark:bg-darkBg rounded-3xl p-8 text-center shadow-sm hover:shadow-xl hover:-translate-y-2 transition-all duration-300 cursor-pointer border border-slate-100 dark:border-slate-800">
                    <div class="relative w-28 h-28 mx-auto mb-6">
                        <img src="{{ asset('images/mustafa_ayman.jpeg') }}" alt="أ. مصطفي ايمن" class="w-full h-full rounded-full object-cover border-4 border-white dark:border-darkSurface shadow-lg">
                        <div class="absolute bottom-0 right-0 bg-yellow-400 text-white rounded-full p-1 border-2 border-white dark:border-darkSurface">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                        </div>
                    </div>
                    <h3 class="text-xl font-bold mb-1">أ. مصطفي ايمن</h3>
                    <p class="text-sm text-primary font-medium mb-4">البرمجه والاحصاء</p>
                    <div class="flex justify-center gap-4 text-sm font-bold text-slate-500 dark:text-slate-400">
                        <div class="bg-white dark:bg-darkSurface rounded-lg px-3 py-1.5 border border-slate-100 dark:border-slate-800">8 كورسات</div>
                        <div class="bg-white dark:bg-darkSurface rounded-lg px-3 py-1.5 border border-slate-100 dark:border-slate-800">176 طالب</div>
                    </div>
                </div>

                <!-- Teacher 2 -->
                <div class="bg-lightBg dark:bg-darkBg rounded-3xl p-8 text-center shadow-sm hover:shadow-xl hover:-translate-y-2 transition-all duration-300 cursor-pointer border border-slate-100 dark:border-slate-800">
                    <div class="relative w-28 h-28 mx-auto mb-6">
                        <img src="https://i.pravatar.cc/150?img=52" alt="Teacher" class="w-full h-full rounded-full object-cover border-4 border-white dark:border-darkSurface shadow-lg">
                    </div>
                    <h3 class="text-xl font-bold mb-1">هير خالد الشرقاوي</h3>
                    <p class="text-sm text-primary font-medium mb-4">اللغة الألمانية</p>
                    <div class="flex justify-center gap-4 text-sm font-bold text-slate-500 dark:text-slate-400">
                        <div class="bg-white dark:bg-darkSurface rounded-lg px-3 py-1.5 border border-slate-100 dark:border-slate-800">8 كورسات</div>
                        <div class="bg-white dark:bg-darkSurface rounded-lg px-3 py-1.5 border border-slate-100 dark:border-slate-800">+1.5k طالب</div>
                    </div>
                </div>

                <!-- Teacher 3 -->
                <div class="bg-lightBg dark:bg-darkBg rounded-3xl p-8 text-center shadow-sm hover:shadow-xl hover:-translate-y-2 transition-all duration-300 cursor-pointer border border-slate-100 dark:border-slate-800">
                    <div class="relative w-28 h-28 mx-auto mb-6">
                        <img src="https://i.pravatar.cc/150?img=60" alt="Teacher" class="w-full h-full rounded-full object-cover border-4 border-white dark:border-darkSurface shadow-lg">
                    </div>
                    <h3 class="text-xl font-bold mb-1">أ. محمد جابر</h3>
                    <p class="text-sm text-primary font-medium mb-4">الإحصاء والرياضيات</p>
                    <div class="flex justify-center gap-4 text-sm font-bold text-slate-500 dark:text-slate-400">
                        <div class="bg-white dark:bg-darkSurface rounded-lg px-3 py-1.5 border border-slate-100 dark:border-slate-800">22 كورس</div>
                        <div class="bg-white dark:bg-darkSurface rounded-lg px-3 py-1.5 border border-slate-100 dark:border-slate-800">+5k طالب</div>
                    </div>
                </div>

                <!-- Teacher 4 -->
                <div class="bg-lightBg dark:bg-darkBg rounded-3xl p-8 text-center shadow-sm hover:shadow-xl hover:-translate-y-2 transition-all duration-300 cursor-pointer border border-slate-100 dark:border-slate-800">
                    <div class="relative w-28 h-28 mx-auto mb-6">
                        <img src="https://i.pravatar.cc/150?img=12" alt="Teacher" class="w-full h-full rounded-full object-cover border-4 border-white dark:border-darkSurface shadow-lg">
                    </div>
                    <h3 class="text-xl font-bold mb-1">د. زياد محمود</h3>
                    <p class="text-sm text-primary font-medium mb-4">العلوم المتكاملة</p>
                    <div class="flex justify-center gap-4 text-sm font-bold text-slate-500 dark:text-slate-400">
                        <div class="bg-white dark:bg-darkSurface rounded-lg px-3 py-1.5 border border-slate-100 dark:border-slate-800">10 كورسات</div>
                        <div class="bg-white dark:bg-darkSurface rounded-lg px-3 py-1.5 border border-slate-100 dark:border-slate-800">+3k طالب</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="py-20">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-black mb-4">قالوا عن مسارات</h2>
                <p class="text-slate-500 dark:text-slate-400 font-medium">آراء طلابنا اللي حققوا التفوق من خلال مساراتهم التعليمية معنا</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Review 1 -->
                <div class="bg-white dark:bg-darkSurface p-8 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm relative hover:shadow-lg transition-shadow duration-300">
                    <svg class="w-10 h-10 text-primary/20 absolute top-6 right-6" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
                    <div class="flex text-yellow-400 mb-4 mt-8 text-lg">
                        ★ ★ ★ ★ ★
                    </div>
                    <p class="text-slate-600 dark:text-slate-300 mb-6 font-medium leading-relaxed">
                        "منصة مسارات غيرت طريقتي في المذاكرة. الكورسات منظمة جداً والامتحانات بتدربك على شكل أسئلة النظام الجديد بصورة ممتازة."
                    </p>
                    <div class="flex items-center gap-4 border-t border-slate-100 dark:border-slate-800 pt-4">
                        <img src="https://i.pravatar.cc/150?img=32" alt="Student" class="w-12 h-12 rounded-full">
                        <div>
                            <h4 class="font-bold text-sm">محمود حسن</h4>
                            <p class="text-xs text-slate-500">الصف الثالث الثانوي - علمي علوم</p>
                        </div>
                    </div>
                </div>

                <!-- Review 2 -->
                <div class="bg-white dark:bg-darkSurface p-8 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm relative hover:shadow-lg transition-shadow duration-300">
                    <svg class="w-10 h-10 text-primary/20 absolute top-6 right-6" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
                    <div class="flex text-yellow-400 mb-4 mt-8 text-lg">
                        ★ ★ ★ ★ ★
                    </div>
                    <p class="text-slate-600 dark:text-slate-300 mb-6 font-medium leading-relaxed">
                        "ميزة تصميم الباقة وفرت عليا كتير، قدرت اختار المواد اللي انا ضعيفة فيها بس وبسعر ممتاز. شكراً لمجهود المدرسين."
                    </p>
                    <div class="flex items-center gap-4 border-t border-slate-100 dark:border-slate-800 pt-4">
                        <img src="https://i.pravatar.cc/150?img=44" alt="Student" class="w-12 h-12 rounded-full">
                        <div>
                            <h4 class="font-bold text-sm">سارة أحمد</h4>
                            <p class="text-xs text-slate-500">الصف الأول الثانوي</p>
                        </div>
                    </div>
                </div>

                <!-- Review 3 -->
                <div class="bg-white dark:bg-darkSurface p-8 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm relative hover:shadow-lg transition-shadow duration-300">
                    <svg class="w-10 h-10 text-primary/20 absolute top-6 right-6" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
                    <div class="flex text-yellow-400 mb-4 mt-8 text-lg">
                        ★ ★ ★ ★ ★
                    </div>
                    <p class="text-slate-600 dark:text-slate-300 mb-6 font-medium leading-relaxed">
                        "أفضل حاجة في المنصة هي المتابعة المستمرة والدعم الفني السريع لو واجهتني أي مشكلة في تشغيل الفيديوهات."
                    </p>
                    <div class="flex items-center gap-4 border-t border-slate-100 dark:border-slate-800 pt-4">
                        <img src="https://i.pravatar.cc/150?img=15" alt="Student" class="w-12 h-12 rounded-full">
                        <div>
                            <h4 class="font-bold text-sm">كريم طارق</h4>
                            <p class="text-xs text-slate-500">الصف الثاني الثانوي - أدبي</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-marketing-layout>