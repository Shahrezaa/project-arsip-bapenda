<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('berkas', function (Blueprint $table) {
            // Tambahkan kolom baru
            $table->foreignId('user_id')->after('id')->constrained('users')->onDelete('cascade');
            $table->string('kategori_slug')->after('user_id'); // Posisikan setelah user_id
            $table->string('original_filename')->after('kategori_slug');
            $table->string('stored_path')->after('original_filename');
            $table->string('mime_type')->after('stored_path');
            $table->unsignedBigInteger('file_size')->after('mime_type');
            $table->text('keterangan')->nullable()->after('file_size');

            // Hapus kolom lama jika memang sudah tidak digunakan dan Anda ingin menghapusnya
            // HATI-HATI: Menghapus kolom berarti data di kolom tersebut hilang permanen
            $table->dropColumn(['judul', 'kategori', 'tglupload', 'file_path']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('berkas', function (Blueprint $table) {
            // Revert penambahan kolom baru
            $table->dropForeign(['user_id']); // Hapus foreign key dulu
            $table->dropColumn([
                'user_id',
                'kategori_slug',
                'original_filename',
                'stored_path',
                'mime_type',
                'file_size',
                'keterangan'
            ]);

            // Tambahkan kembali kolom lama jika Anda ingin bisa rollback dengan aman
            // Pastikan tipe data dan batasan sama dengan migrasi awal Anda
            $table->string('judul');
            $table->string('kategori');
            $table->date('tglupload');
            $table->string('file_path');
        });
    }
};