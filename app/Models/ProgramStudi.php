<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgramStudi extends Model
{
    protected $fillable = [
        'fakultas_id',
        'prodi_feeder',
        'kode_prodi',
        'nama_prodi',
        'nama_singkat',
        'tingkat_pendidikan',
        'kelompok_prodi',
        'kebutuhan_lulusan',
        'bulan_terima_mhs',
        'tahun_terima_mhs',
        'status',
        'akreditasi_badan',
        'akreditasi_peringkat',
        'akreditasi_no_sk',
        'akreditasi_masa_berlaku',
        'akreditasi_tgl_sk',
        'pendirian_no_sk',
        'pendirian_tgl_sk',
        'pendirian_penandatangan',
        'pendirian_tgl',
        'pendirian_url_sk',
        'pendirian_file_sk',
        'logo',
        'alamat',
        'kodepos',
        'telepon',
        'fax',
        'email',
        'website',
    ];

    protected $casts = [
        'akreditasi_tgl_sk' => 'date',
        'pendirian_tgl_sk' => 'date',
        'pendirian_tgl' => 'date',
    ];

    public function fakultas()
    {
        return $this->belongsTo(Fakultas::class, 'fakultas_id');
    }

    public function visimisi()
    {
        return $this->hasOne(VisiMisi::class);
    }
    
}
