<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('mahasiswa', function (Blueprint $table) {
            $table->id();
            $table->string('nim', 20)->unique();
            $table->string('nama', 100);
            $table->string('tempat_lahir', 50);
            $table->date('tanggal_lahir');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('email', 100)->unique();
            $table->string('no_hp', 20);
            $table->text('alamat');
            $table->foreignId('prodi_id')->constrained('prodi')->onDelete('restrict');
            $table->integer('angkatan');
            $table->enum('status', ['aktif', 'cuti', 'lulus', 'dropout', 'non-aktif'])->default('aktif');
            $table->string('foto')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index('nim');
            $table->index('email');
            $table->index('prodi_id');
            $table->index('angkatan');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mahasiswa');
    }
};