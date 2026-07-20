<?php

namespace App\Livewire;

use Livewire\Component;

class ThemeToggle extends Component
{
    public $isDark = false;
    public $type = 'admin'; 

    public function mount($type = 'admin')
    {
        $this->type = $type;
        $this->isDark = session('theme', 'light') === 'dark';
    }

    public function updatedIsDark($value)
    {
        session(['theme' => $value ? 'dark' : 'light']);
    }

    public function render()
    {
        return view('livewire.theme-toggle');
    }
}
