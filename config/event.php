<?php

return [

    'nama' => 'Informatics Gathering',
    'tagline' => 'The Box is Open, The Trials Begin.',
    'tanggal' => '3 - 4 April 2027',
    'tempat' => 'Ubaya Training Center',

    'program_studi' => [
        'DMT',
        'DSAI',
        'NCS',
    ],

    'deskripsi' => [
        'Tulis paragraf pertama tentang acara Anda di sini: apa acaranya, siapa yang cocok ikut, dan apa yang akan didapat peserta.',
        'Paragraf kedua (boleh dihapus) untuk informasi tambahan, misalnya rangkaian kegiatan atau pembicara.',
    ],

    'payment' => [
        'biaya' => 'Rp 110.000',
        'nama_bank' => 'Bank BCA',
        'no_rekening' => '088123456789',
        'atas_nama' => 'a.n. Christian Pratama',
        'gambar_qris' => 'images/qris.png',
    ],

    'kontak' => [
        ['nama' => 'Nama CP 1', 'peran' => 'Koordinator Acara', 'no_wa' => '6281234567890'],
        ['nama' => 'Nama CP 2', 'peran' => 'Koordinator Pembayaran', 'no_wa' => '6289876543210'],
    ],

    'faq' => [
        [
            'tanya' => 'Siapa yang boleh mendaftar?',
            'jawab' => 'Tulis syarat peserta di sini.',
        ],
        [
            'tanya' => 'Bagaimana cara mendaftar?',
            'jawab' => 'Klik tombol Daftar, isi data diri (langkah 1), lalu lakukan pembayaran dan unggah bukti pembayaran (langkah 2).',
        ],
        [
            'tanya' => 'Bagaimana saya tahu pendaftaran saya sudah diterima?',
            'jawab' => 'Masuk ke dashboard peserta. Di sana terlihat status verifikasi data dan status pembayaran Anda.',
        ],
        [
            'tanya' => 'Bukti pembayaran saya ditolak, apa yang harus dilakukan?',
            'jawab' => 'Buka dashboard, baca catatan dari panitia, lalu unggah ulang bukti pembayaran yang benar.',
        ],
        [
            'tanya' => 'Saya punya alergi atau pola makan khusus.',
            'jawab' => 'Isi kolom alergi dan pilih pola makan (Normal, Vegetarian, atau Vegan) saat registrasi. Anda bisa mengubahnya dari dashboard selama data belum diverifikasi.',
        ],
        [
            'tanya' => 'Di mana saya mendapatkan guide book?',
            'jawab' => 'Guide book (PDF) dapat diunduh dari dashboard peserta setelah panitia mengunggahnya.',
        ],
    ],

    'galeri' => [
    ['gambar' => null, 'judul' => 'Foto kegiatan 1'],
    ['gambar' => null, 'judul' => 'Foto kegiatan 2'],
    ['gambar' => null, 'judul' => 'Foto kegiatan 3'],
    
    ],
    'video' => null,   // YouTube video ID
    'sosial' => [],    // ['Instagram' => 'https://instagram.com/...']
    'sponsor' => [],   // [['nama' => '...', 'logo' => 'images/sponsor/a.png']]

    // Peta di halaman Kontak (pin Google Maps dicari dari nama + alamat ini)
    'peta' => [
        'nama' => 'Ubaya Training Center',
        'alamat' => 'Jl. Udayana, Tamiajeng, Trawas, Mojokerto, Jawa Timur',
    ],
];