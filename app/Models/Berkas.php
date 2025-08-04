<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;
use App\Models\Kategori;

/**
 * @property int $id
 * @property int $user_id
 * @property string $kategori_slug
 * @property int $kategori_id
 * @property string $original_filename
 * @property string $stored_path
 * @property string $mime_type
 * @property int $file_size
 * @property string|null $keterangan
 * @property string|null $judul
 * @property string|null $status
 * @property \App\Models\User $user
 * @property \App\Models\Kategori $kategori
 */
class Berkas extends Model
{
    protected $table = 'berkas';

    protected $fillable = [
        'user_id',
        'kategori_slug',
        'kategori_id',
        'original_filename',
        'stored_path',
        'mime_type',
        'file_size',
        'keterangan',
        'judul',
        'status',
    ];

    protected $casts = [
        // 'file_size' => 'integer',
    ];

    protected $dates = [
        //
    ];

    public $timestamps = true;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }
}
