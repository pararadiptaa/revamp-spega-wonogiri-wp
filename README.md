# SMPN 3 Wonogiri — Frontend

Frontend statis untuk website resmi SMP Negeri 3 Wonogiri. Siap diintegrasikan ke backend (WordPress).

## Struktur Folder

```
revamp-spega-wonogiri/
├── public/
│   └── images/
│       └── logo-smpn3.png        # Logo sekolah
├── src/
│   ├── pages/                    # Halaman HTML
│   │   ├── index.html            # Beranda
│   │   ├── berita.html           # Berita Terbaru
│   │   ├── artikel.html          # Detail artikel berita
│   │   ├── prestasi.html         # Prestasi siswa
│   │   ├── guru.html             # Guru & Staf
│   │   ├── ekstrakurikuler.html  # Ekstrakurikuler
│   │   └── ppdb.html             # PPDB
│   ├── styles/
│   │   ├── variables.css         # Design tokens
│   │   └── global.css            # Utility classes
│   └── scripts/
│       ├── tailwind-config.js    # Konfigurasi Tailwind CSS
│       └── main.js               # Nav scroll, mobile menu
├── archive/                      # File lama (tidak dipakai)
├── progress-tracker.md           # Progress & catatan backend
├── .gitignore
└── README.md
```

## Halaman & Fungsinya

| Halaman | File | Konten |
|---------|------|--------|
| Beranda | `index.html` | Hero biru gradient (Beriman/Disiplin/Cerdas), Visi & Misi, Berita Terbaru, CTA PPDB |
| Berita | `berita.html` | Featured article + 6 artikel grid, filter tabs |
| Artikel | `artikel.html` | Detail artikel: back button, konten, share, related articles |
| Prestasi | `prestasi.html` | 8 kartu prestasi siswa (Akademik/Olahraga/Seni) |
| Guru | `guru.html` | 6 kartu guru (Kepala Sekolah + 5 guru mapel) |
| Ekstrakurikuler | `ekstrakurikuler.html` | 4 kartu ekskul (Pramuka, Taekwondo, Tenis Meja, PMR) |
| PPDB | `ppdb.html` | Alur pendaftaran 4 langkah + form isian |

## Design System

- **Primary**: `#1A13FF`
- **Background**: `#F5F5F5`
- **Accent**: `#F6F21D`
- **Card radius**: `48px`
- **Button radius**: `9999px` (pill)
- **Font display**: Plus Jakarta Sans
- **Font body**: Inter

## Catatan untuk Backend

Lihat `progress-tracker.md` → **Backend Implementation Notes** untuk:
- Struktur loop WP_Query untuk berita
- Custom Post Type untuk prestasi, guru, ekstrakurikuler
- ACF fields untuk data dinamis
- Endpoint API untuk form PPDB
