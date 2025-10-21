<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\KategoriRepository;
use App\Repositories\BukuRepository;
use App\Repositories\MemberRepository;
use App\Repositories\PeminjamanRepository;
use App\Repositories\DendaRepository;
use App\Models\Kategori;
use App\Models\Buku;
use App\Models\Member;
use App\Models\Peminjaman;
use App\Models\Denda;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register repositories
        $this->app->bind(KategoriRepository::class, function ($app) {
            return new KategoriRepository(new Kategori());
        });

        $this->app->bind(BukuRepository::class, function ($app) {
            return new BukuRepository(new Buku());
        });

        $this->app->bind(MemberRepository::class, function ($app) {
            return new MemberRepository(new Member());
        });

        $this->app->bind(PeminjamanRepository::class, function ($app) {
            return new PeminjamanRepository(new Peminjaman());
        });

        $this->app->bind(DendaRepository::class, function ($app) {
            return new DendaRepository(new Denda());
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
