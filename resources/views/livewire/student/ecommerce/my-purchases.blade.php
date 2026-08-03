<div class="max-w-7xl mx-auto space-y-6 pb-10" x-data="{ viewDetails: null }">
    
    <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-6 gap-4">
        <div>
            <h3 class="text-2xl font-black dark:text-white mb-2 flex items-center gap-2">
                <i class="fa-solid fa-cart-shopping text-primary"></i>
                سجل المشتريات
            </h3>
            <p class="text-sm text-slate-500 dark:text-slate-400 font-medium">هنا يمكنك متابعة جميع عمليات الدفع والدورات التي قمت بشرائها.</p>
        </div>
    </div>

    @if($orders->count() > 0)
        <div class="bg-white dark:bg-darkCard rounded-2xl shadow-sm border border-gray-100 dark:border-slate-800 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-right">
                    <thead class="bg-gray-50 dark:bg-slate-800 border-b border-gray-100 dark:border-slate-700">
                        <tr>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">رقم الطلب</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">التاريخ</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">المحتوى</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">الإجمالي</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">الحالة</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider text-center">التفاصيل</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-slate-800">
                        @foreach($orders as $order)
                        <tr class="hover:bg-gray-50 dark:hover:bg-slate-800/50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-slate-800 dark:text-slate-200">
                                #ORD-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 dark:text-slate-400 font-medium">
                                {{ $order->created_at->format('Y-m-d') }}
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-700 dark:text-slate-300 font-medium">
                                @if($order->items->count() == 1)
                                    {{ $order->items->first()->course->title ?? 'شحن محفظة / أخرى' }}
                                @else
                                    {{ $order->items->count() }} عناصر
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-emerald-600 dark:text-emerald-400">
                                {{ number_format($order->total, 2) }} ج.م
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($order->status == 'completed')
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-emerald-100 text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-400">
                                        مكتمل
                                    </span>
                                @elseif($order->status == 'pending')
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-amber-100 text-amber-800 dark:bg-amber-500/20 dark:text-amber-400">
                                        قيد الانتظار
                                    </span>
                                @else
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-rose-100 text-rose-800 dark:bg-rose-500/20 dark:text-rose-400">
                                        {{ $order->status == 'failed' ? 'فشل' : 'ملغي' }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-center">
                                <button @click="viewDetails = {{ $order->id }}" class="text-primary hover:text-primaryDark transition-colors w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center mx-auto">
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            @if($orders->hasPages())
                <div class="px-6 py-4 border-t border-gray-100 dark:border-slate-800">
                    {{ $orders->links(data: ['scrollTo' => false]) }}
                </div>
            @endif
        </div>
    @else
        <div class="flex flex-col items-center justify-center py-20 px-4 text-center bg-white dark:bg-darkCard rounded-2xl border border-gray-100 dark:border-slate-800">
            <div class="w-24 h-24 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center mb-4 shadow-sm">
                <i class="fa-solid fa-basket-shopping text-4xl text-slate-400 dark:text-slate-500"></i>
            </div>
            <h3 class="text-xl font-bold dark:text-white mb-2">لا توجد مشتريات سابقة</h3>
            <p class="text-slate-500 max-w-md">لم تقم بأي عمليات شراء أو شحن حتى الآن. استكشف دوراتنا وابدأ رحلة التعلم.</p>
            <a href="{{ route('courses') }}" class="mt-6 bg-primary hover:bg-primaryDark text-white px-6 py-2 rounded-xl font-bold transition-colors">
                استكشاف الكورسات
            </a>
        </div>
    @endif

    <!-- مودال تفاصيل الطلب -->
    @foreach($orders as $order)
    <div x-show="viewDetails === {{ $order->id }}" 
         class="fixed inset-0 z-50 flex items-center justify-center px-4" 
         x-cloak
         style="display: none;">
        
        <div x-show="viewDetails === {{ $order->id }}"
             x-transition.opacity
             class="fixed inset-0 bg-black/50 backdrop-blur-sm"
             @click="viewDetails = null"></div>
             
        <div x-show="viewDetails === {{ $order->id }}"
             x-transition.scale
             class="bg-white dark:bg-darkCard rounded-3xl shadow-2xl w-full max-w-2xl relative z-10 overflow-hidden border border-gray-100 dark:border-slate-800">
             
            <!-- Header -->
            <div class="flex justify-between items-center p-6 border-b border-gray-100 dark:border-slate-800 bg-gray-50/50 dark:bg-slate-800/50">
                <h3 class="text-xl font-black dark:text-white flex items-center gap-2">
                    <i class="fa-solid fa-receipt text-primary"></i>
                    تفاصيل الطلب #ORD-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}
                </h3>
                <button @click="viewDetails = null" class="w-8 h-8 flex items-center justify-center rounded-full bg-gray-200 dark:bg-slate-700 text-gray-500 dark:text-slate-300 hover:bg-red-100 hover:text-red-500 transition-colors">
                    <i class="fa-solid fa-times"></i>
                </button>
            </div>
            
            <!-- Body -->
            <div class="p-6">
                <div class="space-y-4 mb-8">
                    @foreach($order->items as $item)
                    <div class="flex items-center gap-4 p-4 rounded-2xl bg-gray-50 dark:bg-slate-800 border border-gray-100 dark:border-slate-700">
                        <div class="w-16 h-16 rounded-xl bg-slate-200 dark:bg-slate-700 flex-shrink-0 flex items-center justify-center overflow-hidden border border-slate-200 dark:border-slate-600">
                            @if($item->course && $item->course->cover_image)
                                <img src="{{ asset('storage/' . $item->course->cover_image) }}" alt="Cover" class="w-full h-full object-cover">
                            @else
                                <i class="fa-solid fa-play-circle text-2xl text-slate-400"></i>
                            @endif
                        </div>
                        <div class="flex-1">
                            <h4 class="font-bold text-slate-800 dark:text-white text-lg">{{ $item->course->title ?? 'عنصر غير معروف' }}</h4>
                            <p class="text-sm text-slate-500 font-medium">السعر: {{ number_format($item->price, 2) }} ج.م</p>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <div class="bg-primary/5 dark:bg-primary/10 rounded-2xl p-5 border border-primary/10">
                    <div class="flex justify-between items-center mb-2 text-sm font-medium">
                        <span class="text-slate-600 dark:text-slate-400">المجموع الفرعي</span>
                        <span class="text-slate-800 dark:text-slate-200">{{ number_format($order->subtotal, 2) }} ج.م</span>
                    </div>
                    @if($order->discount > 0)
                    <div class="flex justify-between items-center mb-2 text-sm font-medium text-emerald-600">
                        <span>الخصم</span>
                        <span>- {{ number_format($order->discount, 2) }} ج.م</span>
                    </div>
                    @endif
                    <div class="flex justify-between items-center mt-4 pt-4 border-t border-primary/10 font-black text-xl">
                        <span class="text-slate-800 dark:text-white">الإجمالي</span>
                        <span class="text-primary">{{ number_format($order->total, 2) }} ج.م</span>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
    @endforeach
</div>
