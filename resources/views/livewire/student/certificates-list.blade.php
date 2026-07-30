<div class="max-w-[1200px] mx-auto space-y-8 pb-10" x-data="{ viewMode: 'grid' }">

    <!-- القسم العلوي: أحدث شهادة -->
    @if($latestCertificate)
    <div>
        <div class="flex flex-col md:flex-row justify-between items-end mb-6 gap-4">
            <div>
                <h3 class="text-2xl font-black dark:text-white mb-2 flex items-center gap-2">أحدث إنجازاتك <i class="fa-solid fa-trophy text-yellow-500"></i></h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 font-medium">هذه الشهادة تعكس تفوقك والتزامك بالمسار التعليمي.</p>
            </div>
            <!-- أزرار الإجراءات للشهادة -->
            <div class="flex gap-3">
                <button onclick="window.printCertificate()" class="bg-white dark:bg-darkCard border border-gray-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:text-primary dark:hover:text-primary hover:border-primary font-bold py-2.5 px-4 rounded-xl transition-all shadow-sm flex items-center gap-2 text-sm">
                    <i class="fa-solid fa-print"></i>
                    طباعة
                </button>
                <button onclick="window.downloadPDF()" class="bg-primary text-white hover:bg-primaryDark font-bold py-2.5 px-6 rounded-xl transition-all shadow-md shadow-primary/30 flex items-center gap-2 text-sm">
                    <i class="fa-solid fa-download"></i>
                    تحميل PDF
                </button>
            </div>
        </div>

        <!-- حاوية الشهادة -->
        <div class="w-full bg-slate-200 dark:bg-slate-800 p-4 md:p-8 rounded-3xl overflow-x-auto shadow-inner flex justify-start lg:justify-center custom-scrollbar">
            
            <!-- تصميم الشهادة -->
            <div class="min-w-[1000px] w-[1000px] h-[707px] shrink-0 bg-white relative shadow-2xl overflow-hidden certificate-container flex flex-col justify-between" style="background-image: url('data:image/svg+xml,%3Csvg width=\'100\' height=\'100\' viewBox=\'0 0 100 100\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cpath d=\'M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z\' fill=\'%234db8c8\' fill-opacity=\'0.03\' fill-rule=\'evenodd\'/%3E%3C/svg%3E');">
                
                <!-- خلفية الشهادة والعلامة المائية -->
                <div class="absolute inset-0 bg-gradient-to-br from-white via-white to-primary/10"></div>
                <div class="absolute inset-0 flex justify-center items-center opacity-[0.02] pointer-events-none">
                    <i class="fa-solid fa-route text-[35rem] text-primaryDark"></i>
                </div>

                <!-- الإطارات والزخارف (Borders & Ornaments) -->
                <div class="absolute inset-6 border-[3px] border-primary/80"></div>
                <div class="absolute inset-8 border border-primary/40"></div>
                
                <!-- زوايا الزخرفة (Corner Flourishes) -->
                <div class="absolute top-4 left-4 w-20 h-20 border-t-[6px] border-l-[6px] border-primaryDark"></div>
                <div class="absolute top-4 right-4 w-20 h-20 border-t-[6px] border-r-[6px] border-primaryDark"></div>
                <div class="absolute bottom-4 left-4 w-20 h-20 border-b-[6px] border-l-[6px] border-primaryDark"></div>
                <div class="absolute bottom-4 right-4 w-20 h-20 border-b-[6px] border-r-[6px] border-primaryDark"></div>

                <!-- رأس الشهادة (Header) -->
                <div class="relative z-10 flex flex-col items-center pt-16">
                    <div class="flex items-center gap-3 mb-4">
                        <i class="fa-solid fa-route text-4xl text-primaryDark"></i>
                        <span class="text-4xl font-black text-slate-800 tracking-tight">{{ config('app.name') }}</span>
                    </div>
                    <h1 class="text-6xl font-black text-primary mt-2 mb-2">شهادة إتمام</h1>
                    <p class="text-lg text-slate-400 font-bold tracking-[0.4em] uppercase font-sans">Certificate of Completion</p>
                </div>

                <!-- محتوى الشهادة (Body) -->
                <div class="relative z-10 flex flex-col items-center text-center px-24">
                    <p class="text-2xl text-slate-600 mb-6 font-medium">يُشهد فريق منصة {{ config('app.name') }} التعليمية بأن الطالب / الطالبة</p>
                    
                    <!-- اسم الطالب -->
                    <h2 class="text-5xl font-black text-slate-800 mb-8 border-b-[3px] border-primary/30 pb-4 px-16 inline-block">
                        {{ auth()->user()->name }}
                    </h2>
                    
                    <p class="text-xl text-slate-600 leading-relaxed max-w-3xl mb-4 font-medium">
                        قد أتم بنجاح وبكفاءة عالية كافة متطلبات واختبارات الدورة التدريبية لمادة
                    </p>
                    
                    <!-- اسم الكورس -->
                    <p class="font-black text-primaryDark text-3xl">
                        "{{ $latestCertificate->course->title ?? 'كورس غير محدد' }}"
                    </p>
                </div>

                <!-- تذييل الشهادة (Footer: Signatures & Seal) -->
                <div class="relative z-10 grid grid-cols-3 w-full px-20 pb-16 items-end">
                    
                    <!-- توقيع المدرس (اليمين) -->
                    <div class="text-center">
                        <div class="text-3xl text-slate-800 mb-2 -rotate-6 opacity-80" style="font-family: 'Brush Script MT', cursive;">{{ explode(' ', $latestCertificate->course->teacher->name ?? '')[0] ?? 'T' }}. {{ explode(' ', $latestCertificate->course->teacher->name ?? '')[1] ?? 'Teacher' }}</div>
                        <div class="w-48 mx-auto border-b-2 border-slate-300 mb-2"></div>
                        <p class="font-bold text-slate-800 text-lg">أ. {{ $latestCertificate->course->teacher->name ?? 'معلم الدورة' }}</p>
                        <p class="text-sm text-slate-500 font-medium">مقدم الدورة</p>
                    </div>
                    
                    <!-- الختم الذهبي (الوسط) -->
                    <div class="flex justify-center relative top-6">
                        <div class="relative flex flex-col items-center justify-center w-40">
                            <!-- الشرائط الحمراء (Ribbons) -->
                            <div class="absolute -bottom-10 flex justify-center gap-1 z-0">
                                <div class="w-8 h-20 bg-red-600 border-l border-r border-red-800 shadow-md transform translate-x-2 -rotate-12" style="clip-path: polygon(0 0, 100% 0, 100% 100%, 50% 85%, 0 100%);"></div>
                                <div class="w-8 h-20 bg-red-600 border-l border-r border-red-800 shadow-md transform -translate-x-2 rotate-12" style="clip-path: polygon(0 0, 100% 0, 100% 100%, 50% 85%, 0 100%);"></div>
                            </div>
                            <!-- الختم الذهبي (Gold Badge) -->
                            <div class="relative w-32 h-32 bg-gradient-to-br from-yellow-200 via-yellow-400 to-yellow-600 rounded-full flex items-center justify-center shadow-xl z-10 border-4 border-white">
                                <div class="w-28 h-28 rounded-full border-2 border-dashed border-yellow-100 flex flex-col items-center justify-center bg-gradient-to-br from-yellow-400 to-yellow-600 shadow-inner">
                                    <i class="fa-solid fa-award text-4xl text-white mb-1 drop-shadow-md"></i>
                                    <span class="text-white text-[11px] font-black uppercase tracking-widest drop-shadow-md">Masarat</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- توقيع الإدارة والتاريخ (اليسار) -->
                    <div class="text-center">
                        <div class="text-3xl text-slate-800 mb-2 -rotate-6 opacity-80" style="font-family: 'Brush Script MT', cursive;">Masarat Edu</div>
                        <div class="w-48 mx-auto border-b-2 border-slate-300 mb-2"></div>
                        <p class="font-bold text-slate-800 text-lg">إدارة المنصة</p>
                        <p class="text-sm text-slate-500 font-medium">تاريخ الإصدار: {{ $latestCertificate->created_at->translatedFormat('d F Y') }}</p>
                    </div>

                </div>
            </div>
        </div>

    </div>
    @else
    <div class="flex flex-col items-center justify-center py-20 px-4 text-center">
        <div class="w-24 h-24 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center mb-4 border border-slate-200 dark:border-slate-700 shadow-sm">
            <i class="fa-solid fa-certificate text-4xl text-slate-400 dark:text-slate-500"></i>
        </div>
        <h3 class="text-xl font-bold dark:text-white mb-2">لا توجد شهادات حتى الآن</h3>
        <p class="text-slate-500 max-w-md">أكمل الكورسات واجتز الامتحانات لكي تحصل على شهادات التفوق والإنجاز الخاص بك.</p>
        <a href="{{ route('student.my-courses') }}" class="mt-6 bg-primary hover:bg-primaryDark text-white px-6 py-2 rounded-xl font-bold transition-colors">
            تصفح الكورسات
        </a>
    </div>
    @endif

    <!-- القسم السفلي: الشهادات السابقة -->
    @if(count($certificates) > 1)
    <div class="mt-16">
        <h3 class="text-xl font-black dark:text-white mb-6 flex items-center gap-2">
            <i class="fa-solid fa-medal text-primary"></i>
            أرشيف الشهادات السابقة
        </h3>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($certificates as $index => $cert)
                @if($index > 0)
                <div class="bg-white dark:bg-darkCard rounded-3xl border border-gray-100 dark:border-slate-800 p-5 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all group flex flex-col">
                    <div class="w-full aspect-[1.41/1] bg-slate-100 dark:bg-slate-800 rounded-xl overflow-hidden mb-4 relative flex items-center justify-center border-4 border-slate-50 dark:border-slate-700">
                        <i class="fa-solid fa-certificate text-5xl text-primary opacity-50 group-hover:scale-110 transition-transform"></i>
                    </div>
                    <div class="flex-1">
                        <h4 class="font-bold dark:text-white text-lg line-clamp-1 mb-1">{{ $cert->course->title ?? 'كورس غير محدد' }}</h4>
                        <p class="text-xs font-bold text-slate-500 dark:text-slate-400 mb-4">أ. {{ $cert->course->teacher->name ?? 'معلم الدورة' }} • تم الإصدار: {{ $cert->created_at->translatedFormat('d F Y') }}</p>
                    </div>
                    <div class="flex gap-2">
                        <button onclick="window.downloadPDF()" class="flex-1 bg-primary/10 text-primary hover:bg-primary hover:text-white font-bold py-2 rounded-xl transition-colors text-sm flex justify-center items-center gap-2">
                            <i class="fa-solid fa-download"></i> PDF
                        </button>
                        <button onclick="window.shareLinkedIn()" class="bg-gray-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 hover:bg-blue-500 hover:text-white font-bold w-10 rounded-xl transition-colors flex justify-center items-center" title="مشاركة على لينكد إن">
                            <i class="fa-brands fa-linkedin-in"></i>
                        </button>
                    </div>
                </div>
                @endif
            @endforeach
        </div>
    </div>
    @endif

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script>
        window.printCertificate = function() {
            var printContents = document.querySelector('.certificate-container').outerHTML;
            var originalContents = document.body.innerHTML;
            document.body.innerHTML = printContents;
            window.print();
            document.body.innerHTML = originalContents;
            location.reload();
        };
        
        window.downloadPDF = function() {
            var element = document.querySelector('.certificate-container');
            var opt = {
                margin:       0.2,
                filename:     'certificate.pdf',
                image:        { type: 'jpeg', quality: 1 },
                html2canvas:  { scale: 2 },
                jsPDF:        { unit: 'in', format: 'a4', orientation: 'landscape' }
            };
            html2pdf().set(opt).from(element).save();
        };
        
        window.shareLinkedIn = function() {
            window.open('https://www.linkedin.com/sharing/share-offsite/?url=' + encodeURIComponent(window.location.href), '_blank', 'width=600,height=600');
        };
    </script>
</div>
