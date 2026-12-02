<?php

namespace App\Livewire\Kasa;

use App\Support\KasaMenu;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.kasa')]
#[Title('Porudžbine')]
class Board extends Component
{
    public function render()
    {
        return view('livewire.kasa.board', [
            'menu' => KasaMenu::catalog(),
        ]);
    }
}
