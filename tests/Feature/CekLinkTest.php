<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CekLinkTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['portfolio.proyek' => [
            ['demo' => 'https://contoh.test', 'cek' => 'Aplikasi Saya'],
            ['demo' => 'https://lain.test'],
        ]]);
        Http::preventStrayRequests();
    }

    public function test_website_hidup_setelah_melewati_tantangan_hosting(): void
    {
        $cookie = str_repeat('ab', 16);
        $kunci = str_repeat('11', 16);
        $iv = str_repeat('22', 16);
        $sandi = bin2hex(openssl_encrypt(hex2bin($cookie), 'aes-128-cbc', hex2bin($kunci), OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING, hex2bin($iv)));
        $tantangan = "a=toNumbers(\"$kunci\"),b=toNumbers(\"$iv\"),c=toNumbers(\"$sandi\");slowAES.decrypt(c,2,a,b)";

        Http::fakeSequence()->push($tantangan)->push('<title>Aplikasi Saya</title>');

        $this->getJson('/cek-link/0')->assertOk()->assertExactJson(['hidup' => true])->assertCookieMissing(config('session.cookie'));
        Http::assertSentCount(2);
    }

    public function test_gangguan_sesaat_tidak_dianggap_mati(): void
    {
        Http::fakeSequence()->pushStatus(503)->push('Aplikasi Saya');

        $this->getJson('/cek-link/0')->assertExactJson(['hidup' => true]);
    }

    public function test_halaman_parkir_atau_error_dianggap_mati(): void
    {
        Http::fake(['*' => Http::response('Domain ini dijual')]);
        $this->getJson('/cek-link/0')->assertExactJson(['hidup' => false]);
    }

    public function test_server_tidak_terjangkau_dianggap_mati(): void
    {
        Http::fake(['*' => Http::failedConnection()]);
        $this->getJson('/cek-link/0')->assertExactJson(['hidup' => false]);
    }

    public function test_proyek_tanpa_pengecekan_tidak_dilayani(): void
    {
        $this->getJson('/cek-link/1')->assertNotFound();
        $this->getJson('/cek-link/99')->assertNotFound();
    }
}
