<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('guestbook_entries') && ! Schema::hasTable('tb_tamu')) {
            Schema::rename('guestbook_entries', 'tb_tamu');
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('tb_tamu') && ! Schema::hasTable('guestbook_entries')) {
            Schema::rename('tb_tamu', 'guestbook_entries');
        }
    }
};
