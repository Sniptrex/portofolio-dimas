<?php

/*
|--------------------------------------------------------------------------
| Seluruh isi website ada di file ini
|--------------------------------------------------------------------------
| Ubah teks di sini, tidak perlu menyentuh tampilan.
| Gambar: taruh di public/images dengan nama yang tertulis di bawah.
| "bidang": it-support, web, qa (dipakai tombol sorot di halaman).
*/

return [
    'nama' => 'Dimas Nur Septiyanto',
    'headline' => 'Membangun aplikasi web, lalu mengujinya sampai layak pakai.',
    'intro' => 'Lulusan Teknik Informatika 2026 yang pernah bekerja sebagai Quality Control. Siap berkontribusi sebagai Web Developer, IT Quality Assurance, atau IT Support.',
    'lokasi' => 'Kota Tangerang, Banten',
    'email' => 'dimasnurseptiyanto@gmail.com',
    'linkedin' => 'https://www.linkedin.com/in/dimas-nur-septiyanto-096870431',
    // Isi mis. '6281280781978' jika nomor WhatsApp ingin ditampilkan ke publik.
    'whatsapp' => env('PORTFOLIO_WHATSAPP'),
    'foto' => 'images/foto.jpg',
    'cv' => 'files/CV-Dimas-Nur-Septiyanto.pdf',

    'label' => [
        'Pendidikan' => 'S1 Teknik Informatika',
        'Kampus' => 'Universitas Muhammadiyah Tangerang',
        'IPK' => '3,75 / 4',
        'Domisili' => 'Kota Tangerang',
    ],

    'proyek' => [
        [
            'judul' => 'E-Counseling SMPN 31 Kota Tangerang',
            'peran' => 'Laravel Developer (magang), sekaligus tugas akhir',
            'waktu' => 'Maret – Juli 2026',
            'ringkas' => 'Layanan bimbingan konseling berbasis web yang privat untuk siswa dan guru BK, lengkap dengan chat real-time.',
            'poin' => [
                'Backend dan frontend dengan Laravel (MVC) dan MySQL',
                'Hak akses berbasis peran (RBAC) untuk siswa dan konselor',
                'Chat real-time antara siswa dan guru BK',
                'Validasi fungsi dengan Black-Box Testing',
            ],
            'stack' => ['Laravel', 'PHP', 'MySQL', 'RBAC'],
            'gambar' => 'images/proyek-ecounseling.png',
            'demo' => null,
            'repo' => null,
            'bidang' => ['web', 'qa'],
        ],
        [
            'judul' => 'Sekawan Outdoor Tangerang',
            'peran' => 'Full-stack Developer',
            'waktu' => 'Maret – Juni 2026',
            'ringkas' => 'Pencatatan sewa alat outdoor yang tadinya manual dipindahkan ke aplikasi web, agar stok lebih akurat dan transaksi lebih cepat.',
            'poin' => [
                'Model UML dan rancangan basis data',
                'Prototipe UI/UX di Figma',
                'Frontend React.js dan backend Express.js',
                'Diuji dan siap dipasang (deployment-ready)',
            ],
            'stack' => ['React.js', 'Express.js', 'Figma', 'UML'],
            'gambar' => 'images/proyek-sekawan.png',
            'demo' => null,
            'repo' => null,
            'bidang' => ['web'],
        ],
    ],

    'pengalaman' => [
        [
            'posisi' => 'Laravel Developer, magang',
            'tempat' => 'SMPN 31 Kota Tangerang',
            'waktu' => 'Mar – Jul 2026',
            'isi' => 'Membangun sistem e-counseling dari analisis sampai pengujian.',
            'bidang' => ['web', 'qa'],
        ],
        [
            'posisi' => 'Anggota Humas, Kuliah Kerja Nyata',
            'tempat' => 'Tangerang',
            'waktu' => 'Jul – Agu 2025',
            'isi' => 'Menjadi penghubung tim dengan perangkat desa dan warga, membantu UMKM mengurus NIB dan QRIS, serta membuat publikasi program.',
            'bidang' => ['it-support'],
        ],
        [
            'posisi' => 'System Analyst and Design, magang',
            'tempat' => 'SMPN 31 Kota Tangerang',
            'waktu' => 'Mar – Jul 2025',
            'isi' => 'Menganalisis proses As-Is dan To-Be untuk pendaftaran ekstrakurikuler dan rekap nilai, lalu menyusun SRS, UML, ERD, dan desain UI/UX.',
            'bidang' => ['web', 'qa', 'it-support'],
        ],
        [
            'posisi' => 'Staff Quality Control',
            'tempat' => 'PT Satya Pranata Jaya',
            'waktu' => 'Jul 2021 – Mar 2022',
            'isi' => 'Menguji bahan baku sampai produk jadi sesuai standar BPOM, Halal, dan CPKB, membuat laporan harian, serta mencatat ketidaksesuaian dan usulan perbaikannya.',
            'bidang' => ['qa'],
        ],
    ],

    'keahlian' => [
        'Pengembangan web' => ['PHP (Laravel)', 'JavaScript', 'React.js', 'Node.js', 'Express.js', 'MySQL', 'RESTful API', 'cPanel'],
        'Analisis dan desain' => ['SRS', 'UML', 'ERD', 'Figma', 'Balsamiq'],
        'Mutu dan pendukung' => ['Software Quality Assurance', 'Microsoft Word', 'Excel', 'PowerPoint'],
        'Bahasa' => ['Indonesia (penutur asli)', 'Inggris (menengah)'],
    ],
];
