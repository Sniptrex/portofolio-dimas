<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $p['nama'] }} | Web Developer dan QA</title>
    <meta name="description" content="{{ $p['intro'] }}">
    <link rel="preload" href="/{{ 'fonts/archivo.woff2' }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="/{{ 'css/portfolio.css' }}">
    <script src="/{{ 'js/portfolio.js' }}" defer></script>
</head>
<body>
    <a class="skip" href="#proyek">Lompat ke proyek</a>

    <header class="top">
        <div class="top-in wrap">
        <div class="id"><a class="brand" href="/" aria-label="{{ $p['nama'] }}">{{ Str::before($p['nama'], ' ') }}<span> {{ Str::after($p['nama'], ' ') }}</span></a><span class="role">{{ $p['peran'] }}</span></div>
        <button type="button" class="menu" aria-label="Menu" aria-expanded="false" aria-controls="menu" hidden><i></i><i></i><i></i></button>
        <nav id="menu" aria-label="Utama">
            <a href="#proyek">Proyek</a>
            <a href="#pengalaman">Pengalaman</a>
            <a href="#kontak">Kontak</a>
        </nav>
        </div>
    </header>

    <main>
        <section class="cover">
            <div class="hero wrap">
                <p class="who">
                    @if (file_exists(public_path($p['foto'])))
                        <img src="/{{ $p['foto'] }}?v={{ @filemtime(public_path($p['foto'])) }}" alt="Foto {{ $p['nama'] }}">
                    @endif
                    Halo, saya {{ $p['nama'] }}
                </p>
                <h1>{{ $p['headline'] }}</h1>
                {{-- Kata bertanda hubung (E-Counseling, real-time) tidak dipenggal antarbaris --}}
                <p class="lead">{!! preg_replace('/\w+-\w+/u', '<span>$0</span>', e($p['intro'])) !!}</p>
                <div class="edu">
                    <p><b>{{ $p['pendidikan']['gelar'] }}</b> {{ $p['pendidikan']['kampus'] }}</p>
                    <p class="ipk"><span>IPK</span> {{ $p['pendidikan']['ipk'] }}</p>
                </div>
                <p class="actions">
                    <a class="btn" href="#proyek">Lihat proyek</a>
                    <a class="btn btn-line" href="/{{ $p['cv'] }}" download>Unduh CV</a>
                </p>
                <figure class="peek">
                    <a href="#proyek">
                        <picture>
                            <source media="(max-width: 45rem) and (orientation: portrait)" srcset="/{{ $p['sorotan']['hp'] }}?v={{ @filemtime(public_path($p['sorotan']['hp'])) }}" {!! @getimagesize(public_path($p['sorotan']['hp']))[3] !!}>
                            <img src="/{{ $p['sorotan']['gambar'] }}?v={{ @filemtime(public_path($p['sorotan']['gambar'])) }}" alt="{{ $p['sorotan']['keterangan'] }}" {!! @getimagesize(public_path($p['sorotan']['gambar']))[3] !!}>
                        </picture>
                    </a>
                    <figcaption>{{ $p['sorotan']['keterangan'] }}</figcaption>
                </figure>
            </div>
        </section>

        <section id="proyek" class="wrap section">
            <h2>Proyek</h2>
            @foreach ($p['proyek'] as $item)
                <article class="project">
                    <div class="project-text">
                        <h3>{{ $item['judul'] }}</h3>
                        <p class="meta">{{ $item['peran'] }}@if ($item['waktu'])<br>{{ $item['waktu'] }}@endif</p>
                        <p>{{ $item['ringkas'] }}</p>
                        <ul class="checks">
                            @foreach ($item['poin'] as $poin)
                                <li>{{ $poin }}</li>
                            @endforeach
                        </ul>
                        <ul class="chips" aria-label="Teknologi">
                            @foreach ($item['stack'] as $alat)
                                <li>{{ $alat }}</li>
                            @endforeach
                        </ul>
                        @if ($item['demo'] || $item['repo'])
                            <p class="actions">
                                @if ($item['demo']) <a href="{{ $item['demo'] }}" target="_blank" rel="noopener" @if (! empty($item['cek'])) data-cek="{{ route('cek-link', $loop->index, false) }}" @endif>Lihat website</a> @endif
                                @if ($item['repo']) <a href="{{ $item['repo'] }}">Lihat kode</a> @endif
                            </p>
                        @endif
                    </div>
                    @if (! empty($item['galeri']))
                        <div class="gallery" data-gallery>
                            <div class="slides" tabindex="0" role="group" aria-label="Tampilan {{ $item['judul'] }}">
                                @foreach ($item['galeri'] as $berkas => $keterangan)
                                    <figure>
                                        <a href="/{{ $berkas }}" target="_blank" rel="noopener" title="Buka ukuran penuh"><img src="/{{ $berkas }}?v={{ @filemtime(public_path($berkas)) }}" alt="{{ $keterangan }} {{ $item['judul'] }}" {!! @getimagesize(public_path($berkas))[3] !!} loading="lazy"></a>
                                        <figcaption>{{ $keterangan }}</figcaption>
                                    </figure>
                                @endforeach
                            </div>
                            <div class="slider" hidden>
                                <button type="button" data-step="-1" aria-label="Foto sebelumnya"></button>
                                <div class="dots">
                                    @foreach ($item['galeri'] as $keterangan)
                                        <button type="button" aria-label="Foto {{ $loop->iteration }}: {{ $keterangan }}"></button>
                                    @endforeach
                                </div>
                                <button type="button" data-step="1" aria-label="Foto berikutnya"></button>
                            </div>
                        </div>
                    @elseif (file_exists(public_path($item['gambar'])))
                        <img class="shot" src="/{{ $item['gambar'] }}" alt="Tampilan {{ $item['judul'] }}" loading="lazy">
                    @elseif (! empty($item['ilustrasi']))
                        <figure>
                            @include('ilustrasi.'.$item['ilustrasi'])
                            <figcaption>Ilustrasi, bukan tangkapan layar aplikasi</figcaption>
                        </figure>
                    @endif
                </article>
            @endforeach
        </section>

        <section id="pengalaman" class="wrap section">
            <h2>Pengalaman</h2>
            <ol class="log">
                @foreach ($p['pengalaman'] as $item)
                    <li>
                        <p class="when">{{ $item['waktu'] }}</p>
                        <div>
                            <h3>{{ $item['posisi'] }}</h3>
                            <p class="meta">{{ $item['tempat'] }}</p>
                            <p>{{ $item['isi'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </section>

        <section id="keahlian" class="section">
            <div class="wrap">
            <h2>Keahlian</h2>
            <dl class="skills">
                @foreach ($p['keahlian'] as $grup => $daftar)
                    <div><dt>{{ $grup }}</dt><dd><ul>
                        @foreach ($daftar as $keahlian)
                            <li>{{ $keahlian }}</li>
                        @endforeach
                    </ul></dd></div>
                @endforeach
            </dl>
            </div>
        </section>

        <section id="sertifikat" class="wrap section">
            <h2>Sertifikat</h2>
            <ul class="log log-small">
                @foreach ($p['sertifikat'] as $item)
                    <li>
                        <p class="when">{{ $item['waktu'] }}</p>
                        <div>
                            <h3>{{ $item['judul'] }}</h3>
                            <p class="meta">{{ $item['acara'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>
    </main>

    <footer id="kontak" class="contact wrap">
        <div class="card">
            <h2>Ada posisi yang cocok? Kabari saya.</h2>
            <div class="contact-actions">
                <a class="btn" href="mailto:{{ $p['email'] }}">Kirim email</a>
                <button type="button" class="btn btn-line" data-copy="{{ $p['email'] }}">Salin email</button>
                <a class="btn btn-line" href="{{ $p['linkedin'] }}" rel="noopener" target="_blank">LinkedIn</a>
                @if ($p['whatsapp'])
                    <a class="btn btn-line" href="https://wa.me/{{ $p['whatsapp'] }}" rel="noopener" target="_blank">WhatsApp</a>
                @endif
            </div>
        </div>
        <p class="meta">{{ $p['nama'] }}, {{ $p['lokasi'] }}</p>
    </footer>
</body>
</html>
