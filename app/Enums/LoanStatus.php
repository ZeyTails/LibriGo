<?php

namespace App\Enums;

enum LoanStatus: string
{
    case Reserved = 'reserve';
    case Active = 'actif';
    case Returned = 'retourne';
    case Overdue = 'retard';
    case Lost = 'perdu';
    case Cancelled = 'annule';
}
