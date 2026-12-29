<?php

namespace Tests\Feature;

use Tests\TestCase;

class PortfolioTest extends TestCase
{
    public function test_halaman_utama_menampilkan_profil_dan_proyek(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee(config('portfolio.nama'))
            ->assertSee(config('portfolio.proyek.0.judul'))
            ->assertSee(config('portfolio.email'));
    }

    public function test_file_cv_tersedia(): void
    {
        $this->assertFileExists(public_path(config('portfolio.cv')));
    }
}
