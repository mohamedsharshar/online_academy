<div>
    <div class="max-w-[1000px] mx-auto pt-10 pb-16">
        <!-- Breadcrumbs -->
        <nav class="flex flex-wrap items-center gap-2 text-sm font-medium text-slate-500 mb-8 px-2">
            <a href="{{ route('student.dashboard') }}" class="hover:text-primary transition-colors">الرئيسية</a>
            <i class="fa-solid fa-chevron-left text-[10px]"></i>
            <a href="{{ route('student.exams-assignments') }}" class="hover:text-primary transition-colors">الامتحانات والواجبات</a>
            <i class="fa-solid fa-chevron-left text-[10px]"></i>
            <span class="text-slate-800 dark:text-slate-200 font-bold truncate max-w-[200px] sm:max-w-xs">{{ $assignment->title }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content: File Uploads & Notes -->
            <div class="lg:col-span-2 space-y-6">
                
                <div class="bg-white dark:bg-[#131E32] rounded-[32px] p-6 sm:p-8 shadow-2xl shadow-slate-200/50 dark:shadow-none border border-slate-100 dark:border-slate-800 relative overflow-hidden">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-14 h-14 bg-primary/10 text-primary rounded-2xl flex items-center justify-center text-2xl shrink-0">
                            <i class="fa-solid fa-cloud-arrow-up"></i>
                        </div>
                        <div>
                            <h1 class="text-2xl font-black text-slate-800 dark:text-white">تسليم الواجب</h1>
                            <p class="text-slate-500 dark:text-slate-400 font-bold text-sm mt-1">{{ $assignment->title }}</p>
                        </div>
                    </div>

                    <form wire:submit.prevent="saveSubmission">
                        
                        <!-- Upload Area -->
                        <div class="mb-8">
                            <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-3">
                                الملفات المرفقة <span class="text-red-500">*</span>
                            </label>
                            
                            @if($submission->grade === null)
                            <div class="border-2 border-dashed border-gray-300 dark:border-slate-700 rounded-2xl p-8 text-center hover:border-primary dark:hover:border-primary transition-colors cursor-pointer relative bg-slate-50 dark:bg-slate-800/50 mb-4 group">
                                <input type="file" wire:model="newFiles" multiple class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.zip,.rar">
                                
                                <div wire:loading wire:target="newFiles" class="py-4">
                                    <i class="fa-solid fa-circle-notch fa-spin text-primary text-4xl mb-3"></i>
                                    <p class="text-sm font-bold text-slate-600 dark:text-slate-400">جاري معالجة الملفات...</p>
                                </div>
                                
                                <div wire:loading.remove wire:target="newFiles">
                                    <div class="w-16 h-16 bg-white dark:bg-slate-800 text-slate-400 rounded-full flex items-center justify-center text-2xl mx-auto mb-4 shadow-sm group-hover:text-primary transition-colors group-hover:scale-110 duration-300">
                                        <i class="fa-solid fa-file-arrow-up"></i>
                                    </div>
                                    <p class="text-base font-bold text-slate-700 dark:text-slate-300 mb-1">اضغط هنا أو اسحب الملفات للرفع</p>
                                    <p class="text-xs text-slate-500">يدعم: PDF, DOC, Images, ZIP (الحد الأقصى للملف: 10MB)</p>
                                </div>
                            </div>
                            @error('newFiles.*') <span class="text-red-500 text-xs mt-1 block font-bold mb-4">{{ $message }}</span> @enderror
                            @endif

                            <!-- Uploaded Files List -->
                            <div class="space-y-3">
                                @forelse($submission->file ?? [] as $index => $file)
                                    <div class="flex items-center justify-between p-4 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl shadow-sm">
                                        <div class="flex items-center gap-3 overflow-hidden">
                                            <div class="w-10 h-10 rounded-lg bg-blue-50 dark:bg-blue-500/10 text-blue-500 flex items-center justify-center shrink-0">
                                                <i class="fa-solid fa-file-lines text-lg"></i>
                                            </div>
                                            <div class="truncate">
                                                <p class="text-sm font-bold text-slate-700 dark:text-slate-200 truncate">{{ $file['name'] ?? 'ملف مرفق' }}</p>
                                                <p class="text-xs text-slate-500">{{ isset($file['size']) ? number_format($file['size'] / 1024, 2) . ' KB' : '' }}</p>
                                            </div>
                                        </div>
                                        
                                        @if($submission->grade === null)
                                        <button type="button" wire:click="deleteFile({{ $index }})" 
                                                class="w-8 h-8 rounded-full hover:bg-red-50 text-red-400 hover:text-red-600 dark:hover:bg-red-500/20 dark:hover:text-red-400 flex items-center justify-center transition-colors shrink-0"
                                                title="حذف الملف">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                        @endif
                                    </div>
                                @empty
                                    <div class="text-center p-6 border border-dashed border-slate-200 dark:border-slate-700 rounded-xl">
                                        <i class="fa-solid fa-folder-open text-slate-300 dark:text-slate-600 text-3xl mb-2"></i>
                                        <p class="text-sm text-slate-500 font-medium">لم تقم برفع أي ملفات حتى الآن</p>
                                    </div>
                                @endforelse

                                <!-- Preview New Selected Files -->
                                @if($newFiles)
                                    <div class="pt-4 mt-4 border-t border-slate-100 dark:border-slate-800">
                                        <p class="text-xs font-bold text-primary mb-3">ملفات جديدة جاهزة للحفظ:</p>
                                        @foreach($newFiles as $newFile)
                                            <div class="flex items-center gap-3 p-3 bg-primary/5 border border-primary/20 rounded-xl mb-2">
                                                <i class="fa-solid fa-file-circle-check text-primary"></i>
                                                <span class="text-sm font-bold text-slate-700 dark:text-slate-300 truncate">{{ $newFile->getClientOriginalName() }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Notes -->
                        <div class="mb-8">
                            <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-3">ملاحظات للمدرس (اختياري)</label>
                            <textarea wire:model="feedback" rows="4" 
                                      {{ $submission->grade !== null ? 'disabled' : '' }}
                                      class="w-full border-gray-200 dark:border-slate-700 dark:bg-slate-800 rounded-xl p-4 focus:ring-primary focus:border-primary text-sm font-medium transition-colors" 
                                      placeholder="إذا كان لديك أي توضيح بخصوص الواجب، اكتبه هنا..."></textarea>
                            @error('feedback') <span class="text-red-500 text-xs mt-1 block font-bold">{{ $message }}</span> @enderror
                        </div>

                        @if($submission->grade === null)
                            <div class="flex gap-4">
                                <a href="{{ route('student.exams-assignments') }}" class="flex-1 py-4 bg-gray-100 text-gray-700 dark:bg-slate-800 dark:text-gray-300 font-bold rounded-2xl hover:bg-gray-200 dark:hover:bg-slate-700 transition-colors text-center">
                                    رجوع
                                </a>
                                <button type="submit" 
                                        class="flex-[2] py-4 bg-primary text-white font-bold rounded-2xl shadow-xl shadow-primary/30 hover:bg-primary-dark transition-all hover:-translate-y-1 relative overflow-hidden group" 
                                        wire:loading.attr="disabled" wire:target="saveSubmission, newFiles">
                                    <span wire:loading.remove wire:target="saveSubmission" class="relative z-10 flex items-center justify-center gap-2">
                                        حفظ التسليم <i class="fa-solid fa-check-double"></i>
                                    </span>
                                    <span wire:loading wire:target="saveSubmission" class="relative z-10 flex items-center justify-center gap-2">
                                        جاري الحفظ... <i class="fa-solid fa-spinner fa-spin"></i>
                                    </span>
                                    <div class="absolute inset-0 bg-white/20 translate-y-full group-hover:translate-y-0 transition-transform duration-300 ease-out"></div>
                                </button>
                            </div>
                        @endif
                    </form>
                </div>
            </div>

            <!-- Sidebar: Assignment Info -->
            <div class="space-y-6">
                <!-- Info Card -->
                <div class="bg-white dark:bg-[#131E32] rounded-[32px] p-6 shadow-xl shadow-slate-200/50 dark:shadow-none border border-slate-100 dark:border-slate-800">
                    <h3 class="font-black text-lg text-slate-800 dark:text-white mb-6 flex items-center gap-2">
                        <i class="fa-solid fa-circle-info text-primary"></i> تفاصيل الواجب
                    </h3>
                    
                    <div class="space-y-4">
                        <div class="flex items-start justify-between border-b border-slate-100 dark:border-slate-800 pb-4">
                            <span class="text-sm font-medium text-slate-500">حالة التسليم</span>
                            @if($submission->submitted_at)
                                <span class="bg-green-100 text-green-700 dark:bg-green-500/20 dark:text-green-400 px-3 py-1 rounded-full text-xs font-bold flex items-center gap-1">
                                    <i class="fa-solid fa-check"></i> تم التسليم
                                </span>
                            @else
                                <span class="bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400 px-3 py-1 rounded-full text-xs font-bold">
                                    لم يتم التسليم
                                </span>
                            @endif
                        </div>

                        <div class="flex items-start justify-between border-b border-slate-100 dark:border-slate-800 pb-4">
                            <span class="text-sm font-medium text-slate-500">حالة التقييم</span>
                            @if($submission->grade !== null)
                                <span class="text-green-600 dark:text-green-400 font-bold">تم التقييم</span>
                            @else
                                <span class="text-orange-500 font-bold">في انتظار التصحيح</span>
                            @endif
                        </div>

                        @if($submission->grade !== null)
                            <div class="flex items-start justify-between border-b border-slate-100 dark:border-slate-800 pb-4">
                                <span class="text-sm font-medium text-slate-500">الدرجة</span>
                                <span class="text-lg font-black text-slate-800 dark:text-white">{{ $submission->grade }} <span class="text-sm font-medium text-slate-500">/ {{ $assignment->full_mark ?? 100 }}</span></span>
                            </div>
                        @endif

                        <div class="flex items-start justify-between">
                            <span class="text-sm font-medium text-slate-500">آخر موعد للتسليم</span>
                            <span class="text-sm font-bold text-slate-800 dark:text-slate-300 text-left" dir="ltr">
                                {{ $assignment->due_date ? \Carbon\Carbon::parse($assignment->due_date)->format('d M Y - h:i A') : 'مفتوح' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
