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

    public function test_semua_gambar_galeri_tersedia_dan_tampil(): void
    {
        $halaman = $this->get('/')->assertOk();

        foreach (config('portfolio.proyek') as $proyek) {
            foreach ($proyek['galeri'] ?? [] as $berkas => $keterangan) {
                $this->assertFileExists(public_path($berkas));
                $halaman->assertSee($berkas)->assertSee($keterangan);
            }
        }
    }

    public function test_semua_sertifikat_tampil_sebagai_teks(): void
    {
        $halaman = $this->get('/')->assertOk();

        foreach (config('portfolio.sertifikat') as $sertifikat) {
            $halaman->assertSee($sertifikat['judul'])->assertSee($sertifikat['waktu']);
        }
    }

    public function test_file_cv_tersedia(): void
    {
        $this->assertFileExists(public_path(config('portfolio.cv')));
    }
}
