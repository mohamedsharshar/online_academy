<div class="max-w-[1200px] mx-auto space-y-8 pb-10 relative">
    <!-- Loading Overlay -->
    <div wire:loading class="absolute inset-0 z-50 bg-gray-50/50 dark:bg-[#080C14]/50 backdrop-blur-sm rounded-3xl flex items-center justify-center">
        <div class="w-12 h-12 border-4 border-primary border-t-transparent rounded-full animate-spin"></div>
    </div>

    <!-- Header -->
    <div>
        <h1 class="text-3xl font-black dark:text-white mb-2 flex items-center gap-3">الامتحانات والواجبات <i class="fa-solid fa-file-signature text-primary"></i></h1>
        <p class="text-slate-500 dark:text-slate-400 font-medium">تابع التقييمات المطلوبة منك وأنجزها في الوقت المحدد</p>
    </div>

    <!-- Main Tabs -->
    <div class="flex border-b border-gray-200 dark:border-slate-800">
        <button wire:click="setTab('assignments')" class="px-8 py-4 text-sm font-bold border-b-2 transition-colors {{ $activeTab === 'assignments' ? 'border-primary text-primary' : 'border-transparent text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-300' }}">
            <i class="fa-solid fa-file-pen ml-2"></i> الواجبات
        </button>
        <button wire:click="setTab('exams')" class="px-8 py-4 text-sm font-bold border-b-2 transition-colors {{ $activeTab === 'exams' ? 'border-primary text-primary' : 'border-transparent text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-300' }}">
            <i class="fa-solid fa-clipboard-check ml-2"></i> الامتحانات القصيرة
        </button>
    </div>

    @if($activeTab === 'assignments')
        <!-- Assignments Section -->
        <div class="space-y-6">
            <!-- Filters -->
            <div class="flex flex-wrap items-center gap-2 bg-white dark:bg-[#131E32] p-1.5 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm inline-flex">
                <button wire:click="setAssignmentFilter('all')" class="px-5 py-2 rounded-xl text-sm font-bold transition-all {{ $assignmentFilter === 'all' ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-slate-600 dark:text-slate-400 hover:bg-gray-50 dark:hover:bg-slate-800' }}">الكل</button>
                <button wire:click="setAssignmentFilter('pending')" class="px-5 py-2 rounded-xl text-sm font-bold transition-all {{ $assignmentFilter === 'pending' ? 'bg-amber-50 text-amber-600 dark:bg-amber-500/10 dark:text-amber-500' : 'text-slate-600 dark:text-slate-400 hover:bg-gray-50 dark:hover:bg-slate-800' }}">مطلوبة</button>
                <button wire:click="setAssignmentFilter('submitted')" class="px-5 py-2 rounded-xl text-sm font-bold transition-all {{ $assignmentFilter === 'submitted' ? 'bg-green-50 text-green-600 dark:bg-green-500/10 dark:text-green-500' : 'text-slate-600 dark:text-slate-400 hover:bg-gray-50 dark:hover:bg-slate-800' }}">تم التسليم</button>
                <button wire:click="setAssignmentFilter('late')" class="px-5 py-2 rounded-xl text-sm font-bold transition-all {{ $assignmentFilter === 'late' ? 'bg-red-50 text-red-600 dark:bg-red-500/10 dark:text-red-500' : 'text-slate-600 dark:text-slate-400 hover:bg-gray-50 dark:hover:bg-slate-800' }}">متأخرة</button>
            </div>

            <!-- List -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                @forelse($assignments as $assignment)
                    @php
                        $submission = $assignment->submissions->first();
                        $isSubmitted = $submission && $submission->submitted_at !== null;
                        $isLate = !$isSubmitted && $assignment->due_date && $assignment->due_date->isPast();
                    @endphp
                    <div class="bg-white dark:bg-[#131E32] rounded-3xl p-6 border border-gray-100 dark:border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-6 shadow-sm hover:shadow-md transition-shadow">
                        <div class="flex items-start gap-4 flex-1">
                            <div class="w-12 h-12 rounded-2xl flex items-center justify-center shrink-0 {{ $isSubmitted ? 'bg-green-50 text-green-600 dark:bg-green-500/10 dark:text-green-500' : ($isLate ? 'bg-red-50 text-red-600 dark:bg-red-500/10 dark:text-red-500' : 'bg-primary/10 text-primary') }}">
                                <i class="fa-solid fa-file-pen text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold dark:text-white mb-1">{{ $assignment->title }}</h3>
                                <p class="text-sm text-slate-500 dark:text-slate-400 mb-3">{{ $assignment->course->title ?? 'كورس عام' }}</p>
                                
                                <div class="flex flex-wrap items-center gap-3 text-xs font-bold">
                                    <span class="flex items-center gap-1.5 px-3 py-1 bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-400 rounded-lg">
                                        <i class="fa-regular fa-clock"></i> 
                                        آخر موعد: {{ $assignment->due_date ? $assignment->due_date->translatedFormat('d F Y') : 'مفتوح' }}
                                    </span>
                                    @if($isSubmitted && $submission->grade !== null)
                                        <span class="flex items-center gap-1.5 px-3 py-1 bg-green-50 dark:bg-green-500/10 text-green-600 dark:text-green-500 rounded-lg">
                                            الدرجة: {{ $submission->grade }} / {{ $assignment->max_grade }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="shrink-0 flex sm:flex-col justify-end gap-2">
                            @if($isSubmitted)
                                <a href="{{ route('student.assignments.submit', $assignment->id) }}" class="px-5 py-2.5 bg-green-500 hover:bg-green-600 text-white font-bold rounded-xl w-full text-center transition-colors block flex items-center justify-center gap-1.5" title="عرض أو تعديل الواجب">
                                    تم التسليم <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                            @else
                                <a href="{{ route('student.assignments.submit', $assignment->id) }}" class="px-5 py-2.5 bg-primary hover:bg-primary/90 text-white font-bold rounded-xl w-full text-center transition-colors block">
                                    تسليم الواجب
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-12 text-center">
                        <div class="w-16 h-16 bg-slate-50 dark:bg-slate-800 text-slate-400 rounded-full flex items-center justify-center text-3xl mb-4 mx-auto">
                            <i class="fa-solid fa-file-circle-check"></i>
                        </div>
                        <h3 class="text-lg font-bold dark:text-white mb-1">لا توجد واجبات لعرضها</h3>
                        <p class="text-slate-500 text-sm">ليس لديك أي واجبات مطابقة للفلتر المحدد.</p>
                    </div>
                @endforelse
            </div>
            
            <div class="mt-6">
                {{ $assignments->links() }}
            </div>
        </div>
    @endif

    @if($activeTab === 'exams')
        <!-- Exams Section -->
        <div class="space-y-6">
            <!-- Filters -->
            <div class="flex flex-wrap items-center gap-2 bg-white dark:bg-[#131E32] p-1.5 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm inline-flex">
                <button wire:click="setExamFilter('all')" class="px-5 py-2 rounded-xl text-sm font-bold transition-all {{ $examFilter === 'all' ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-slate-600 dark:text-slate-400 hover:bg-gray-50 dark:hover:bg-slate-800' }}">الكل</button>
                <button wire:click="setExamFilter('available')" class="px-5 py-2 rounded-xl text-sm font-bold transition-all {{ $examFilter === 'available' ? 'bg-amber-50 text-amber-600 dark:bg-amber-500/10 dark:text-amber-500' : 'text-slate-600 dark:text-slate-400 hover:bg-gray-50 dark:hover:bg-slate-800' }}">متاح للاختبار</button>
                <button wire:click="setExamFilter('passed')" class="px-5 py-2 rounded-xl text-sm font-bold transition-all {{ $examFilter === 'passed' ? 'bg-green-50 text-green-600 dark:bg-green-500/10 dark:text-green-500' : 'text-slate-600 dark:text-slate-400 hover:bg-gray-50 dark:hover:bg-slate-800' }}">تم الاجتياز</button>
                <button wire:click="setExamFilter('failed')" class="px-5 py-2 rounded-xl text-sm font-bold transition-all {{ $examFilter === 'failed' ? 'bg-red-50 text-red-600 dark:bg-red-500/10 dark:text-red-500' : 'text-slate-600 dark:text-slate-400 hover:bg-gray-50 dark:hover:bg-slate-800' }}">قيد المحاولة</button>
            </div>

            <!-- List -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($exams as $exam)
                    @php
                        $bestAttempt = $exam->attempts->where('status', 'passed')->first() ?? $exam->attempts->sortByDesc('score')->first();
                        $isPassed = $bestAttempt && $bestAttempt->status === 'passed';
                    @endphp
                    <div class="bg-white dark:bg-[#131E32] rounded-3xl p-6 border border-gray-100 dark:border-slate-800 flex flex-col shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group">
                        <!-- Top Ribbon for passed exams -->
                        @if($isPassed)
                            <div class="absolute top-0 right-0 bg-green-500 text-white text-[10px] font-bold px-8 py-1 rotate-45 translate-x-7 translate-y-3 shadow-md">
                                مجتاز
                            </div>
                        @endif

                        <div class="w-12 h-12 rounded-2xl flex items-center justify-center mb-4 {{ $isPassed ? 'bg-green-50 text-green-600 dark:bg-green-500/10 dark:text-green-500' : 'bg-primary/10 text-primary' }}">
                            <i class="fa-solid fa-clipboard-question text-xl"></i>
                        </div>
                        
                        <h3 class="text-lg font-bold dark:text-white mb-1 line-clamp-1" title="{{ $exam->title }}">{{ $exam->title }}</h3>
                        <p class="text-sm text-slate-500 dark:text-slate-400 mb-4 line-clamp-1">{{ $exam->course->title ?? 'كورس عام' }}</p>
                        
                        <div class="space-y-2 mb-6 text-sm font-medium">
                            <div class="flex items-center justify-between text-slate-600 dark:text-slate-400 bg-slate-50 dark:bg-slate-800/50 p-2.5 rounded-xl">
                                <span class="flex items-center gap-2"><i class="fa-regular fa-clock text-primary w-4"></i> المدة:</span>
                                <span class="font-bold text-slate-800 dark:text-white">{{ $exam->duration }} دقيقة</span>
                            </div>
                            <div class="flex items-center justify-between text-slate-600 dark:text-slate-400 bg-slate-50 dark:bg-slate-800/50 p-2.5 rounded-xl">
                                <span class="flex items-center gap-2"><i class="fa-solid fa-bullseye text-primary w-4"></i> درجة النجاح:</span>
                                <span class="font-bold text-slate-800 dark:text-white">{{ $exam->passing_score }}%</span>
                            </div>
                            @if($bestAttempt)
                            <div class="flex items-center justify-between p-2.5 rounded-xl {{ $isPassed ? 'bg-green-50 dark:bg-green-500/10 text-green-700 dark:text-green-400' : 'bg-red-50 dark:bg-red-500/10 text-red-700 dark:text-red-400' }}">
                                <span class="flex items-center gap-2"><i class="fa-solid fa-chart-line w-4"></i> أفضل نتيجة:</span>
                                <span class="font-bold">{{ $bestAttempt->score }}%</span>
                            </div>
                            @endif
                        </div>
                        
                        <div class="mt-auto">
                            @if($isPassed)
                                <button class="w-full text-center bg-green-50 text-green-600 font-bold py-3 rounded-xl cursor-default dark:bg-green-500/10 dark:text-green-500 border border-green-200 dark:border-green-500/20">
                                    نجحت في الاختبار <i class="fa-solid fa-medal ml-1"></i>
                                @php
                                    $hasPendingRetake = $exam->retakeRequests->isNotEmpty();
                                @endphp
                                @if($hasPendingRetake)
                                    <button disabled class="w-full py-3 bg-orange-100 text-orange-600 dark:bg-orange-500/20 dark:text-orange-500 font-bold rounded-xl cursor-not-allowed">
                                        طلب الإعادة قيد المراجعة <i class="fa-solid fa-clock ml-1"></i>
                                    </button>
                                @else
                                    <button wire:click="confirmRetake({{ $exam->id }})" class="w-full py-3 bg-slate-100 text-slate-700 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600 font-bold rounded-xl transition-all hover:-translate-y-0.5">
                                        طلب إعادة اختبار
                                    </button>
                                @endif
                            @else
                                <button wire:click="confirmStart({{ $exam->id }}, '{{ addslashes($exam->title) }}')" class="w-full py-3 bg-primary hover:bg-primary/90 text-white font-bold rounded-xl shadow-md shadow-primary/20 transition-all hover:-translate-y-0.5">
                                    بدء الاختبار
                                </button>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-12 text-center">
                        <div class="w-16 h-16 bg-slate-50 dark:bg-slate-800 text-slate-400 rounded-full flex items-center justify-center text-3xl mb-4 mx-auto">
                            <i class="fa-solid fa-list-check"></i>
                        </div>
                        <h3 class="text-lg font-bold dark:text-white mb-1">لا توجد امتحانات لعرضها</h3>
                        <p class="text-slate-500 text-sm">ليس لديك أي امتحانات مطابقة للفلتر المحدد.</p>
                    </div>
                @endforelse
            </div>
            
            <div class="mt-6">
                {{ $exams->links() }}
            </div>
        </div>
    @endif

    <!-- Start Exam Modal -->
    <div x-data="{ open: false }" 
         x-on:open-modal.window="if ($event.detail[0] === 'start-exam-modal') open = true" 
         x-on:close-modal.window="if ($event.detail[0] === 'start-exam-modal') open = false" 
         x-show="open" 
         style="display: none;" 
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm">
        <div x-show="open" x-transition class="bg-white dark:bg-slate-900 rounded-3xl p-6 md:p-8 w-full max-w-md shadow-2xl relative">
            <button @click="open = false" class="absolute top-4 left-4 text-gray-400 hover:text-gray-600 dark:hover:text-white transition-colors">
                <i class="fa-solid fa-times text-xl"></i>
            </button>
            
            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">
                    <i class="fa-solid fa-clipboard-question"></i>
                </div>
                <h3 class="text-2xl font-bold text-slate-800 dark:text-white">تأكيد بدء الاختبار</h3>
                <p class="text-slate-500 mt-2 font-medium">{{ $examToStartTitle }}</p>
            </div>
            
            <div class="bg-blue-50 dark:bg-blue-500/10 text-blue-700 dark:text-blue-400 p-4 rounded-xl mb-6 text-sm font-bold border border-blue-100 dark:border-blue-500/20">
                <i class="fa-solid fa-circle-exclamation ml-1"></i> بمجرد التأكيد، سيبدأ المؤقت ولن يمكنك إيقافه حتى لو خرجت من الصفحة. 
                أيضاً سيتم منع الغش وتسجيل إنذارات عند الخروج من التبويبة.
            </div>

            <div class="flex gap-3">
                <button @click="open = false" class="flex-1 py-3 bg-gray-100 text-gray-700 dark:bg-slate-800 dark:text-gray-300 font-bold rounded-xl hover:bg-gray-200 dark:hover:bg-slate-700 transition-colors">
                    إلغاء
                </button>
                <button wire:click="startExam" class="flex-1 py-3 bg-primary text-white font-bold rounded-xl shadow-md hover:bg-primary-dark transition-colors">
                    أنا مستعد، ابدأ
                </button>
            </div>
        </div>
    </div>

    <!-- Retake Request Modal -->
    <div x-data="{ open: false }" 
         x-on:open-modal.window="if ($event.detail[0] === 'retake-exam-modal') open = true" 
         x-on:close-modal.window="if ($event.detail[0] === 'retake-exam-modal') open = false" 
         x-show="open" 
         style="display: none;" 
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm">
        <div x-show="open" x-transition class="bg-white dark:bg-slate-900 rounded-3xl p-6 md:p-8 w-full max-w-md shadow-2xl relative">
            <button @click="open = false" class="absolute top-4 left-4 text-gray-400 hover:text-gray-600 dark:hover:text-white transition-colors">
                <i class="fa-solid fa-times text-xl"></i>
            </button>
            
            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-orange-100 text-orange-600 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">
                    <i class="fa-solid fa-rotate-right"></i>
                </div>
                <h3 class="text-2xl font-bold text-slate-800 dark:text-white">طلب إعادة الاختبار</h3>
                <p class="text-slate-500 mt-2 text-sm">سيتم إرسال هذا الطلب للمدرس لمراجعته والموافقة عليه لتتمكن من أداء الاختبار مجدداً.</p>
            </div>
            
            <form wire:submit.prevent="submitRetakeRequest">
                <div class="mb-4">
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">سبب طلب الإعادة:</label>
                    <textarea wire:model="retakeReason" rows="3" class="w-full border-gray-200 dark:border-slate-700 dark:bg-slate-800 rounded-xl p-3 focus:ring-primary focus:border-primary" placeholder="اكتب سبب طلبك لإعادة الاختبار هنا... (حدث مشكلة تقنية، أطمح لدرجة أفضل، إلخ)"></textarea>
                    @error('retakeReason') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="flex gap-3">
                    <button type="button" @click="open = false" class="flex-1 py-3 bg-gray-100 text-gray-700 dark:bg-slate-800 dark:text-gray-300 font-bold rounded-xl hover:bg-gray-200 dark:hover:bg-slate-700 transition-colors">
                        إلغاء
                    </button>
                    <button type="submit" class="flex-1 py-3 bg-orange-500 text-white font-bold rounded-xl shadow-md hover:bg-orange-600 transition-colors">
                        إرسال الطلب
                    </button>
                </div>
            </form>
        </div>
    </div>


</div>
