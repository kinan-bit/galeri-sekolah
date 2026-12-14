<?php

/*
|--------------------------------------------------------------------------
| Identitas Sekolah
|--------------------------------------------------------------------------
|
| Semua data di sini dipakai oleh halaman publik maupun panel admin.
| Ubah nilainya melalui file .env (atau langsung di sini) tanpa perlu
| menyentuh kode tampilan.
|
*/

return [
    'name' => env('SCHOOL_NAME', 'SMK TI Dwiguna'),
    'short_name' => env('SCHOOL_SHORT_NAME', 'SMK TI Dwiguna'),
    'tagline' => env('SCHOOL_TAGLINE', 'Simple, Smart, Success & Bertaqwa'),
    'description' => env(
        'SCHOOL_DESCRIPTION',
        'SMK TI Dwiguna adalah sekolah menengah kejuruan swasta di Kota Depok yang berkomitmen mencetak lulusan unggul di bidang teknologi informasi, otomotif, dan kewirausahaan melalui pembelajaran berbasis proyek.',
    ),
    'address' => env('SCHOOL_ADDRESS', 'Jl. Raya Citayam, Gg. H. Dul No. 100, Cipayung'),
    'city' => env('SCHOOL_CITY', 'Kota Depok, Jawa Barat 16444'),
    'phone' => env('SCHOOL_PHONE', '(021) 22762733'),
    'email' => env('SCHOOL_EMAIL', 'smk.dwiguna@gmail.com'),
    'maps_embed_url' => env(
        'SCHOOL_MAPS_EMBED_URL',
        'https://www.google.com/maps?q=SMK+TI+Dwiguna+Depok&output=embed',
    ),
    'socials' => [
        'instagram' => env('SCHOOL_INSTAGRAM', 'https://www.instagram.com/smktidwiguna'),
        'facebook' => env('SCHOOL_FACEBOOK', 'https://www.facebook.com/smk405'),
        'youtube' => env('SCHOOL_YOUTUBE', 'https://www.youtube.com/@smkdwiguna'),
    ],
];
