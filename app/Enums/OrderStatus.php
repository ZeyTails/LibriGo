<?php

namespace App\Enums;

enum OrderStatus: string
{
    case Pending = 'en_attente'; // commande enregistrée, en attente de traitement
    case AwaitingPayment = 'attente_paiement'; // paiement non confirmé (ex: physique/offline)
    case Paid = 'paye'; // paiement validé
    case Failed = 'echec'; // tentative de paiement échouée
    case Cancelled = 'annule'; // annulée par l'utilisateur ou l'admin
    case Completed = 'termine'; // commande terminée/livrée

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'En attente',
            self::AwaitingPayment => 'Attente paiement',
            self::Paid => 'Paye',
            self::Failed => 'Echec',
            self::Cancelled => 'Annule',
            self::Completed => 'Termine',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Pending => 'warning',
            self::AwaitingPayment => 'warning',
            self::Paid => 'success',
            self::Failed => 'danger',
            self::Cancelled => 'gray',
            self::Completed => 'primary',
        };
    }

    public function legacyValue(): string
    {
        return match ($this) {
            self::Pending => 'pending',
            self::AwaitingPayment => 'awaiting_payment',
            self::Paid => 'paid',
            self::Failed => 'failed',
            self::Cancelled => 'cancelled',
            self::Completed => 'completed',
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
            'pending' => self::Pending,
            'awaiting_payment' => self::AwaitingPayment,
            'paid' => self::Paid,
            'failed' => self::Failed,
            'cancelled' => self::Cancelled,
            'completed' => self::Completed,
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
