<?php

namespace App\Enums;

enum StatusKunjungan: string
{
    case MENUNGGU_IZIN = 'menunggu_izin';
    case DISETUJUI = 'disetujui';
    case DITOLAK = 'ditolak';
    case AKTIF = 'aktif';
    case SELESAI = 'selesai';
    case KEDALUWARSA = 'kedaluwarsa';
}
