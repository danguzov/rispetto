<?php

namespace App\Enums;

enum KasaTicketStatus: string
{
    case Sent = 'sent';
    case Started = 'started';
    case Done = 'done';
}
