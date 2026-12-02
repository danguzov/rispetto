<?php

namespace App\Livewire\Kasa;

use App\Enums\KasaTicketStatus;
use App\Models\KasaTicket;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.kasa')]
#[Title('Kuhinja')]
class Kitchen extends Component
{
    public function finish(int $ticketId): void
    {
        if (! auth()->user()?->isKitchen()) {
            return;
        }

        KasaTicket::query()
            ->whereKey($ticketId)
            ->whereIn('status', [KasaTicketStatus::Sent, KasaTicketStatus::Started])
            ->update([
                'status' => KasaTicketStatus::Done,
            ]);
    }

    public function render()
    {
        /** @var Collection<int, KasaTicket> $tickets */
        $tickets = KasaTicket::query()
            ->whereIn('status', [KasaTicketStatus::Sent, KasaTicketStatus::Started])
            ->orderBy('created_at')
            ->get();

        return view('livewire.kasa.kitchen', [
            'tickets' => $tickets,
        ]);
    }
}
