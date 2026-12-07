<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tamu', function (Blueprint $table) {
            $table->bigIncrements('id_tamu');
            $table->char('nik', 16)->unique();
            $table->string('nama', 100);
            $table->string('no_hp', 15);
            $table->string('instansi', 100);
            $table->string('foto', 255)->nullable();
            $table->timestamps();
        });

        Schema::create('keperluan', function (Blueprint $table) {
            $table->bigIncrements('id_keperluan');
            $table->string('nama_keperluan', 100);
            $table->timestamps();
        });

        Schema::create('zona_akses', function (Blueprint $table) {
            $table->bigIncrements('id_zona');
            $table->string('nama_zona', 50);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        Schema::create('kunjungan', function (Blueprint $table) {
            $table->bigIncrements('id_kunjungan');
            $table->unsignedBigInteger('id_tamu');
            $table->unsignedBigInteger('id_petugas')->nullable();
            $table->unsignedBigInteger('id_keperluan');
            $table->string('tujuan_temui', 100);
            $table->string('no_kunjungan', 20)->unique();
            $table->enum('jenis', ['walk_in', 'pra_registrasi']);
            $table->enum('status', ['menunggu_izin', 'disetujui', 'ditolak', 'aktif', 'selesai', 'kedaluwarsa'])->default('menunggu_izin');
            $table->date('tanggal_kunjungan');
            $table->dateTime('waktu_daftar');
            $table->dateTime('waktu_masuk')->nullable();
            $table->dateTime('waktu_keluar')->nullable();
            $table->timestamps();
            $table->index(['tanggal_kunjungan', 'status']);
            $table->foreign('id_tamu')->references('id_tamu')->on('tamu');
            $table->foreign('id_petugas')->references('id_user')->on('users')->nullOnDelete();
            $table->foreign('id_keperluan')->references('id_keperluan')->on('keperluan');
        });

        Schema::create('izin_akses', function (Blueprint $table) {
            $table->bigIncrements('id_izin');
            $table->unsignedBigInteger('id_kunjungan')->unique();
            $table->unsignedBigInteger('id_zona')->nullable();
            $table->unsignedBigInteger('disetujui_oleh');
            $table->enum('keputusan', ['disetujui', 'ditolak']);
            $table->text('alasan')->nullable();
            $table->dateTime('berlaku_sampai')->nullable();
            $table->timestamps();
            $table->foreign('id_kunjungan')->references('id_kunjungan')->on('kunjungan')->cascadeOnDelete();
            $table->foreign('id_zona')->references('id_zona')->on('zona_akses')->nullOnDelete();
            $table->foreign('disetujui_oleh')->references('id_user')->on('users');
        });

        Schema::create('siswa', function (Blueprint $table) {
            $table->bigIncrements('id_siswa');
            $table->string('nis', 20)->unique();
            $table->string('nama', 100);
            $table->string('kelas', 10);
            $table->string('nama_ortu', 100);
            $table->string('no_hp_ortu', 15);
            $table->timestamps();
        });

        Schema::create('penjemput', function (Blueprint $table) {
            $table->bigIncrements('id_penjemput');
            $table->unsignedBigInteger('id_siswa');
            $table->string('nama', 100);
            $table->char('nik', 16);
            $table->string('hubungan', 30);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
            $table->foreign('id_siswa')->references('id_siswa')->on('siswa')->cascadeOnDelete();
        });

        Schema::create('penjemputan', function (Blueprint $table) {
            $table->bigIncrements('id_penjemputan');
            $table->unsignedBigInteger('id_siswa');
            $table->unsignedBigInteger('id_penjemput');
            $table->unsignedBigInteger('id_petugas');
            $table->dateTime('waktu');
            $table->string('alasan', 255);
            $table->timestamps();
            $table->foreign('id_siswa')->references('id_siswa')->on('siswa');
            $table->foreign('id_penjemput')->references('id_penjemput')->on('penjemput');
            $table->foreign('id_petugas')->references('id_user')->on('users');
        });

        Schema::create('daftar_hitam', function (Blueprint $table) {
            $table->bigIncrements('id_blacklist');
            $table->char('nik', 16)->unique();
            $table->string('nama', 100);
            $table->text('alasan');
            $table->date('tanggal');
            $table->timestamps();
        });

        Schema::create('log_audit', function (Blueprint $table) {
            $table->bigIncrements('id_log');
            $table->unsignedBigInteger('id_user');
            $table->string('aksi', 100);
            $table->dateTime('waktu');
            $table->timestamps();
            $table->foreign('id_user')->references('id_user')->on('users')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        foreach (['log_audit', 'daftar_hitam', 'penjemputan', 'penjemput', 'siswa', 'izin_akses', 'kunjungan', 'zona_akses', 'keperluan', 'tamu'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
