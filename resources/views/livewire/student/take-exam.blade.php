<div class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    @if($isFinished)
        <!-- Quiz Results State -->
        <div class="bg-white dark:bg-[#131E32] rounded-3xl p-8 border border-gray-100 dark:border-slate-800 shadow-sm text-center">
            <div class="w-24 h-24 mx-auto rounded-full flex items-center justify-center mb-6 {{ $attempt->status === 'passed' ? 'bg-green-100 text-green-600 dark:bg-green-500/20 dark:text-green-500' : 'bg-red-100 text-red-600 dark:bg-red-500/20 dark:text-red-500' }}">
                <i class="fa-solid {{ $attempt->status === 'passed' ? 'fa-check-circle' : 'fa-times-circle' }} text-5xl"></i>
            </div>
            <h2 class="text-3xl font-extrabold text-slate-800 dark:text-white mb-2">
                {{ $attempt->status === 'passed' ? 'مبارك! لقد اجتزت الاختبار' : 'للأسف، لم تجتز الاختبار هذه المرة' }}
            </h2>
            <p class="text-slate-500 dark:text-slate-400 mb-8 text-lg">
                لقد حصلت على نسبة <span class="font-bold text-slate-700 dark:text-slate-300">{{ number_format($attempt->percentage, 1) }}%</span>
            </p>
            
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8 text-center">
                <div class="bg-slate-50 dark:bg-slate-800 rounded-2xl p-4">
                    <span class="block text-sm text-slate-500 dark:text-slate-400 mb-1">الدرجة المطلوبة للنجاح</span>
                    <span class="block font-bold text-lg dark:text-white">{{ $quiz->passing_score }}%</span>
                </div>
                <div class="bg-slate-50 dark:bg-slate-800 rounded-2xl p-4">
                    <span class="block text-sm text-slate-500 dark:text-slate-400 mb-1">درجتك</span>
                    <span class="block font-bold text-lg {{ $attempt->status === 'passed' ? 'text-green-600 dark:text-green-500' : 'text-red-600 dark:text-red-500' }}">{{ $attempt->score }} نقطة</span>
                </div>
                <div class="bg-slate-50 dark:bg-slate-800 rounded-2xl p-4">
                    <span class="block text-sm text-slate-500 dark:text-slate-400 mb-1">الوقت المستغرق</span>
                    <span class="block font-bold text-lg dark:text-white">{{ floor($attempt->duration / 60) }} دقيقة {{ $attempt->duration % 60 }} ثانية</span>
                </div>
            </div>

            <a href="{{ route('student.exams-assignments', ['activeTab' => 'exams']) }}" class="inline-flex items-center justify-center px-8 py-3 bg-primary hover:bg-primary-dark text-white rounded-xl font-bold transition-all shadow-md hover:shadow-lg gap-2">
                <i class="fa-solid fa-arrow-right"></i>
                العودة للامتحانات
            </a>
        </div>
    @else
        <!-- Exam Taking UI -->
        <div class="flex flex-col gap-6"
             x-data="{
                timeLeft: @entangle('timeLeft'),
                showWarningModal: false,
                warnings: @entangle('warnings'),
                init() {
                    if (this.timeLeft > 0) {
                        setInterval(() => {
                            this.timeLeft--;
                            if (this.timeLeft <= 0) {
                                @this.submit();
                            }
                        }, 1000);
                    }

                    // Anti-Cheat: Tab Visibility
                    document.addEventListener('visibilitychange', () => {
                        if (document.hidden && !@this.isFinished) {
                            @this.handleWarning();
                            this.showWarningModal = true;
                        }
                    });

                    // Anti-Cheat: Prevent Context Menu, Copy, Cut, Paste
                    document.addEventListener('contextmenu', event => event.preventDefault());
                    document.addEventListener('copy', event => event.preventDefault());
                    document.addEventListener('cut', event => event.preventDefault());
                    document.addEventListener('paste', event => event.preventDefault());
                },
                formatTime(seconds) {
                    if (seconds < 0) return 'مفتوح';
                    const totalSeconds = Math.max(0, Math.floor(Number(seconds) || 0));
                    const h = Math.floor(totalSeconds / 3600);
                    const m = Math.floor((totalSeconds % 3600) / 60);
                    const s = totalSeconds % 60;

                    return `${h.toString().padStart(2, '0')}:${m.toString().padStart(2, '0')}:${s.toString().padStart(2, '0')}`;
                }
             }"
             style="user-select: none;">
            
            <!-- Header -->
            <div class="bg-white dark:bg-[#131E32] rounded-3xl p-6 border border-gray-100 dark:border-slate-800 shadow-sm flex flex-col md:flex-row justify-between items-center gap-4">
                <div>
                    <h1 class="text-2xl font-extrabold text-slate-800 dark:text-white">{{ $quiz->title }}</h1>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">{{ $quiz->description }}</p>
                </div>
                <div class="flex items-center gap-4 shrink-0">
                    <div class="flex items-center gap-2 px-4 py-2 bg-slate-50 dark:bg-slate-800 text-slate-700 dark:text-slate-300 rounded-xl font-bold"
                         :class="{ 'bg-red-50 text-red-600 dark:bg-red-500/20 dark:text-red-500': timeLeft > 0 && timeLeft <= 60 }">
                        <i class="fa-regular fa-clock text-primary" :class="{ 'text-red-600 dark:text-red-500': timeLeft > 0 && timeLeft <= 60 }"></i>
                        <span x-text="formatTime(timeLeft)"></span>
                    </div>
                    <div class="flex items-center gap-2 px-4 py-2 bg-slate-50 dark:bg-slate-800 text-slate-700 dark:text-slate-300 rounded-xl font-bold">
                        <i class="fa-solid fa-list-check text-primary"></i>
                        <span>الأسئلة: {{ count($questions) }}</span>
                    </div>
                </div>
            </div>

            <!-- Anti Cheat Warning Modal -->
            <div x-show="showWarningModal" 
                 style="display: none;" 
                 class="fixed inset-0 z-[100] flex items-center justify-center bg-black/90 backdrop-blur-md">
                <div class="bg-white dark:bg-slate-900 rounded-3xl p-8 max-w-lg text-center shadow-2xl border-2 border-red-500">
                    <div class="w-20 h-20 bg-red-100 text-red-600 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fa-solid fa-triangle-exclamation text-4xl"></i>
                    </div>
                    <h2 class="text-3xl font-black text-red-600 mb-4">تنبيه الغش!</h2>
                    <p class="text-slate-700 dark:text-slate-300 text-lg mb-6">
                        لقد قمت بالخروج من صفحة الاختبار وهذا يعتبر محاولة للغش. 
                        تم تسجيل إنذار ضدك. <br><br>
                        <strong>إنذاراتك الحالية: <span x-text="warnings"></span> / 3</strong>
                    </p>
                    <p class="text-red-500 font-bold mb-6 text-sm">
                        ملاحظة: عند وصول الإنذارات إلى 3 سيتم تسليم الاختبار فوراً وإغلاقه وتسجيل النتيجة كـ "راسب".
                    </p>
                    <button @click="showWarningModal = false" class="px-8 py-3 bg-red-600 hover:bg-red-700 text-white rounded-xl font-bold transition-all w-full">
                        فهمت، سأكمل الاختبار
                    </button>
                </div>
            </div>

            <!-- Questions -->
            <form wire:submit.prevent="submit" class="space-y-6">
                @forelse($questions as $index => $question)
                    <div class="bg-white dark:bg-[#131E32] rounded-3xl p-6 md:p-8 border border-gray-100 dark:border-slate-800 shadow-sm">
                        <div class="flex items-start gap-4 mb-6">
                            <span class="flex items-center justify-center w-8 h-8 shrink-0 bg-primary/10 text-primary font-bold rounded-lg text-sm">
                                {{ $index + 1 }}
                            </span>
                            <h3 class="text-lg font-bold text-slate-800 dark:text-white leading-relaxed">
                                {{ $question->question }}
                            </h3>
                        </div>

                        <div class="space-y-3">
                            @foreach($question->options as $option)
                                <label class="flex items-center p-4 border {{ isset($answers[$question->id]) && $answers[$question->id] == $option->id ? 'border-primary bg-primary/5 dark:bg-primary/10' : 'border-gray-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800' }} rounded-2xl cursor-pointer transition-all">
                                    <input type="radio" wire:model.defer="answers.{{ $question->id }}" value="{{ $option->id }}" class="w-5 h-5 text-primary border-gray-300 focus:ring-primary dark:border-slate-600 dark:bg-slate-700">
                                    <span class="mr-4 text-slate-700 dark:text-slate-300 font-medium">
                                        {{ $option->option }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <div class="bg-white dark:bg-[#131E32] rounded-3xl p-8 border border-gray-100 dark:border-slate-800 shadow-sm text-center text-slate-500 dark:text-slate-400">
                        لا توجد أسئلة مضافة في هذا الاختبار حالياً.
                    </div>
                @endforelse

                @if(count($questions) > 0)
                    <!-- Submit Action -->
                    <div class="flex justify-end pt-4">
                        <button type="submit" class="px-8 py-4 bg-primary hover:bg-primary-dark text-white rounded-2xl font-bold text-lg transition-all shadow-lg hover:shadow-xl hover:-translate-y-1 flex items-center gap-3">
                            <i class="fa-solid fa-paper-plane"></i>
                            تسليم الاختبار
                        </button>
                    </div>
                @endif
            </form>
        </div>
    @endif
</div>
