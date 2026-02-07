<?php
// config.php - File konfigurasi website
$config = [
    // Site settings
    'site_title' => 'Happy 18th Birthday Abim! 🎉',
    'sender_name' => 'From Kudus',

    // Color theme
    'colors' => [
        'primary' => '#d63384',
        'secondary' => '#ff4d8d',
        'accent' => '#ff9eb5',
        'background' => '#ffd6e7',
        'text' => '#7c3e5c'
    ],

    // Polaroid images - GUNAKAN GAMBAR ONLINE untuk testing
    'polaroids' => [
        [
            'image' => 'https://images.unsplash.com/photo-1518568814500-bf0f8d125f46?w=600&h=600&fit=crop',
            'caption' => 'Our first meeting, where it all began ❤️'
        ],
        [
            'image' => 'https://images.unsplash.com/photo-1529254479751-fbacb4c7a587?w=600&h=600&fit=crop',
            'caption' => 'That unforgettable sunset together 🌅'
        ],
        [
            'image' => 'https://images.unsplash.com/photo-1511988617509-a57c8a288659?w=600&h=600&fit=crop',
            'caption' => 'Celebrating our first anniversary 🎉'
        ]
    ],

    // Love letter content
    'love_letter' => "Haiii Abimm, Congrats for your 18!!✨

Aku tak pandai dalam berkata, maupun bersua
Namun, yang pasti Selalu terpanjatkan doa yang bergema 
Untukmu dan tentunya keluargamu
Yang begitu hebat dalam membesarkan kamu, hingga terbentuklah
Pribadi yang kuat dan hebat kamu saat ini

Well, it's very first time, i made this, i hope it's work di ios mu yah

Actually, i have one thing, that i want to tell u
Tapi, sepertinya gausah lah ya, orang lu dah tau.

Tetap jadi pribadi yang hebat dan Abim yang aku kenal ya,
Terimakasih untuk orangtuamu yang telah melahirkan kamu.

Salam Hangat dari Kudus, buat keluargamu dan kamu

Sampai jumpa lagi Abimm dan Happy 18 for u, semoga semua realita yang kamu
jalani tidak berbelok terlalu jauh dari rencanamu ya‼️",

    // Thank you message
    'thank_you_message' => [
        'Setiap hari adalah berkah yang tidak aku anggap sepele.',
        'Kamu membuat dunia lebih cerah dan hidup lebih bermakna.',
        'Terima kasih sudah menjadi pribadi yang hebat!'
    ]
];

return $config;
