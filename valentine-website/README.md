# 💗 Valentine's Day Website - Multi-Page Version

Website romantis dengan desain dreamy dan aesthetic untuk mengekspresikan cinta kamu! **Versi ini menggunakan sistem multi-halaman** untuk navigasi yang lebih baik.

## ✨ Fitur Utama

### 🎨 Animasi Khusus
- **💗 Animasi Hati Naik dari Bawah** - Hati-hati cantik yang naik dari bawah ke atas di halaman home
- **🎊 Confetti Celebration** - Efek confetti saat pertanyaan Valentine dijawab
- **✨ Smooth Page Transitions** - Animasi halus antar halaman
- **📱 Fully Responsive** - Perfect di semua device

### 📄 Halaman-Halaman

1. **Home (index.php)** - Halaman utama dengan animasi hati naik
2. **Gallery (pages/gallery.php)** - Polaroid photo gallery
3. **Love Letter (pages/letter.php)** - Surat cinta romantis
4. **Our Story (pages/timeline.php)** - Timeline hubungan
5. **Thank You (pages/thankyou.php)** - Ucapan terima kasih
6. **Valentine Question (pages/question.php)** - Pertanyaan spesial dengan tombol playful

## 📁 Struktur Folder

```
valentine-website/
│
├── index.php                 # Halaman utama
│
├── pages/                    # Halaman-halaman lain
│   ├── gallery.php
│   ├── letter.php
│   ├── timeline.php
│   ├── thankyou.php
│   └── question.php
│
├── includes/                 # File PHP yang digunakan bersama
│   ├── config.php           # Konfigurasi (edit nama & tanggal di sini!)
│   ├── header.php           # Header & navigation
│   └── footer.php           # Footer
│
├── assets/
│   ├── css/
│   │   └── style.css        # Semua styling
│   ├── js/
│   │   └── script.js        # Semua interaksi & animasi
│   ├── img/                 # Taruh foto-foto kamu di sini
│   └── audio/               # Musik background (optional)
│
└── README.md                # File ini
```

## 🚀 Quick Start (5 Menit!)

### 1. Install

```
1. Copy folder "valentine-website" ke: C:\laragon\www\
2. Buka Laragon → Klik "Start All"
3. Browser: http://localhost/valentine-website
```

### 2. Edit Data (PENTING!)

Buka `includes/config.php`:

```php
$yourName = "Nama Kamu";
$partnerName = "Nama Pacar";
$firstMeetDate = "15 September 2023";
// Edit semua data di sini!
```

### 3. Tambah Foto

```
1. Simpan foto di: assets/img/
2. Edit pages/gallery.php
3. Ganti placeholder dengan: <img src="../assets/img/foto1.jpg">
```

## 💗 Animasi Hati Naik - Feature Highlight!

Hati-hati cantik akan terus naik dari bawah layar di halaman home dengan:
- Berbagai ukuran random
- Warna-warna pink romantic
- Gerakan smooth & dreamy
- Drift kiri-kanan saat naik
- Opacity yang fade in/out

## 🎯 Customization

### Ganti Warna
File: `assets/css/style.css`

```css
:root {
    --color-primary: #ffb3c1;
    --color-accent: #ff8fab;
    /* Edit warna di sini */
}
```

### Edit Content

| Halaman | File | Yang Diedit |
|---------|------|-------------|
| Home | index.php | Welcome text, quote |
| Gallery | pages/gallery.php | Captions, photos |
| Love Letter | pages/letter.php | Isi surat |
| Timeline | pages/timeline.php | Events, dates |
| Thank You | pages/thankyou.php | Messages, gratitude |
| Question | pages/question.php | (sudah siap pakai) |

### Tambah Musik

1. File MP3 → `assets/audio/background-music.mp3`
2. Edit `includes/header.php`
3. Uncomment line audio source

## 📱 100% Responsive

- Mobile: Hamburger menu, stacked layout
- Tablet: Optimized grid, readable text
- Desktop: Full experience with animations

## 🎮 Fitur Interaktif

### Tombol "No" yang Playful
1. Klik → Tombol lari
2. Hover → Tombol lari lagi
3. 5x klik → Menyerah jadi "Yes"
4. Pesan persuasive tiap klik

### Navigation Menu
- Desktop: Horizontal menu bar
- Mobile: Hamburger menu slide-in
- Active page highlight
- Smooth transitions

## 🐛 Troubleshooting

| Problem | Solution |
|---------|----------|
| Animasi hati tidak muncul | Pastikan di index.php (home page) |
| Navigation broken | Clear cache (Ctrl+F5) |
| Foto tidak muncul | Cek path: pages/ → `../assets/img/` |
| Halaman error | Cek base URL di config.php |

## 💡 Tips Pro

1. **Foto**: 800x800px, JPG compressed
2. **Musik**: 2-3 menit, 20-30% volume
3. **Love Letter**: 300-500 kata, personal & genuine
4. **Timeline**: 4-6 events penting
5. **Test**: Mobile + Desktop sebelum share

## 🌐 Cara Share

### Local Network
```
1. CMD → ipconfig (cari IP)
2. Share: http://192.168.x.x/valentine-website
3. Same WiFi needed
```

### Deploy Online
- Upload ke 000webhost/InfinityFree (free)
- Atau Netlify/Vercel

## ✅ Checklist Pre-Launch

- [ ] config.php → Nama & tanggal updated
- [ ] Foto ditambahkan (min. 6 foto)
- [ ] Love letter di-customize
- [ ] Timeline events personal
- [ ] Thank you messages original
- [ ] Test di mobile
- [ ] Test semua link works
- [ ] Typo check

## 🎁 Easter Eggs

- 🖱️ Cursor hearts saat mouse bergerak
- 💬 Console log messages
- 🎊 Confetti on "Yes"
- ✨ Parallax scroll effect

## 📚 Tech Stack

- HTML5 + CSS3 + Vanilla JavaScript
- PHP (untuk includes & config)
- Google Fonts (Playfair Display, Crimson Text)
- No frameworks - Pure code!

## 💝 Final Words

Yang terpenting bukan code-nya, tapi **cinta dan effort** yang kamu taruh di dalamnya. Customize dengan hati, buat personal, dan biarkan website ini jadi ekspresi perasaan kamu yang sesungguhnya. 💗

**Good luck! Semoga pacar kamu suka!** ✨

---

*Made with 💗 for expressing love in the digital age*
