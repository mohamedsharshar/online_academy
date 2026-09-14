<?php

namespace App\Livewire\Cart;

use App\Enums\Roles;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Component;

class AddToCart extends Component
{
    public int $courseId;

    public ?string $courseSlug = null;

    public bool $isEnrolled = false;

    public bool $isInCart = false;

    public bool $isFree = false;

    public function mount(Course $course)
    {
        $this->courseId = $course->id;
        $this->courseSlug = $course->slug;
        $this->isFree = $course->is_free;
        $this->checkStatus();
    }

    public function checkStatus()
    {
        if (Auth::check()) {
            $student = Auth::user()->student;

            if ($student) {
                $this->isEnrolled = Enrollment::where('student_id', $student->id)
                    ->where('course_id', $this->courseId)
                    ->whereIn('status', ['active', 'completed'])
                    ->exists();
            } else {
                $this->isEnrolled = false;
            }

            if (! $this->isEnrolled) {
                $cart = Cart::where('user_id', Auth::id())->first();
                if ($cart) {
                    $this->isInCart = CartItem::where('cart_id', $cart->id)
                        ->where('course_id', $this->courseId)
                        ->exists();
                }
            }
        }
    }

    public function joinNow()
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        if ($this->isEnrolled) {
            session()->flash('error', 'أنت مشترك بالفعل في هذا الكورس.');

            return;
        }

        if (! $this->isFree) {
            return; // Safety check
        }

        $user = Auth::user();
        $course = Course::findOrFail($this->courseId);

        // Create a free Order
        $order = Order::create([
            'order_number' => 'ORD-'.strtoupper(Str::random(10)),
            'user_id' => $user->id,
            'status' => 'completed',
            'payment_status' => 'paid',
            'payment_method' => 'free',
            'subtotal' => 0,
            'total' => 0,
            'discount' => 0,
            'tax' => 0,
            'completed_at' => now(),
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'course_id' => $course->id,
            'price' => 0,
            'total' => 0,
        ]);

        $student = $user->student;
        if (! $student) {
            $student = $user->student()->create([]);
        }

        // Give the user the Student role if they don't have it
        if (! $user->hasRole(Roles::STUDENT->value)) {
            $user->assignRole(Roles::STUDENT->value);
        }

        Enrollment::create([
            'student_id' => $student->id,
            'course_id' => $course->id,
            'order_id' => $order->id,
            'status' => 'active',
            'started_at' => now(),
            'progress' => 0,
        ]);

        session()->flash('success', 'تم الانضمام للكورس بنجاح!');

        return redirect()->route('student.course.learn', $course->slug ?? $course->id);
    }

    public function addToCart()
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        if ($this->isInCart) {
            return redirect()->route('checkout');
        }

        if ($this->isEnrolled) {
            session()->flash('error', 'أنت مشترك بالفعل في هذا الكورس.');

            return;
        }

        $course = Course::findOrFail($this->courseId);

        $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);

        CartItem::create([
            'cart_id' => $cart->id,
            'course_id' => $course->id,
            'price' => $course->final_price,
        ]);

        // Recalculate cart total from all items
        $cart->update([
            'total_amount' => CartItem::where('cart_id', $cart->id)->sum('price'),
        ]);

        $this->isInCart = true;

        $this->dispatch('cartUpdated');

        session()->flash('success', 'تم إضافة الكورس إلى السلة بنجاح.');

        return redirect()->route('checkout');
    }

    public function render()
    {
        return view('livewire.cart.add-to-cart');
    }
}
