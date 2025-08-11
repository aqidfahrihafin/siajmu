<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property integer $id
 * @property integer $id_jadwal
 * @property integer $id_siswa
 * @property string $tanggal
 * @property string $status_kehadiran
 * @property string $status_kehadiran_siswa
 * @property string $created_at
 * @property string $updated_at
 * @property Jadwal $jadwal
 * @property kelas $kelas
 * @property Siswa $siswa
 */
class AbsensiSiswa extends Model
{
    /**
     * The table associated with the model.
     * 
     * @var string
     */
    protected $table = 'absensi_siswa';

    /**
     * @var array
     */
    protected $fillable = ['id_jadwal', 'id_siswa', 'id_kelas', 'tanggal', 'status_kehadiran_siswa', 'ip_address', 'created_at', 'updated_at'];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function jadwal()
    {
        return $this->belongsTo('App\Models\Jadwal', 'id_jadwal');
    }
    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function siswa()
    {
        return $this->belongsTo('App\Models\Siswa', 'id_siswa');
    }
    public function kelas()
{
    return $this->belongsTo('App\Models\Kelas', 'id_kelas');
}

}
