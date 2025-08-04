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
                // Tambahkan kolom kategori_id
                // unsignedBigInteger karena akan menjadi foreign key ke id() di tabel lain
                $table->unsignedBigInteger('kategori_id')->nullable()->after('user_id'); // Atau setelah kolom lain yang Anda inginkan

                // Tambahkan foreign key constraint
                // Ini akan memastikan integritas data dengan tabel 'kategoris'
                $table->foreign('kategori_id')->references('id')->on('kategoris')->onDelete('set null');
            });
        }

        /**
         * Reverse the migrations.
         */
        public function down(): void
        {
            Schema::table('berkas', function (Blueprint $table) {
                // Hapus foreign key constraint terlebih dahulu
                $table->dropForeign(['kategori_id']);
                // Kemudian hapus kolom
                $table->dropColumn('kategori_id');
            });
        }
    };