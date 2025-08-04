<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tasks', function (Blueprint $table) {
            // 1. Tambahkan kolom 'deadline' terlebih dahulu
            // Letakkan setelah kolom 'description' agar rapi
            $table->timestamp('deadline')->nullable()->after('description');

            // 2. Tambahkan kolom 'priority' seperti yang Anda inginkan
            $table->enum('priority', ['penting_sekali', 'menengah', 'tidak_harus'])
                ->default('menengah')
                ->after('deadline'); // Posisikan setelah 'deadline'
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tasks', function (Blueprint $table) {
            // Hapus kolom dalam urutan terbalik saat rollback
            $table->dropColumn('priority');
            $table->dropColumn('deadline');
        });
    }
};
