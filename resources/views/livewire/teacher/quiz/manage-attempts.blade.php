<div>
    @if(!$viewingAttemptId)
        <!-- Attempts List -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
            <h3 class="text-xl font-bold text-gray-900 dark:text-white">محاولات الطلاب</h3>
            <div class="flex items-center gap-3 w-full sm:w-auto">
                <div class="relative flex-1 sm:w-64">
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                        <i class="fa-solid fa-search text-gray-400"></i>
                    </div>
                    <input wire:model.live="search" type="text" class="form-input block w-full rounded-2xl pr-10 border-gray-200 dark:border-gray-700 dark:bg-[#0A101A] dark:text-gray-300 focus:ring-primary focus:border-primary" placeholder="ابحث عن طالب...">
                </div>
                <select wire:model.live="status" class="form-select block w-32 rounded-2xl border-gray-200 dark:border-gray-700 dark:bg-[#0A101A] dark:text-gray-300 focus:ring-primary focus:border-primary">
                    <option value="all">الكل</option>
                    <option value="passed">ناجح</option>
                    <option value="failed">راسب</option>
                    <option value="in_progress">قيد الحل</option>
                </select>
            </div>
        </div>

        <div class="bg-white dark:bg-[#080C14] rounded-3xl shadow-sm border border-gray-100 dark:border-gray-800 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800 text-right">
                    <thead class="bg-gray-50 dark:bg-[#0A101A]">
                        <tr>
                            <th scope="col" class="px-6 py-4 text-sm font-semibold text-gray-900 dark:text-white">الطالب</th>
                            <th scope="col" class="px-6 py-4 text-sm font-semibold text-gray-900 dark:text-white">تاريخ المحاولة</th>
                            <th scope="col" class="px-6 py-4 text-sm font-semibold text-gray-900 dark:text-white">الدرجة</th>
                            <th scope="col" class="px-6 py-4 text-sm font-semibold text-gray-900 dark:text-white">النسبة</th>
                            <th scope="col" class="px-6 py-4 text-sm font-semibold text-gray-900 dark:text-white">الحالة</th>
                            <th scope="col" class="px-6 py-4 text-sm font-semibold text-gray-900 dark:text-white">إجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                        @forelse($attempts as $attempt)
                            <tr class="hover:bg-gray-50 dark:hover:bg-[#0A101A]/50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-primary/10 text-primary flex items-center justify-center font-bold">
                                            {{ mb_substr($attempt->student->user->name ?? 'ط', 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="font-medium text-gray-900 dark:text-white">{{ $attempt->student->user->name ?? 'طالب محذوف' }}</div>
                                            <div class="text-xs text-gray-500">{{ $attempt->student->user->email ?? '' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900 dark:text-white">{{ $attempt->started_at->format('Y/m/d') }}</div>
                                    <div class="text-xs text-gray-500">{{ $attempt->started_at->format('h:i A') }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm font-bold text-gray-900 dark:text-white">{{ $attempt->score ?? '-' }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $attempt->percentage ? $attempt->percentage . '%' : '-' }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($attempt->status === 'passed')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400">ناجح</span>
                                    @elseif($attempt->status === 'failed')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400">راسب</span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400">قيد الحل</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <button wire:click="viewAttempt({{ $attempt->id }})" class="text-primary hover:text-primary/80 text-sm font-medium transition-colors">
                                        عرض التفاصيل
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div class="w-16 h-16 bg-gray-100 dark:bg-gray-800 rounded-full flex items-center justify-center mb-4">
                                            <i class="fa-solid fa-users-slash text-2xl text-gray-400"></i>
                                        </div>
                                        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-1">لا توجد محاولات</h3>
                                        <p class="text-gray-500 dark:text-gray-400">لم يقم أي طالب بتقديم هذا الاختبار بعد.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($attempts->hasPages())
                <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-800">
                    {{ $attempts->links() }}
                </div>
            @endif
        </div>
    @else
        <!-- Detailed Attempt View -->
        <div>
            <button wire:click="closeAttempt" class="mb-6 text-gray-500 hover:text-primary transition-colors flex items-center gap-2">
                <i class="fa-solid fa-arrow-right"></i> العودة للقائمة
            </button>

            <div class="bg-white dark:bg-[#080C14] rounded-3xl p-6 border border-gray-100 dark:border-gray-800 mb-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-full bg-primary/10 text-primary flex items-center justify-center text-xl font-bold">
                        {{ mb_substr($selectedAttempt->student->user->name ?? 'ط', 0, 1) }}
                    </div>
                    <div>
                        <h4 class="text-xl font-bold text-gray-900 dark:text-white">{{ $selectedAttempt->student->user->name ?? 'طالب محذوف' }}</h4>
                        <div class="text-sm text-gray-500">{{ $selectedAttempt->student->user->email ?? '' }}</div>
                    </div>
                </div>
                
                <div class="flex flex-wrap items-center gap-6 bg-gray-50 dark:bg-[#0A101A] p-4 rounded-2xl">
                    <div class="text-center">
                        <div class="text-xs text-gray-500 mb-1">الدرجة</div>
                        <div class="font-bold text-gray-900 dark:text-white text-lg">{{ $selectedAttempt->score ?? '-' }}</div>
                    </div>
                    <div class="w-px h-8 bg-gray-200 dark:bg-gray-700"></div>
                    <div class="text-center">
                        <div class="text-xs text-gray-500 mb-1">النسبة</div>
                        <div class="font-bold {{ $selectedAttempt->status === 'passed' ? 'text-green-500' : 'text-red-500' }} text-lg">{{ $selectedAttempt->percentage ?? '-' }}%</div>
                    </div>
                    <div class="w-px h-8 bg-gray-200 dark:bg-gray-700"></div>
                    <div class="text-center">
                        <div class="text-xs text-gray-500 mb-1">المدة</div>
                        <div class="font-bold text-gray-900 dark:text-white text-lg">{{ $selectedAttempt->duration ? round($selectedAttempt->duration / 60) . ' دقيقة' : '-' }}</div>
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                <h4 class="font-bold text-gray-900 dark:text-white mb-4 text-lg">إجابات الطالب</h4>
                
                @forelse($selectedAttempt->answers as $index => $answer)
                    <div class="bg-white dark:bg-[#080C14] rounded-2xl p-5 border {{ $answer->is_correct ? 'border-green-200 dark:border-green-900/50' : 'border-red-200 dark:border-red-900/50' }} relative">
                        
                        <div class="absolute top-5 left-5">
                            @if($answer->is_correct)
                                <div class="w-8 h-8 rounded-full bg-green-100 text-green-500 flex items-center justify-center">
                                    <i class="fa-solid fa-check"></i>
                                </div>
                            @else
                                <div class="w-8 h-8 rounded-full bg-red-100 text-red-500 flex items-center justify-center">
                                    <i class="fa-solid fa-xmark"></i>
                                </div>
                            @endif
                        </div>

                        <div class="pr-0 pl-12">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="text-xs font-bold text-gray-500">سؤال {{ $index + 1 }}</span>
                                <span class="text-xs text-gray-400">•</span>
                                <span class="text-xs font-medium {{ $answer->is_correct ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">{{ $answer->marks_awarded }} نقطة من {{ $answer->question->points ?? '-' }}</span>
                            </div>
                            <h5 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">{{ $answer->question->question ?? 'سؤال محذوف' }}</h5>
                            
                            @if($answer->question)
                                <div class="space-y-2">
                                    @foreach($answer->question->options as $option)
                                        @php
                                            $isSelected = $answer->question_option_id === $option->id;
                                            $isCorrectOption = $option->is_correct;
                                            
                                            $borderClass = 'border-gray-100 dark:border-gray-800';
                                            $bgClass = 'bg-gray-50 dark:bg-gray-800/30';
                                            $textClass = 'text-gray-600 dark:text-gray-400';
                                            $icon = '<i class="fa-regular fa-circle text-gray-300 dark:text-gray-600"></i>';

                                            if ($isSelected && $isCorrectOption) {
                                                $borderClass = 'border-green-500';
                                                $bgClass = 'bg-green-50 dark:bg-green-900/20';
                                                $textClass = 'text-green-700 dark:text-green-400 font-medium';
                                                $icon = '<i class="fa-solid fa-check-circle text-green-500"></i>';
                                            } elseif ($isSelected && !$isCorrectOption) {
                                                $borderClass = 'border-red-500';
                                                $bgClass = 'bg-red-50 dark:bg-red-900/20';
                                                $textClass = 'text-red-700 dark:text-red-400 font-medium';
                                                $icon = '<i class="fa-solid fa-xmark-circle text-red-500"></i>';
                                            } elseif (!$isSelected && $isCorrectOption) {
                                                $borderClass = 'border-green-300 border-dashed';
                                                $bgClass = 'bg-green-50/50 dark:bg-green-900/10';
                                                $textClass = 'text-green-600 dark:text-green-500';
                                                $icon = '<i class="fa-regular fa-circle-check text-green-500"></i>';
                                            }
                                        @endphp
                                        
                                        <div class="flex items-center justify-between p-3 rounded-xl border {{ $borderClass }} {{ $bgClass }}">
                                            <div class="flex items-center gap-3">
                                                {!! $icon !!}
                                                <span class="{{ $textClass }}">{{ $option->option }}</span>
                                            </div>
                                            @if($isSelected)
                                                <span class="text-xs font-medium {{ $isCorrectOption ? 'text-green-600' : 'text-red-600' }}">إجابة الطالب</span>
                                            @elseif($isCorrectOption)
                                                <span class="text-xs font-medium text-green-600">الإجابة الصحيحة</span>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-sm text-gray-500">لقد تم حذف بيانات هذا السؤال نهائياً.</div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-gray-500">لا توجد إجابات مسجلة لهذه المحاولة.</div>
                @endforelse
            </div>
        </div>
    @endif
</div>
