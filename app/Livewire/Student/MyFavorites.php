<?php

namespace App\Livewire\Student;

use App\Models\Favorite;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class MyFavorites extends Component
{
    use WithPagination;

    public function removeFavorite($favoriteId)
    {
        $favorite = Favorite::where('id', $favoriteId)->where('student_id', Auth::user()->student->id)->first();
        if ($favorite) {
            $favorite->delete();
        }
    }

    public function render()
    {
        $favorites = Favorite::where('student_id', Auth::user()->student->id)
            ->with('favorable')
            ->latest()
            ->paginate(12);

        return view('livewire.student.my-favorites', [
            'favorites' => $favorites
        ])->layout('layouts.student');
    }
}
