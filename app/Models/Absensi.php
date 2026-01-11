<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    protected $table = 'absensi';

    protected $fillable = [
        'id_jadwal',
        'tanggal',
        'jam_absen',
        'status_kehadiran',
        'pokok_pembahasan',
        'ip_address',
        'created_at',
        'updated_at'
    ];

    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class, 'id_jadwal');
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa');
    }

    /**
     * Status kehadiran detail:
     * - tepat_waktu (≤ 15 menit dari jam mulai)
     * - lumayan (setelah 15 menit, sebelum pertengahan)
     * - telat (akhir jam / setelah selesai)
     * - null (tidak absen)
     */
    public function getStatusKehadiranDetailAttribute()
    {
        if (!$this->jam_absen || !$this->jadwal) {
            return null; // null = tidak absen
        }

        $jamMulai   = \Carbon\Carbon::parse($this->jadwal->jam_mulai);
        $jamSelesai = \Carbon\Carbon::parse($this->jadwal->jam_selesai);
        $jamAbsen   = \Carbon\Carbon::parse($this->jam_absen);

        // hitung pertengahan jam pelajaran
        $jamPertengahan = $jamMulai->copy()->addMinutes(
            $jamMulai->diffInMinutes($jamSelesai) / 2
        );

        if ($jamAbsen->lte($jamMulai->copy()->addMinutes(15))) {
            return 'tepat_waktu';
        } elseif ($jamAbsen->lte($jamPertengahan)) {
            return 'lumayan';
        } else {
            return 'telat';
        }
    }
}
