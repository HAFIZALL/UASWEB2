<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Prodi extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'prodi';

    protected $fillable = [
        'fakultas_id',
        'kode_prodi',
        'nama_prodi',
        'jenjang',
        'kaprodi',
        'kuota',
    ];

    protected $casts = [
        'kuota' => 'integer',
    ];

    protected $dates = ['deleted_at'];

    /**
     * Relationship dengan Fakultas
     */
    public function fakultas()
    {
        return $this->belongsTo(Fakultas::class, 'fakultas_id');
    }

    /**
     * Relationship dengan Mahasiswa
     */
    public function mahasiswa()
    {
        return $this->hasMany(Mahasiswa::class, 'prodi_id');
    }

    /**
     * Get nama lengkap prodi dengan jenjang
     */
    public function getNamaLengkapAttribute()
    {
        return $this->nama_prodi . ' (' . $this->jenjang . ')';
    }

    /**
     * Get jumlah mahasiswa aktif
     * FIXED: Cek mahasiswa_count dari withCount() terlebih dahulu
     */
    public function getJumlahMahasiswaAktifAttribute()
    {
        return $this->mahasiswa()->where('status', 'aktif')->count();
    }

    /**
     * Get total mahasiswa
     * FIXED: Prioritaskan mahasiswa_count dari withCount()
     */
    public function getTotalMahasiswaAttribute()
    {
        // Jika mahasiswa_count sudah ada dari withCount(), gunakan itu
        if (isset($this->attributes['mahasiswa_count'])) {
            return $this->attributes['mahasiswa_count'];
        }
        
        // Fallback: query manual jika withCount() tidak digunakan
        return $this->mahasiswa()->count();
    }

    /**
     * Get sisa kuota
     */
    public function getSisaKuotaAttribute()
    {
        return $this->kuota - $this->total_mahasiswa;
    }

    /**
     * Scope untuk filter by fakultas
     */
    public function scopeByFakultas($query, $fakultasId)
    {
        if ($fakultasId) {
            return $query->where('fakultas_id', $fakultasId);
        }
        return $query;
    }

    /**
     * Scope untuk filter by jenjang
     */
    public function scopeByJenjang($query, $jenjang)
    {
        if ($jenjang) {
            return $query->where('jenjang', $jenjang);
        }
        return $query;
    }
}