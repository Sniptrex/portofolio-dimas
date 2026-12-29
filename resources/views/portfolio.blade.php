<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $p['nama'] }} | Web Developer dan QA</title>
    <meta name="description" content="{{ $p['intro'] }}">
    <link rel="preload" href="{{ asset('fonts/archivo.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}">
    <script src="{{ asset('js/portfolio.js') }}" defer></script>
</head>
<body>
    <a class="skip" href="#proyek">Lompat ke proyek</a>

    <header class="top wrap">
        <a class="brand" href="{{ route('home') }}">{{ $p['nama'] }}</a>
        <nav aria-label="Utama">
            <a href="#proyek">Proyek</a>
            <a href="#pengalaman">Pengalaman</a>
            <a href="#keahlian">Keahlian</a>
            <a href="#kontak">Kontak</a>
        </nav>
    </header>

    <main>
        <section class="hero wrap">
            <div>
                <h1>{{ $p['headline'] }}</h1>
                <p class="lead">{{ $p['intro'] }}</p>
                <p class="actions">
                    <a class="btn" href="#proyek">Lihat proyek</a>
                    <a class="btn btn-line" href="{{ asset($p['cv']) }}" download>Unduh CV</a>
                </p>
            </div>

            {{-- Label status ala QC: ciri khas halaman ini --}}
            <aside class="tag" aria-label="Ringkasan profil">
                <p class="tag-status">LULUS</p>
                @if (file_exists(public_path($p['foto'])))
                    <img class="tag-photo" src="{{ asset($p['foto']) }}" alt="Foto {{ $p['nama'] }}">
                @elseif (app()->isLocal())
                    <p class="missing tag-photo">Foto belum ada<br><code>public/{{ $p['foto'] }}</code></p>
                @endif
                <dl>
                    <div><dt>Nama</dt><dd>{{ $p['nama'] }}</dd></div>
                    @foreach ($p['label'] as $kunci => $nilai)
                        <div><dt>{{ $kunci }}</dt><dd>{{ $nilai }}</dd></div>
                    @endforeach
                </dl>
            </aside>
        </section>

        <div class="lens">
            <div class="wrap lens-in" role="group" aria-label="Sorot sesuai posisi yang dicari">
                <span>Anda mencari:</span>
                <button type="button" data-lens="semua" aria-pressed="true">Semua</button>
                <button type="button" data-lens="web" aria-pressed="false">Web Developer</button>
                <button type="button" data-lens="qa" aria-pressed="false">QA</button>
                <button type="button" data-lens="it-support" aria-pressed="false">IT Support</button>
                <span class="sr" id="lens-status" aria-live="polite"></span>
            </div>
        </div>

        <section id="proyek" class="wrap section">
            <h2>Proyek</h2>
            @foreach ($p['proyek'] as $item)
                <article class="project" data-bidang="{{ implode(' ', $item['bidang']) }}">
                    <div class="project-text">
                        <h3>{{ $item['judul'] }}</h3>
                        <p class="meta">{{ $item['peran'] }}<br>{{ $item['waktu'] }}</p>
                        <p>{{ $item['ringkas'] }}</p>
                        <ul class="checks">
                            @foreach ($item['poin'] as $poin)
                                <li>{{ $poin }}</li>
                            @endforeach
                        </ul>
                        <p class="meta">Dibuat dengan {{ implode(', ', $item['stack']) }}.</p>
                        @if ($item['demo'] || $item['repo'])
                            <p class="actions">
                                @if ($item['demo']) <a href="{{ $item['demo'] }}">Buka demo</a> @endif
                                @if ($item['repo']) <a href="{{ $item['repo'] }}">Lihat kode</a> @endif
                            </p>
                        @endif
                    </div>
                    @if (file_exists(public_path($item['gambar'])))
                        <img class="shot" src="{{ asset($item['gambar']) }}" alt="Tampilan {{ $item['judul'] }}" loading="lazy">
                    @elseif (app()->isLocal())
                        <p class="missing shot">Screenshot belum ada<br><code>public/{{ $item['gambar'] }}</code></p>
                    @endif
                </article>
            @endforeach
        </section>

        <section id="pengalaman" class="wrap section">
            <h2>Pengalaman</h2>
            <ol class="log">
                @foreach ($p['pengalaman'] as $item)
                    <li data-bidang="{{ implode(' ', $item['bidang']) }}">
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

        <section id="keahlian" class="wrap section">
            <h2>Keahlian</h2>
            <dl class="skills">
                @foreach ($p['keahlian'] as $grup => $daftar)
                    <div><dt>{{ $grup }}</dt><dd>{{ implode(', ', $daftar) }}</dd></div>
                @endforeach
            </dl>
        </section>
    </main>

    <footer id="kontak" class="contact">
        <div class="wrap">
            <h2>Ada posisi yang cocok? Kabari saya.</h2>
            <p><a class="mail" href="mailto:{{ $p['email'] }}">{{ $p['email'] }}</a></p>
            <p class="actions">
                <button type="button" class="btn" data-copy="{{ $p['email'] }}">Salin email</button>
                <a class="btn btn-line" href="{{ $p['linkedin'] }}" rel="noopener" target="_blank">LinkedIn</a>
                @if ($p['whatsapp'])
                    <a class="btn btn-line" href="https://wa.me/{{ $p['whatsapp'] }}" rel="noopener" target="_blank">WhatsApp</a>
                @endif
            </p>
            <p class="meta">{{ $p['nama'] }}, {{ $p['lokasi'] }}</p>
        </div>
    </footer>
</body>
</html>
