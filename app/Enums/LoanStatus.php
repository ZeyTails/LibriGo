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

    public function label(): string
    {
        return match ($this) {
            self::Reserved => 'Reserve',
            self::Active => 'Actif',
            self::Returned => 'Retourne',
            self::Overdue => 'Retard',
            self::Lost => 'Perdu',
            self::Cancelled => 'Annule',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Reserved => 'warning',
            self::Active => 'primary',
            self::Returned => 'success',
            self::Overdue => 'danger',
            self::Lost => 'gray',
            self::Cancelled => 'gray',
        };
    }

    public function legacyValue(): string
    {
        return match ($this) {
            self::Reserved => 'reserved',
            self::Active => 'active',
            self::Returned => 'returned',
            self::Overdue => 'overdue',
            self::Lost => 'lost',
            self::Cancelled => 'cancelled',
        };
    }

    public static function normalize(self | string | null $value): ?self
    {
        if ($value instanceof self) {
            return $value;
        }

        if ($value === null) {
            return null;
        }

        return match (trim((string) $value)) {
            'reserved' => self::Reserved,
            'active' => self::Active,
            'returned' => self::Returned,
            'overdue' => self::Overdue,
            'lost' => self::Lost,
            'cancelled' => self::Cancelled,
            default => self::tryFrom(trim((string) $value)),
        };
    }

    public static function options(): array
    {
        $options = [];

        foreach (self::cases() as $status) {
            $options[$status->value] = $status->label();
        }

        return $options;
    }

    public static function databaseValues(self | string | array | null $statuses): array
    {
        $statuses = is_array($statuses) ? $statuses : [$statuses];
        $values = [];

        foreach ($statuses as $status) {
            $normalized = self::normalize($status);

            if ($normalized) {
                $values[] = $normalized->value;
                $values[] = $normalized->legacyValue();

                continue;
            }

            if ($status === null) {
                continue;
            }

            $raw = trim((string) $status);

            if ($raw !== '') {
                $values[] = $raw;
            }
        }

        return array_values(array_unique($values));
    }
}
