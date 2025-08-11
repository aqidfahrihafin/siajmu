<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property integer $id
 * @property string $nama
 * @property string $kode
 * @property string $jenis_kelamin
 * @property string $id_kelas;
 * @property string $created_at
 * @property string $updated_at
 * @property Kela[] $kela
 */
class Siswa extends Model
{
    /**
     * @var array
     */
    protected $table = 'siswa';

    protected $fillable = ['nama', 'kode', 'jenis_kelamin', 'id_kelas' ,'created_at', 'updated_at'];
    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    
    public function kelas()
    {
        return $this->belongsTo('App\Models\Kelas', 'id_kelas');
    }
}

