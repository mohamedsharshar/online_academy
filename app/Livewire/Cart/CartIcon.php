<?php

namespace App\Livewire\Cart;

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;

class CartIcon extends Component
{
    public int $cartCount = 0;

    public function mount()
    {
        $this->updateCartCount();
    }

    #[On('cartUpdated')]
    public function updateCartCount()
    {
        if (Auth::check()) {
            $cart = Cart::where('user_id', Auth::id())->first();
            $this->cartCount = $cart ? $cart->items()->count() : 0;
        } else {
            $this->cartCount = 0;
        }
    }

    public function render()
    {
        return view('livewire.cart.cart-icon');
    }
}
