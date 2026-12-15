<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_LABEL = [
        'admin' => 'Admin Puskesmas',
        'kader' => 'Kader Posyandu',
        'ibu' => 'Ibu / Wali',
    ]

    public const STATUS_LABEL = [
        'aktif' => 'Aktif',
        'menunggu' => 'Menunggu Aktivitas',
        'nonaktif' => 'Tidak Aktif',
    ];

    public const HAK_AKSES = [
        'data_peserta' => 'Data Ibu/Wali Peserta',
        'kehadiran' => 'Input Data Kehadiran',
        'nilai' => 'Input Pretest dan Posttest',
        'tumbuh kembang' => 'Input Data Tumbuh Kembang',
        'laporan' => 'Laporan Sesi Kelas Balita',
    ];

    

}
