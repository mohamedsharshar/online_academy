<?php

namespace App\Livewire\Student\Ecommerce;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class MyPurchases extends Component
{
    use WithPagination;

    public function render()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with(['items.course', 'payments'])
            ->latest()
            ->paginate(10);

        return view('livewire.student.ecommerce.my-purchases', [
            'orders' => $orders
        ])->layout('layouts.student');
    }
}
