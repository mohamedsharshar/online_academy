<?php

namespace App\Livewire\Checkout;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Enrollment;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Illuminate\Support\Str;

class CheckoutPage extends Component
{
    public $cart;
    public $cartItems = [];
    public $paymentMethod = 'wallet';

    public function mount()
    {
        $this->cart = Cart::where('user_id', Auth::id())->first();

        if (!$this->cart) {
            return redirect()->route('courses');
        }

        $this->cartItems = CartItem::with('course')->where('cart_id', $this->cart->id)->get();
        
        if ($this->cartItems->isEmpty()) {
            return redirect()->route('courses');
        }

        // Sync total_amount from actual items to prevent stale data issues
        $calculatedTotal = $this->cartItems->sum('price');
        if ((float) $this->cart->total_amount !== (float) $calculatedTotal) {
            $this->cart->update(['total_amount' => $calculatedTotal]);
        }
    }

    public function pay()
    {
        $user = Auth::user();
        $total = $this->cart->total_amount;

        if ($this->paymentMethod === 'wallet') {
            $wallet = $user->wallet;

            if (!$wallet || $wallet->balance < $total) {
                session()->flash('error', 'رصيد المحفظة غير كافٍ. يرجى شحن الرصيد أولاً.');
                return;
            }

            DB::transaction(function () use ($user, $wallet, $total) {
                // Deduct Balance
                $balanceBefore = $wallet->balance;
                $wallet->balance -= $total;
                $wallet->save();

                // Create Order
                $order = Order::create([
                    'order_number' => 'ORD-' . strtoupper(Str::random(10)),
                    'user_id' => $user->id,
                    'status' => 'completed',
                    'payment_status' => 'paid',
                    'payment_method' => 'wallet',
                    'subtotal' => $total,
                    'total' => $total,
                    'discount' => 0,
                    'tax' => 0,
                    'completed_at' => now(),
                ]);

                // Create Wallet Transaction
                WalletTransaction::create([
                    'wallet_id' => $wallet->id,
                    'transaction_number' => 'WT-' . strtoupper(Str::random(10)),
                    'type' => 'withdrawal',
                    'source' => 'course_purchase',
                    'amount' => $total,
                    'balance_before' => $balanceBefore,
                    'balance_after' => $wallet->balance,
                    'reference_type' => Order::class,
                    'reference_id' => $order->id,
                ]);

                // Process Cart Items
                foreach ($this->cartItems as $item) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'course_id' => $item->course_id,
                        'price' => $item->price,
                        'total' => $item->price,
                    ]);

                    // Ensure student record exists
                    $student = $user->student;
                    if (!$student) {
                        $student = $user->student()->create([]);
                    }

                    // Enroll student
                    Enrollment::firstOrCreate([
                        'student_id' => $student->id,
                        'course_id' => $item->course_id,
                    ], [
                        'order_id' => $order->id,
                        'status' => 'active',
                        'started_at' => now(),
                        'progress' => 0,
                    ]);
                }

                // Clear Cart
                CartItem::where('cart_id', $this->cart->id)->delete();
                $this->cart->update(['total_amount' => 0]);
            });

            session()->flash('success', 'تم شراء الكورسات بنجاح وإضافتها إلى كورساتي.');
            return redirect()->route('student.my-courses');

        } elseif ($this->paymentMethod === 'fawry') {
            
            DB::transaction(function () use ($user, $total) {
                // Create Pending Order
                $order = Order::create([
                    'order_number' => 'ORD-' . strtoupper(Str::random(10)),
                    'user_id' => $user->id,
                    'status' => 'pending',
                    'payment_status' => 'pending',
                    'payment_method' => 'fawry',
                    'subtotal' => $total,
                    'total' => $total,
                    'discount' => 0,
                    'tax' => 0,
                ]);

                // Process Cart Items
                foreach ($this->cartItems as $item) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'course_id' => $item->course_id,
                        'price' => $item->price,
                        'total' => $item->price,
                    ]);
                }

                // Clear Cart
                CartItem::where('cart_id', $this->cart->id)->delete();
                $this->cart->update(['total_amount' => 0]);
            });

            // Generate Dummy Fawry Reference
            $dummyFawryCode = rand(100000000, 999999999);
            session()->flash('success', 'تم إنشاء الطلب بنجاح. كود الدفع فوري الخاص بك هو: ' . $dummyFawryCode . ' (قريباً سيتم التحويل التلقائي لدفع فوري).');
            return redirect()->route('student.purchases');
        }
    }

    public function render()
    {
        return view('livewire.checkout.checkout-page')->layout('layouts.marketing');
    }
}
