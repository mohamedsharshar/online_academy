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

    public function toggle()
    {
        $this->isDark = !$this->isDark;
        session(['theme' => $this->isDark ? 'dark' : 'light']);
        
        // Apply the class directly to the HTML document without requiring extra inline scripts
        if ($this->isDark) {
            $this->js("document.documentElement.classList.add('dark'); if(typeof lucide !== 'undefined') { setTimeout(() => lucide.createIcons(), 10); }");
        } else {
            $this->js("document.documentElement.classList.remove('dark'); if(typeof lucide !== 'undefined') { setTimeout(() => lucide.createIcons(), 10); }");
        }
    }

    public function render()
    {
        return view('livewire.theme-toggle');
    }
}
