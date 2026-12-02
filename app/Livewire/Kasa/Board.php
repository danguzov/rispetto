<?php

namespace App\Livewire\Kasa;

use App\Enums\KasaTicketStatus;
use App\Models\KasaTicket;
use App\Support\KasaMenu;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.kasa')]
#[Title('Porudžbine')]
class Board extends Component
{
    /**
     * @param  list<array{id?: string, qty?: int}>  $lines
     */
    public function sendOrder(array $lines): void
    {
        $user = auth()->user();

        if ($user === null || $user->isKitchen()) {
            return;
        }

        $catalog = [];

        foreach (KasaMenu::catalog() as $category) {
            foreach ($category['items'] as $item) {
                $catalog[$item['id']] = $item;
            }
        }

        $clean = [];

        foreach ($lines as $line) {
            $id = (string) ($line['id'] ?? '');
            $qty = (int) ($line['qty'] ?? 0);

            if (! isset($catalog[$id]) || $qty < 1 || $qty > 99) {
                continue;
            }

            $item = $catalog[$id];
            $clean[] = [
                'id' => $id,
                'name' => $item['name'],
                'qty' => $qty,
                'price' => $item['price'],
            ];
        }

        if ($clean === []) {
            return;
        }

        KasaTicket::query()->create([
            'user_id' => $user->id,
            'status' => KasaTicketStatus::Started,
            'lines' => $clean,
            'started_at' => now(),
        ]);
    }

    public function render()
    {
        return view('livewire.kasa.board', [
            'menu' => KasaMenu::catalog(),
        ]);
    }
}
