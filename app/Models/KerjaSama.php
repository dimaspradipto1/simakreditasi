<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KerjaSama extends Model
{
    protected $fillable = [
        'program_studi_id',
        'lembaga_mitra',
        'nama_kerjasama',
        'bidang',
        'tingkat',
        'manfaat',
        'tgl_mulai',
        'tgl_berakhir',
        'bukti_mou',
        'url_mou',
        'file_mou',
    ];

    protected $casts = [
        'tgl_mulai' => 'date',
        'tgl_berakhir' => 'date',
    ];

    public function programStudi()
    {
        return $this->belongsTo(ProgramStudi::class);
    }
}
