<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->foreignId('assigned_to_user_id')
                ->nullable() // Boleh kosong jika tidak didelegasikan
                ->constrained('users') // Foreign key ke tabel users
                ->onDelete('set null') // Jika user penerima dihapus, delegasinya batal (jadi null)
                ->after('user_id'); // Posisikan setelah user pembuat
        });
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropForeign(['assigned_to_user_id']);
            $table->dropColumn('assigned_to_user_id');
        });
    }
};
