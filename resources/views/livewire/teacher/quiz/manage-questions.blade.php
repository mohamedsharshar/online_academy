<div>
    <div class="flex justify-between items-center mb-6">
        <h3 class="text-xl font-bold text-gray-900 dark:text-white">أسئلة الاختبار</h3>
        <button wire:click="openModal" class="bg-primary hover:bg-primary/90 text-white px-4 py-2 rounded-xl font-medium transition-colors shadow-sm shadow-primary/30 flex items-center gap-2">
            <i class="fa-solid fa-plus"></i>
            <span>إضافة سؤال</span>
        </button>
    </div>

    <!-- Questions List -->
    <div class="space-y-4">
        @forelse($this->questions as $index => $question)
            <div class="bg-white dark:bg-[#080C14] rounded-2xl p-5 border border-gray-100 dark:border-gray-800 shadow-sm relative group">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex items-start gap-4">
                        <div class="flex flex-col items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                            <button wire:click="moveUp({{ $question->id }})" class="text-gray-400 hover:text-primary transition-colors disabled:opacity-30" {{ $index === 0 ? 'disabled' : '' }}>
                                <i class="fa-solid fa-chevron-up"></i>
                            </button>
                            <span class="text-xs font-bold text-gray-500">{{ $index + 1 }}</span>
                            <button wire:click="moveDown({{ $question->id }})" class="text-gray-400 hover:text-primary transition-colors disabled:opacity-30" {{ $index === $this->questions->count() - 1 ? 'disabled' : '' }}>
                                <i class="fa-solid fa-chevron-down"></i>
                            </button>
                        </div>
                        <div>
                            <div class="flex items-center gap-3 mb-2">
                                <span class="text-xs font-medium bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-300 px-2 py-1 rounded-lg">
                                    @if($question->type === 'multiple_choice') اختيارات متعددة
                                    @elseif($question->type === 'true_false') صح / خطأ
                                    @else إجابة قصيرة @endif
                                </span>
                                <span class="text-xs font-medium bg-blue-50 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400 px-2 py-1 rounded-lg">
                                    {{ $question->points }} نقطة
                                </span>
                            </div>
                            <h4 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">{{ $question->question }}</h4>
                            
                            <!-- Options -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 mt-2">
                                @foreach($question->options as $option)
                                    <div class="flex items-center gap-2 p-2 rounded-lg border {{ $option->is_correct ? 'border-green-200 bg-green-50 dark:border-green-900/50 dark:bg-green-900/20' : 'border-gray-100 bg-gray-50 dark:border-gray-800 dark:bg-gray-800/50' }}">
                                        @if($option->is_correct)
                                            <i class="fa-solid fa-check-circle text-green-500"></i>
                                        @else
                                            <i class="fa-regular fa-circle text-gray-300 dark:text-gray-600"></i>
                                        @endif
                                        <span class="{{ $option->is_correct ? 'text-green-700 dark:text-green-400 font-medium' : 'text-gray-600 dark:text-gray-400' }}">{{ $option->option }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-2">
                        <button wire:click="editQuestion({{ $question->id }})" class="w-8 h-8 rounded-lg bg-gray-50 text-gray-500 hover:bg-primary hover:text-white dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-primary transition-colors flex items-center justify-center">
                            <i class="fa-solid fa-pen"></i>
                        </button>
                        <button wire:click="confirmDelete({{ $question->id }})" class="w-8 h-8 rounded-lg bg-red-50 text-red-500 hover:bg-red-500 hover:text-white dark:bg-red-900/30 dark:text-red-400 dark:hover:bg-red-500 transition-colors flex items-center justify-center">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-12 bg-white dark:bg-[#080C14] rounded-2xl border border-gray-100 dark:border-gray-800 border-dashed">
                <div class="w-16 h-16 bg-gray-50 dark:bg-gray-800 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fa-solid fa-clipboard-question text-2xl text-gray-400"></i>
                </div>
                <h4 class="text-lg font-medium text-gray-900 dark:text-white mb-2">لا توجد أسئلة</h4>
                <p class="text-gray-500 dark:text-gray-400 mb-6">لم تقم بإضافة أي أسئلة لهذا الاختبار بعد.</p>
                <button wire:click="openModal" class="bg-primary hover:bg-primary/90 text-white px-5 py-2.5 rounded-xl font-medium transition-colors inline-flex items-center gap-2">
                    <i class="fa-solid fa-plus"></i>
                    <span>إضافة السؤال الأول</span>
                </button>
            </div>
        @endforelse
    </div>

    <!-- Modal Form -->
    @if($showModal)
    <div class="relative z-50" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-gray-900/75 backdrop-blur-sm transition-opacity" aria-hidden="true"></div>

        <div class="fixed inset-0 z-10 overflow-y-auto">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <!-- Modal Panel -->
                <div class="relative inline-block align-bottom bg-white dark:bg-slate-900 rounded-3xl text-right overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-3xl w-full border border-slate-200 dark:border-slate-800">
                    <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex justify-between items-center bg-slate-50/50 dark:bg-slate-800/50">
                        <h3 class="text-xl font-black text-slate-800 dark:text-white flex items-center gap-2">
                            <i class="fa-solid fa-file-circle-question text-primary"></i>
                            {{ $isEdit ? 'تعديل السؤال' : 'إضافة سؤال جديد' }}
                        </h3>
                        <button wire:click="$set('showModal', false)" class="w-8 h-8 flex items-center justify-center rounded-full text-slate-400 hover:text-slate-600 hover:bg-slate-200 dark:hover:text-slate-300 dark:hover:bg-slate-700 transition-all">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                
                <div class="p-6">
                    <div class="space-y-6">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">نوع السؤال</label>
                                <select wire:model.live="type" class="block w-full rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/50 px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary dark:text-slate-200 transition-all shadow-sm">
                                    <option value="multiple_choice">اختيارات متعددة</option>
                                    <option value="true_false">صح / خطأ</option>
                                    <option value="short_answer">إجابة قصيرة</option>
                                </select>
                                @error('type') <span class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">النقاط</label>
                                <input type="number" wire:model="points" min="1" class="block w-full rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/50 px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary dark:text-slate-200 transition-all shadow-sm">
                                @error('points') <span class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">نص السؤال <span class="text-red-500">*</span></label>
                            <textarea wire:model="questionText" rows="3" class="block w-full rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/50 px-4 py-3 text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary dark:text-slate-200 transition-all shadow-sm placeholder:text-slate-400" placeholder="اكتب نص السؤال هنا..."></textarea>
                            @error('questionText') <span class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</span> @enderror
                        </div>

                        <div class="bg-slate-50/50 dark:bg-slate-800/30 rounded-2xl p-5 border border-slate-200 dark:border-slate-700/50 shadow-inner">
                            <div class="flex justify-between items-center mb-5">
                                <label class="block text-sm font-bold text-slate-700 dark:text-slate-300">الإجابات والخيارات</label>
                                @if($type === 'multiple_choice' || $type === 'short_answer')
                                <button wire:click="addOption" type="button" class="text-xs text-primary hover:text-primary/80 font-bold bg-primary/10 hover:bg-primary/20 px-3 py-1.5 rounded-lg transition-all flex items-center gap-1.5">
                                    <i class="fa-solid fa-plus"></i> إضافة خيار
                                </button>
                                @endif
                            </div>

                            @error('options')
                                <div class="mb-4 p-3 rounded-xl bg-red-50 text-red-600 dark:bg-red-500/10 dark:text-red-400 text-sm font-medium border border-red-100 dark:border-red-500/20 flex items-center gap-2">
                                    <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                </div>
                            @enderror

                            <div class="space-y-2">
                                @foreach($options as $index => $option)
                                    <div class="flex items-center gap-3 p-2 rounded-xl border transition-all {{ $option['is_correct'] ? 'border-green-500 bg-green-50/50 dark:border-green-500/30 dark:bg-green-500/10' : 'border-transparent hover:border-slate-200 dark:hover:border-slate-700/80' }}">
                                        @if($type === 'multiple_choice' || $type === 'true_false')
                                            <div class="flex-shrink-0">
                                                <button type="button" wire:click="setCorrectOption({{ $index }})" class="w-6 h-6 rounded-full border-2 flex items-center justify-center transition-all focus:outline-none {{ $option['is_correct'] ? 'border-green-500 bg-green-500 text-white shadow-md shadow-green-500/20' : 'border-slate-300 dark:border-slate-600 text-transparent hover:border-green-400 dark:hover:border-green-500' }}" title="تحديد كإجابة صحيحة">
                                                    <i class="fa-solid fa-check text-[10px]"></i>
                                                </button>
                                            </div>
                                        @endif
                                        
                                        <div class="flex-1 relative">
                                            <input type="text" wire:model="options.{{ $index }}.text" placeholder="اكتب الخيار هنا..." class="block w-full rounded-lg border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/50 px-3 py-2 text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary dark:text-slate-200 transition-all {{ $option['is_correct'] ? '!border-green-500/50 focus:!border-green-500 focus:!ring-green-500/20' : '' }}" {{ $type === 'true_false' ? 'readonly' : '' }}>
                                            @error('options.'.$index.'.text') <span class="text-red-500 text-xs mt-1 font-medium absolute -bottom-5 right-0">{{ $message }}</span> @enderror
                                        </div>

                                        @if(($type === 'multiple_choice' || $type === 'short_answer') && count($options) > 2)
                                            <button type="button" wire:click="removeOption({{ $index }})" class="flex-shrink-0 w-8 h-8 rounded-lg text-slate-400 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-500/10 transition-colors flex items-center justify-center focus:outline-none" title="حذف الخيار">
                                                <i class="fa-solid fa-trash text-sm"></i>
                                            </button>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="bg-slate-50/80 dark:bg-slate-800/50 px-6 py-4 border-t border-slate-100 dark:border-slate-800 flex justify-end gap-3 rounded-b-3xl">
                    <button wire:click="$set('showModal', false)" class="px-5 py-2.5 rounded-xl font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 transition-all">
                        إلغاء
                    </button>
                    <button wire:click="saveQuestion" class="bg-primary hover:bg-primary/90 text-white px-6 py-2.5 rounded-xl font-bold transition-all shadow-lg shadow-primary/30 flex items-center gap-2">
                        <i class="fa-solid fa-floppy-disk"></i>
                        حفظ السؤال
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Delete Warning Modal -->
    @if($showDeleteWarning)
    <div class="relative z-[60]" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-gray-900/75 backdrop-blur-sm transition-opacity" aria-hidden="true"></div>

        <div class="fixed inset-0 z-10 overflow-y-auto">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <!-- Modal Panel -->
                <div class="relative inline-block align-bottom bg-white dark:bg-[#080C14] rounded-3xl text-right overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full border border-gray-100 dark:border-gray-800">
                    <div class="p-6 text-center">
                        <div class="w-16 h-16 rounded-full bg-red-100 text-red-600 dark:bg-red-900/30 dark:text-red-500 flex items-center justify-center mx-auto mb-4 text-2xl">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">تحذير! يوجد محاولات لهذا الاختبار</h3>
                    <p class="text-gray-500 dark:text-gray-400 mb-6">لقد قام بعض الطلاب بالفعل بحل هذا الاختبار. حذف أو تعديل الأسئلة قد يؤثر على بيانات ونتائج المحاولات السابقة. هل أنت متأكد من رغبتك في حذف السؤال؟</p>
                    
                    <div class="flex justify-center gap-3">
                        <button wire:click="cancelDelete" class="px-5 py-2.5 rounded-xl font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
                            إلغاء
                        </button>
                        <button wire:click="deleteQuestion" class="bg-red-500 hover:bg-red-600 text-white px-6 py-2.5 rounded-xl font-medium transition-colors">
                            نعم، احذف السؤال
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
