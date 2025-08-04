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
    Schema::table('users', function (Blueprint $table) {
        $table->string('nip')->nullable()->unique()->after('email');
        $table->string('no_hp')->nullable()->after('nip');
        $table->string('jabatan')->nullable()->after('no_hp');
        $table->string('bidang')->nullable()->after('jabatan');
        $table->text('alamat')->nullable()->after('bidang');
        $table->string('foto')->nullable()->after('alamat');
        $table->boolean('lengkap')->default(false)->after('foto'); // true jika profil sudah lengkap
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn([
            'nip',
            'no_hp',
            'jabatan',
            'bidang',
            'alamat',
            'foto',
            'lengkap',
        ]);
    });
}

};
