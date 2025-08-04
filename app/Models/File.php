<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class File extends Model
{
    use HasFactory;

    protected $table = 'files';

    protected $fillable = [
        'berkas_id',
        'nama',
        'path',
    ];

    public function berkas()
    {
        return $this->belongsTo(Berkas::class);
    }
}
