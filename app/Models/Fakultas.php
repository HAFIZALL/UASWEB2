<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Fakultas extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'fakultas';

    protected $fillable = [
        'kode_fakultas',
        'nama_fakultas',
        'deskripsi',
        'dekan',
    ];

    protected $dates = ['deleted_at'];

    /**
     * Relationship dengan Prodi
     */
    public function prodi()
    {
        return $this->hasMany(Prodi::class, 'fakultas_id');
    }

    /**
     * Relationship dengan Mahasiswa (through Prodi)
     */
    public function mahasiswa()
    {
        return $this->hasManyThrough(Mahasiswa::class, Prodi::class, 'fakultas_id', 'prodi_id');
    }

    /**
     * Get jumlah prodi
     * FIXED: Prioritaskan prodi_count dari withCount()
     */
    public function getJumlahProdiAttribute()
    {
        // Jika prodi_count sudah ada dari withCount(), gunakan itu
        if (isset($this->attributes['prodi_count'])) {
            return $this->attributes['prodi_count'];
        }
        
        // Fallback: query manual
        return $this->prodi()->count();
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
        
        // Fallback: query manual
        return $this->mahasiswa()->count();
    }

    /**
     * Get mahasiswa aktif
     */
    public function getMahasiswaAktifAttribute()
    {
        return $this->mahasiswa()->where('status', 'aktif')->count();
    }
}