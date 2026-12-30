<?php

/*
|--------------------------------------------------------------------------
| Seluruh isi website ada di file ini
|--------------------------------------------------------------------------
| Ubah teks di sini, tidak perlu menyentuh tampilan.
| Gambar: taruh di public/images dengan nama yang tertulis di bawah.
*/

return [
    'nama' => 'Dimas Nur Septiyanto',
    'peran' => 'Web Developer & QA', // tampil kecil di samping nama di header
    'headline' => 'Membangun aplikasi web, lalu mengujinya sampai layak pakai.',
    'intro' => 'Lulusan Teknik Informatika 2026. Saya membangun E-Counseling sekolah dengan Laravel, lengkap dengan hak akses dan chat real-time, lalu mengujinya dengan Black-Box Testing. Pengalaman di Quality Control membiasakan saya teliti. Terbuka untuk posisi Web Developer, QA, atau IT Support.',
    'lokasi' => 'Kota Tangerang, Banten',
    'email' => 'dimasnurseptiyanto@gmail.com',
    'linkedin' => 'https://www.linkedin.com/in/dimas-nur-septiyanto-096870431',
    // Isi mis. '6281280781978' jika nomor WhatsApp ingin ditampilkan ke publik.
    'whatsapp' => env('PORTFOLIO_WHATSAPP'),
    'foto' => 'images/foto.jpg',
    'cv' => 'files/CV-Dimas-Nur-Septiyanto.pdf',

    'pendidikan' => [
        'gelar' => 'S1 Teknik Informatika',
        'kampus' => 'Universitas Muhammadiyah Tangerang',
        'ipk' => '3,75',
    ],

    // Gambar di layar pertama. "hp" adalah potongan yang tetap terbaca di layar kecil.
    'sorotan' => [
        'gambar' => 'images/ecounseling/9-booking-siswa-sedang.webp',
        'hp' => 'images/ecounseling/9-booking-siswa-hp.webp',
        'keterangan' => 'Booking konseling di E-Counseling SMPN 31',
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
            'ilustrasi' => 'ecounseling', // dipakai selama gambar belum ada
            // Beberapa gambar yang bisa digulir. Urutan di sini = urutan tampil.
            'galeri' => [
                'images/ecounseling/2-dashboard-siswa.webp' => 'Dashboard siswa',
                'images/ecounseling/7-chat-siswa.webp' => 'Konseling chat (siswa)',
                'images/ecounseling/3-dashboard-guru.webp' => 'Dashboard guru BK',
                'images/ecounseling/8-chat-guru.webp' => 'Respon obrolan (guru BK)',
                'images/ecounseling/4-jadwal.webp' => 'Jadwal pertemuan',
                'images/ecounseling/5-dashboard-admin.webp' => 'Dashboard admin',
                'images/ecounseling/6-data-user.webp' => 'Data user',
                'images/ecounseling/1-masuk.webp' => 'Halaman masuk',
            ],
            'demo' => 'https://e-counseling-lilac.vercel.app/',
            'repo' => null,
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
            'ilustrasi' => 'sekawan',
            'galeri' => [
                'images/sekawan/2-dashboard-admin.webp' => 'Dashboard admin',
                'images/sekawan/3-kelola-alat.webp' => 'Kelola data alat',
                'images/sekawan/7-transaksi-sewa.webp' => 'Transaksi sewa',
                'images/sekawan/8-pembayaran.webp' => 'Cek pembayaran',
                'images/sekawan/9-pengembalian.webp' => 'Pengembalian alat',
                'images/sekawan/10-laporan.webp' => 'Laporan penyewaan',
                'images/sekawan/4-dashboard-pelanggan.webp' => 'Dashboard pelanggan',
                'images/sekawan/5-ketersediaan-alat.webp' => 'Ketersediaan alat',
                'images/sekawan/6-riwayat-pesanan.webp' => 'Riwayat pesanan',
                'images/sekawan/1-masuk.webp' => 'Halaman masuk',
            ],
            'demo' => 'https://sekawan-outdoor.vercel.app/',
            'repo' => null,
        ],
        [
            'judul' => 'Ekstrakurikuler SMPN 31 Kota Tangerang',
            'peran' => 'Magang (kuliah praktek) di SMPN 31 Kota Tangerang',
            'waktu' => 'Maret – Juli 2025',
            'ringkas' => 'Menganalisis proses As-Is dan To-Be untuk pendaftaran ekstrakurikuler dan rekap nilai, lalu menuangkannya menjadi rancangan sistem.',
            'poin' => [
                'Analisis proses As-Is dan To-Be',
                'Penyusunan SRS',
                'Pemodelan UML dan ERD',
                'Desain UI/UX',
            ],
            'stack' => ['SRS', 'UML', 'ERD', 'UI/UX'],
            'gambar' => 'images/proyek-analisis.png',
            'ilustrasi' => 'analisis',
            'galeri' => [
                'images/analisis/1-use-case.webp' => 'Use case diagram',
                'images/analisis/2-class-diagram.webp' => 'Class diagram',
                'images/analisis/3-activity-pendaftaran.webp' => 'Activity diagram: pendaftaran',
                'images/analisis/4-activity-kehadiran.webp' => 'Activity diagram: kehadiran',
                'images/analisis/5-sequence-pendaftaran.webp' => 'Sequence diagram: pendaftaran',
                'images/analisis/6-sequence-kehadiran.webp' => 'Sequence diagram: kehadiran',
                'images/analisis/7-wireframe-login.webp' => 'Wireframe: login',
                'images/analisis/8-wireframe-pendaftaran.webp' => 'Wireframe: daftar ekstrakurikuler',
                'images/analisis/9-wireframe-kehadiran.webp' => 'Wireframe: isi kehadiran',
                'images/analisis/10-wireframe-dashboard.webp' => 'Wireframe: dashboard admin',
            ],
            'demo' => null,
            'repo' => null,
        ],
        [
            'judul' => 'Incident Reporting System, PT Mitracomm Ekasarana',
            'peran' => 'System Analyst & UI Designer (kolaborasi)',
            'waktu' => null, // isi bila ingin ditampilkan, misalnya 'Maret – Juni 2026'
            'ringkas' => 'Sistem berbasis web untuk melaporkan dan memantau penanganan insiden TI.',
            'poin' => [
                'Memodelkan alur sistem dengan use case, activity, dan sequence diagram',
                'Merancang struktur data dengan ERD dan class diagram',
                'Memetakan kebutuhan Admin, SPV, IT Support, dan Manager IT',
                'Merancang tampilan antarmuka',
            ],
            'stack' => ['System Analysis', 'UML', 'ERD', 'UI Design'],
            'gambar' => 'images/proyek-incident.png',
            'galeri' => [
                'images/incident/1-use-case.webp' => 'Use case diagram',
                'images/incident/2-erd.webp' => 'ERD',
                'images/incident/3-class-diagram.webp' => 'Class diagram',
                'images/incident/4-activity-buat-laporan.webp' => 'Activity diagram: buat laporan',
                'images/incident/5-activity-selesaikan.webp' => 'Activity diagram: selesaikan penanganan',
                'images/incident/6-sequence-buat-laporan.webp' => 'Sequence diagram: buat laporan',
                'images/incident/7-sequence-selesaikan.webp' => 'Sequence diagram: selesaikan penanganan',
            ],
            'demo' => 'https://incident-reporting-system.xo.je',
            // Teks yang pasti ada di website itu. Bila tidak ditemukan lagi, tautannya hilang otomatis.
            'cek' => 'Incident Reporting System',
            'repo' => null,
        ],
    ],

    'pengalaman' => [
        [
            'posisi' => 'Staff Quality Control',
            'tempat' => 'PT Satya Pranata Jaya',
            'waktu' => 'Jul 2021 – Mar 2022',
            'isi' => 'Menguji bahan baku sampai produk jadi sesuai standar BPOM, Halal, dan CPKB, membuat laporan harian, serta mencatat ketidaksesuaian dan usulan perbaikannya.',
        ],
        [
            'posisi' => 'Anggota Humas, Kuliah Kerja Nyata',
            'tempat' => 'Tangerang',
            'waktu' => 'Jul – Agu 2025',
            'isi' => 'Menjadi penghubung tim dengan perangkat desa dan warga, membantu UMKM mengurus NIB dan QRIS, serta membuat publikasi program.',
        ],
    ],

    'sertifikat' => [
        [
            'judul' => 'Microservices & Artificial Intelligence (AI), Unified Modeling Language (UML)',
            'acara' => 'Peserta kuliah umum & workshop, Teknik Informatika UMT',
            'waktu' => '13 September 2025',
        ],
        [
            'judul' => 'Metodologi Penelitian, Cyber Security, dan Generative AI',
            'acara' => 'Peserta kuliah umum & seminar, Teknik Informatika UMT',
            'waktu' => '15 Februari 2025',
        ],
    ],

    'keahlian' => [
        'Pengembangan web' => ['PHP (Laravel)', 'JavaScript', 'React.js', 'Node.js', 'Express.js', 'MySQL', 'RESTful API', 'cPanel'],
        'Analisis dan desain' => ['SRS', 'UML', 'ERD', 'Figma', 'Balsamiq'],
        'Mutu dan pendukung' => ['Software Quality Assurance', 'Microsoft Word', 'Excel', 'PowerPoint'],
        'Bahasa' => ['Indonesia (penutur asli)', 'Inggris (menengah)'],
    ],
];
