<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /** Kolom role sudah dibuat oleh migration add_username_and_role_to_users_table. */
    public function up(): void
    {
        // Sengaja dikosongkan agar kolom role tidak dibuat dua kali.
    }

    public function down(): void
    {
        // Tidak menghapus role karena dimiliki migration sebelumnya.
    }
};
