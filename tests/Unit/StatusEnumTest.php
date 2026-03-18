<?php

namespace Tests\Unit;

use App\Enums\LoanStatus;
use App\Enums\OrderStatus;
use PHPUnit\Framework\TestCase;

class StatusEnumTest extends TestCase
{
    public function test_loan_status_database_values_cover_current_and_legacy_variants(): void
    {
        $values = LoanStatus::databaseValues([LoanStatus::Reserved, LoanStatus::Active]);

        $this->assertSame(['reserve', 'reserved', 'actif', 'active'], $values);
        $this->assertSame('Reserve', LoanStatus::Reserved->label());
        $this->assertSame('danger', LoanStatus::Overdue->color());
    }

    public function test_order_status_database_values_cover_current_and_legacy_variants(): void
    {
        $values = OrderStatus::databaseValues([OrderStatus::Pending, OrderStatus::Paid]);

        $this->assertSame(['en_attente', 'pending', 'paye', 'paid'], $values);
        $this->assertSame('En attente', OrderStatus::Pending->label());
        $this->assertSame('success', OrderStatus::Paid->color());
    }
}
