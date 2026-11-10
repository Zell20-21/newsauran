<?php

return [
    'metadata' => [
        'name' => 'SAURAN',
        'full_name' => 'Sistem Analisis Unggulan Ranting',
        'code' => 'PH-2530',
        'program' => 'Program Hebat 2030',
        'tagline' => 'Ngukur Prestasi, Nguatkeun Kolaborasi',
        'institution' => 'Kwartir Cabang Gerakan Pramuka Kabupaten Bogor',
        'unit' => 'Bidang Komunikasi, Media dan Teknologi Informasi',
        'committee' => 'Komisi Evaluasi Tergiat (KET)',
        'description' => 'Website resmi penilaian Kwartir Ranting Tergiat di lingkungan Pramuka Kabupaten Bogor. Di sini pengurus kwartir ranting dapat mengisi evaluasi mandiri dan melampirkan berkas bukti kegiatan secara online untuk dinilai oleh tim kwarcab.',
        'year' => date('Y'),
    ],

    'workflow' => [
        [
            'step' => '1',
            'title' => 'Masuk ke Akun Ranting',
            'desc' => 'Pilih nama ranting Anda dan masukkan PIN resmi yang sudah dibagikan oleh Kwarcab Kabupaten Bogor.',
        ],
        [
            'step' => '2',
            'title' => 'Isi Penilaian Mandiri',
            'desc' => 'Buka formulir penilaian, lalu jawab setiap pertanyaan sesuai dengan kegiatan yang sudah dijalankan ranting Anda.',
        ],
        [
            'step' => '3',
            'title' => 'Unggah Bukti Kegiatan',
            'desc' => 'Lampirkan bukti pendukung seperti surat keputusan (SK), surat tugas, foto kegiatan, atau laporan pertanggungjawaban.',
        ],
        [
            'step' => '4',
            'title' => 'Pemeriksaan Tim Penilai',
            'desc' => 'Tim penilai dari Kwarcab akan memeriksa berkas bukti yang dikirim untuk menentukan nilai akhir Kwartir Tergiat.',
        ],
    ],

    'category_id_map' => [
        1 => 'organisasi',
        2 => 'keuangan',
        3 => 'humas',
        4 => 'bidang_4',
        5 => 'bidang_5',
        6 => 'lapangan_sarpras',
        7 => 'lapangan_gudep',
        8 => 'lapangan_inovasi',
    ],

    'categories' => [
        'organisasi' => [
            'database_id' => 1,
            'code' => 'ORGANISASI',
            'name' => 'Bidang Organisasi',
            'weight' => 10.0,
            'bidang_group' => 'bidang_1',
        ],
        'keuangan' => [
            'database_id' => 2,
            'code' => 'KEU-ADM-SAR',
            'name' => 'Bidang Keuangan, Administrasi, dan Sarana',
            'weight' => 10.0,
            'bidang_group' => 'bidang_1',
        ],
        'humas' => [
            'database_id' => 3,
            'code' => 'HUMAS-ABDIMAS',
            'name' => 'Bidang Humas dan Abdi Masyarakat',
            'weight' => 10.0,
            'bidang_group' => 'bidang_1',
        ],
        'kepramukaan' => [
            'database_id' => 4,
            'code' => 'PRAMUKA',
            'name' => 'Bidang Kegiatan Kepramukaan dan Satuan Karya',
            'weight' => 15.0,
            'bidang_group' => 'bidang_1',
        ],
        'diklat' => [
            'database_id' => 5,
            'code' => 'DIKLAT',
            'name' => 'Bidang Pendidikan, Pelatihan dan Penelitian',
            'weight' => 15.0,
            'bidang_group' => 'bidang_1',
        ],
        'lapangan_sarpras' => [
            'database_id' => 6,
            'code' => 'VISITASI-SARPRAS',
            'name' => 'Verifikasi & Validasi Lapangan (Fisik & Sarpras)',
            'weight' => 15.0,
            'bidang_group' => 'bidang_2',
        ],
        'lapangan_gudep' => [
            'database_id' => 7,
            'code' => 'UJI-PETIK-GUDEP',
            'name' => 'Uji Petik Aktivitas Gugus Depan Terakreditasi',
            'weight' => 15.0,
            'bidang_group' => 'bidang_2',
        ],
        'lapangan_inovasi' => [
            'database_id' => 8,
            'code' => 'INOVASI-PENGABDIAN',
            'name' => 'Inovasi Program & Dampak Pengabdian Masyarakat',
            'weight' => 10.0,
            'bidang_group' => 'bidang_2',
        ],
    ],

    'zone_by_panduwil' => [
        1 => ['id' => 'wilayah_1', 'label' => 'Wilayah I (Cibinong Raya)'],
        2 => ['id' => 'wilayah_2', 'label' => 'Wilayah II (Ciawi & Puncak)'],
        3 => ['id' => 'wilayah_3', 'label' => 'Wilayah III (Cileungsi & Jonggol)'],
        4 => ['id' => 'wilayah_4', 'label' => 'Wilayah IV (Leuwiliang & Barat)'],
        5 => ['id' => 'wilayah_5', 'label' => 'Wilayah V (Parung & Utara)'],
    ],

    'seed_credentials' => [
        'kwarran_password' => env('SAURAN_SEED_KWARRAN_PASSWORD', '123456'),
        'asesor_password' => env('SAURAN_SEED_ASESOR_PASSWORD', 'asesor2026'),
        'admin_password' => env('SAURAN_SEED_ADMIN_PASSWORD', 'admin2026'),
    ],

    'zones' => [
        ['id' => 'all', 'name' => 'Semua Wilayah', 'count' => 40],
        ['id' => 'wilayah_1', 'name' => 'Wilayah I (Cibinong Raya)', 'count' => 5],
        ['id' => 'wilayah_2', 'name' => 'Wilayah II (Ciawi & Puncak)', 'count' => 7],
        ['id' => 'wilayah_3', 'name' => 'Wilayah III (Cileungsi & Jonggol)', 'count' => 7],
        ['id' => 'wilayah_4', 'name' => 'Wilayah IV (Leuwiliang & Barat)', 'count' => 11],
        ['id' => 'wilayah_5', 'name' => 'Wilayah V (Parung & Utara)', 'count' => 10],
    ],

    'faqs' => [
        [
            'q' => 'Apa itu SAURAN?',
            'a' => 'SAURAN adalah singkatan dari Sistem Analisis Unggulan Ranting. Ini adalah website resmi Kwartir Cabang Gerakan Pramuka Kabupaten Bogor untuk menilai keaktifan dan prestasi seluruh Kwartir Ranting secara online berdasarkan bukti kegiatan nyata.',
        ],
        [
            'q' => 'Bagaimana cara pengurus ranting masuk ke dalam sistem?',
            'a' => 'Buka menu Masuk di navigasi atas, pilih peran Pengurus Ranting, tentukan nama kecamatan ranting Anda, lalu masukkan 6 digit PIN resmi yang diterbitkan oleh Kwarcab Bogor.',
        ],
        [
            'q' => 'Bagaimana kalau ranting kami belum tahu atau lupa PIN?',
            'a' => 'Jika belum menerima atau lupa PIN resmi ranting, sekretaris atau ketua kwarran bisa langsung menghubungi Sekretariat Kwarcab Kabupaten Bogor di Cibinong atau menghubungi narahubung yang tertera di bagian bawah website.',
        ],
        [
            'q' => 'Berkas apa saja yang harus disiapkan untuk diunggah?',
            'a' => 'Berkas bukti dapat berupa surat keputusan (SK), surat tugas, naskah laporan pertanggungjawaban, piagam penghargaan, serta foto-foto dokumentasi kegiatan atau papan nama kantor ranting.',
        ],
        [
            'q' => 'Kapan batas waktu pengisian penilaian ini?',
            'a' => 'Pengisian dibuka selama periode tahun berjalan dan ditutup sesuai jadwal yang diumumkan resmi oleh Kwarcab Kabupaten Bogor melalui surat edaran ke seluruh kwartir ranting.',
        ],
    ],

    'fallback_committee' => [
        [
            'id' => 'ketua',
            'name' => 'Dr. Agus Sarifudin, S.Pd, MM',
            'role' => 'Ketua Komisi',
            'position' => 'Andalan Ex. Officio',
            'duty' => 'Andalan Ex. Offico, Ketua Komisi Evaluasi Tergiat',
            'initials' => 'AS',
            'theme' => 'green',
            'badge' => 'Ketua Komisi',
            'avatar' => 'images/asesor_0.png',
            'scopes' => [
                'Validasi Akhir',
                'Sidang Pleno Tergiat',
                'Penetapan Nilai',
            ],
            'bio' => 'Bertanggung jawab atas objektivitas, legitimasi sidang pleno verifikator, serta pengesahan peringkat kwartir ranting tergiat se-Kabupaten Bogor.',
        ],
        [
            'id' => 'sekretaris',
            'name' => 'Andriansyah, S.Pd',
            'role' => 'Sekretaris Komisi',
            'position' => 'Sekretaris Komisi Evaluasi Tergiat',
            'duty' => 'Sekretaris Komisi Evaluasi Tergiat',
            'initials' => 'AN',
            'theme' => 'brown',
            'badge' => 'Sekretaris Komisi',
            'avatar' => 'images/asesor_0.png',
            'scopes' => [
                'Tata Kelola Administrasi',
                'Verifikasi Berkas',
                'Rekapitulasi Skor',
            ],
            'bio' => 'Mengkoordinasikan registrasi 40 kwartir ranting, pemantauan batas waktu berkas, dan penyusunan lembar rekapitulasi nilai akhir.',
        ],
        [
            'id' => 'instrumen',
            'name' => 'Zaenuddin, S.Pd.I',
            'role' => 'Bidang Komisi',
            'position' => 'Instrumen, Standarisasi dan Data Tergiat',
            'duty' => 'Instrumen, Standarisasi dan Data Tergiat',
            'initials' => 'ZN',
            'theme' => 'green',
            'badge' => 'Bidang Komisi',
            'avatar' => 'images/asesor_0.png',
            'scopes' => [
                'Instrumen Penilaian',
                'Standarisasi Eviden',
                'Data Tergiat',
            ],
            'bio' => 'Bertanggung jawab dalam standarisasi instrumen evaluasi, ketepatan pembobotan butir, serta integrasi data Kwartir Tergiat.',
        ],
        [
            'id' => 'kinerja',
            'name' => 'Astuti Adawiyah, S.Pd',
            'role' => 'Bidang Komisi',
            'position' => 'Evaluasi Kinerja Kwartir dan Cabang',
            'duty' => 'Evaluasi Kinerja Kwartir dan Cabang',
            'initials' => 'AA',
            'theme' => 'brown',
            'badge' => 'Bidang Komisi',
            'avatar' => 'images/asesor_0.png',
            'scopes' => [
                'Evaluasi Kinerja',
                'Pemeriksaan Lapangan',
                'Verifikasi Cabang',
            ],
            'bio' => 'Fokus pada validasi tata kelola organisasi, persuratan administrasi kantor, transparansi kas keuangan, dan kelaikan kantor sekretariat.',
        ],
        [
            'id' => 'akselerasi',
            'name' => 'Hj. Neni Masithoh Nurbaeti, M.Pd',
            'role' => 'Bidang Komisi',
            'position' => 'Evaluasi Kinerja dan Akselerasi Kwartir Tergiat',
            'duty' => 'Evaluasi Kinerja dan Akselerasi Kwartir Tergiat',
            'initials' => 'NM',
            'theme' => 'green',
            'badge' => 'Bidang Komisi',
            'avatar' => 'images/asesor_0.png',
            'scopes' => [
                'Akselerasi Tergiat',
                'Pembinaan Program',
                'Validasi Kinerja',
            ],
            'bio' => 'Fokus pada evaluasi program akselerasi kegiatan kepramukaan, pembinaan bakti abdi masyarakat, dan jenjang kursus pelatihan pembina.',
        ],
    ],
];
