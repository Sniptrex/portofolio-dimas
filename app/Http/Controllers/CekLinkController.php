<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;

/**
 * Memeriksa apakah website demo sebuah proyek masih hidup. Dipanggil dari portfolio.js,
 * yang menghapus tautannya dari halaman bila jawabannya "hidup: false".
 */
class CekLinkController extends Controller
{
    public function __invoke(int $proyek): JsonResponse
    {
        $item = config("portfolio.proyek.$proyek");
        abort_if(empty($item['demo']) || empty($item['cek']), 404);

        // Dicoba dua kali agar gangguan sesaat tidak dianggap mati.
        $hidup = $this->hidup($item['demo'], $item['cek']) || $this->hidup($item['demo'], $item['cek']);

        // Disimpan di CDN Vercel: 6 jam bila hidup, 10 menit bila mati supaya cepat pulih.
        return response()->json(['hidup' => $hidup])
            ->header('Cache-Control', 'public, max-age=0, s-maxage='.($hidup ? 21600 : 600));
    }

    /** Hidup = halamannya memuat teks penanda; halaman parkir atau "suspended" tidak memuatnya. */
    private function hidup(string $url, string $penanda): bool
    {
        try {
            $jawaban = $this->buka($url);

            if ($kunci = $this->kunciTantangan($jawaban->body())) {
                $jawaban = $this->buka($url, ['__test' => $kunci]);
            }
        } catch (ConnectionException) {
            return false;
        }

        return $jawaban->successful() && str_contains($jawaban->body(), $penanda);
    }

    private function buka(string $url, array $cookie = []): Response
    {
        // Hosting gratis menolak permintaan tanpa User-Agent browser.
        return Http::withUserAgent('Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0 Safari/537.36')
            ->withCookies($cookie, parse_url($url, PHP_URL_HOST))
            ->connectTimeout(4)
            ->timeout(7)
            ->get($url);
    }

    /** Hosting InfinityFree meminta browser menghitung cookie AES sebelum halaman asli dibuka. */
    private function kunciTantangan(string $isi): ?string
    {
        if (! str_contains($isi, 'slowAES') || preg_match_all('/toNumbers\("([0-9a-f]{32})"\)/', $isi, $cocok) !== 3) {
            return null;
        }

        [$kunci, $iv, $sandi] = array_map('hex2bin', $cocok[1]);
        $hasil = openssl_decrypt($sandi, 'aes-128-cbc', $kunci, OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING, $iv);

        return $hasil === false ? null : bin2hex($hasil);
    }
}
