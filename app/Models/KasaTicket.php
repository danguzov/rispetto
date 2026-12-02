<?php

namespace App\Models;

use App\Enums\KasaTicketStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int|null $user_id
 * @property KasaTicketStatus $status
 * @property list<array{id: string, name: string, qty: int, price: int}> $lines
 * @property Carbon|null $started_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['user_id', 'status', 'lines', 'started_at'])]
class KasaTicket extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => KasaTicketStatus::class,
            'lines' => 'array',
            'started_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function total(): int
    {
        return collect($this->lines)->sum(fn (array $line): int => $line['qty'] * $line['price']);
    }
}
