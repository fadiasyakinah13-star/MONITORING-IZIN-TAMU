<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        foreach ([\App\Models\User::class,\App\Models\Tamu::class,\App\Models\Keperluan::class,\App\Models\ZonaAkses::class,\App\Models\Siswa::class,\App\Models\Penjemput::class,\App\Models\DaftarHitam::class] as $model) {
            $model::observe(\App\Observers\AuditObserver::class);
        }
    }
}
