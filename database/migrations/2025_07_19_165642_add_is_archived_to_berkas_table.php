<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsArchivedToBerkasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('berkas', function (Blueprint $table) {
            // Menambahkan kolom is_archived dengan default false
            // Mengubah 'file_path' menjadi 'updated_at' karena 'file_path' tidak ditemukan
            $table->boolean('is_archived')->default(false)->after('updated_at');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('berkas', function (Blueprint $table) {
            // Menghapus kolom is_archived jika rollback migrasi
            $table->dropColumn('is_archived');
        });
    }
}
