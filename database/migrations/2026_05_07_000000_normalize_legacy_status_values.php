<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('loans')) {
            DB::table('loans')->where('status', 'reserved')->update(['status' => 'reserve']);
            DB::table('loans')->where('status', 'active')->update(['status' => 'actif']);
            DB::table('loans')->where('status', 'returned')->update(['status' => 'retourne']);
            DB::table('loans')->where('status', 'overdue')->update(['status' => 'retard']);
            DB::table('loans')->where('status', 'lost')->update(['status' => 'perdu']);
            DB::table('loans')->where('status', 'cancelled')->update(['status' => 'annule']);
        }

        if (Schema::hasTable('orders')) {
            DB::table('orders')->where('status', 'pending')->update(['status' => 'en_attente']);
            DB::table('orders')->where('status', 'awaiting_payment')->update(['status' => 'attente_paiement']);
            DB::table('orders')->where('status', 'paid')->update(['status' => 'paye']);
            DB::table('orders')->where('status', 'failed')->update(['status' => 'echec']);
            DB::table('orders')->where('status', 'cancelled')->update(['status' => 'annule']);
            DB::table('orders')->where('status', 'completed')->update(['status' => 'termine']);
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('loans')) {
            DB::table('loans')->where('status', 'reserve')->update(['status' => 'reserved']);
            DB::table('loans')->where('status', 'actif')->update(['status' => 'active']);
            DB::table('loans')->where('status', 'retourne')->update(['status' => 'returned']);
            DB::table('loans')->where('status', 'retard')->update(['status' => 'overdue']);
            DB::table('loans')->where('status', 'perdu')->update(['status' => 'lost']);
            DB::table('loans')->where('status', 'annule')->update(['status' => 'cancelled']);
        }

        if (Schema::hasTable('orders')) {
            DB::table('orders')->where('status', 'en_attente')->update(['status' => 'pending']);
            DB::table('orders')->where('status', 'attente_paiement')->update(['status' => 'awaiting_payment']);
            DB::table('orders')->where('status', 'paye')->update(['status' => 'paid']);
            DB::table('orders')->where('status', 'echec')->update(['status' => 'failed']);
            DB::table('orders')->where('status', 'annule')->update(['status' => 'cancelled']);
            DB::table('orders')->where('status', 'termine')->update(['status' => 'completed']);
        }
    }
};
