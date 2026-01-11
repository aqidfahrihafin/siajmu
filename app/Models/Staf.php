<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property integer $id
 * @property integer $id_jabatan
 * @property string $nama
 * @property integer $user_id
 * @property string $created_at
 * @property string $updated_at
 * @property Jadwal[] $jadwals
 * @property Jabatan $jabatan
 */
class Staf extends Model
{
    /**
     * The table associated with the model.
     * 
     * @var string
     */
    protected $table = 'staf';

    /**
     * @var array
     */
    protected $fillable = ['id_jabatan', 'nama', 'no_wa', 'user_id', 'created_at', 'updated_at'];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function jadwals()
    {
        return $this->hasMany('App\Models\Jadwal', 'id_guru');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function jabatan()
    {
        return $this->belongsTo('App\Models\Jabatan', 'id_jabatan');
    }
    public function user()
{
    return $this->belongsTo(\App\Models\User::class, 'user_id', 'id');
}

public function absensi()
{
    return $this->hasManyThrough(
        \App\Models\Absensi::class,   // model tujuan
        \App\Models\Jadwal::class,    // model perantara
        'id_guru',   // FK di tabel jadwal -> staf
        'id_jadwal', // FK di tabel absensi -> jadwal
        'id',        // PK staf
        'id'         // PK jadwal
    );
}

}
