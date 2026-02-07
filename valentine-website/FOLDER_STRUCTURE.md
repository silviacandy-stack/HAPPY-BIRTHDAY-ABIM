# 📁 Complete Folder Structure

```
valentine-website/
│
├── 📄 index.php                          # Main website file (HTML/PHP)
│
├── 📄 .htaccess                          # Apache configuration
├── 📄 .gitignore                         # Git ignore rules
├── 📄 README.md                          # Main documentation
├── 📄 SETUP_GUIDE.md                     # Step-by-step setup
├── 📄 CUSTOMIZATION_TEMPLATE.md          # Content planning template
├── 📄 FOLDER_STRUCTURE.md                # This file
│
├── 📁 assets/                            # All website assets
│   │
│   ├── 📁 css/                           # Stylesheets
│   │   └── 📄 style.css                  # Main CSS file (all styles)
│   │
│   ├── 📁 js/                            # JavaScript files
│   │   └── 📄 script.js                  # Main JS file (all interactions)
│   │
│   ├── 📁 img/                           # Your photos go here
│   │   ├── 📄 .gitkeep                   # Keeps folder in git
│   │   └── (add your photos here)
│   │       # Example: photo1.jpg, photo2.jpg, etc.
│   │
│   └── 📁 audio/                         # Music files (optional)
│       ├── 📄 .gitkeep                   # Keeps folder in git
│       └── (add music file here)
│           # Example: background-music.mp3
│
└── 📁 includes/                          # Additional PHP includes (optional)
    └── (currently empty - for future expansion)
```

## 📋 File Descriptions

### Root Files

| File | Purpose |
|------|---------|
| `index.php` | Main website file containing all HTML structure and PHP variables |
| `.htaccess` | Apache server configuration for performance and security |
| `.gitignore` | Tells Git which files to ignore (photos, music, etc.) |
| `README.md` | Complete documentation with features and customization |
| `SETUP_GUIDE.md` | Step-by-step guide for setting up with Laragon |
| `CUSTOMIZATION_TEMPLATE.md` | Template for planning your content |
| `FOLDER_STRUCTURE.md` | This file - explains project organization |

### CSS Files

| File | Purpose | Lines |
|------|---------|-------|
| `assets/css/style.css` | All styles including colors, fonts, animations, responsive design | ~1000+ |

**Sections in style.css:**
- CSS Variables (colors, fonts, spacing)
- Reset & Base Styles
- Typography
- Hero Section
- Polaroid Gallery
- Love Letter Section
- Timeline Section
- Thank You Section
- Valentine Question Section
- Footer
- Animations
- Responsive Design

### JavaScript Files

| File | Purpose | Lines |
|------|---------|-------|
| `assets/js/script.js` | All interactive features and animations | ~600+ |

**Features in script.js:**
- Music control toggle
- Floating hearts animation
- Polaroid rotation
- Scroll animations
- "Yes" button functionality
- "No" button playful behavior
- Confetti celebration
- Smooth scrolling
- Parallax effects
- Easter eggs (Konami code, cursor hearts)

### Asset Folders

| Folder | Purpose | Expected Files |
|--------|---------|----------------|
| `assets/img/` | Store your photos | 6+ images (JPG, PNG) |
| `assets/audio/` | Store music (optional) | 1 MP3 file |
| `includes/` | Future PHP includes | Currently empty |

## 📐 Recommended File Sizes

### Images (Polaroid Gallery)
- **Dimensions:** 800x800px (square) or 800x1000px (portrait)
- **Format:** JPG (photos) or PNG (graphics)
- **Size:** 100-500 KB per image (compressed)
- **Total:** 6 images recommended

### Audio (Background Music)
- **Format:** MP3
- **Length:** 2-3 minutes
- **Bitrate:** 128-192 kbps
- **Size:** 2-5 MB
- **Volume:** Soft, romantic instrumental

## 🔄 File Dependencies

```
index.php
├── Requires: style.css
├── Requires: script.js
└── Optional: background music

style.css
├── Uses: Google Fonts (loaded externally)
└── Standalone (no dependencies)

script.js
└── Standalone (vanilla JavaScript)
```

## 📊 Project Statistics

- **Total Files:** 10+ (including documentation)
- **Code Files:** 3 (PHP, CSS, JS)
- **Documentation Files:** 4 (MD files)
- **Lines of Code:** ~2500+
- **Folders:** 5 main directories

## 🎯 File Editing Priority

When customizing, edit files in this order:

1. **index.php** - Change names, dates, content (HIGH PRIORITY)
2. **Add images** to `assets/img/` (HIGH PRIORITY)
3. **style.css** - Change colors if desired (MEDIUM)
4. **Add music** to `assets/audio/` (OPTIONAL)
5. **script.js** - Advanced customization (OPTIONAL)

## 📝 Where to Find What

### Want to change...

**Names and dates?**
→ `index.php` (top of file, PHP variables)

**Love letter content?**
→ `index.php` (find `.letter-body` section)

**Timeline events?**
→ `index.php` (find `.timeline-item` sections)

**Thank you messages?**
→ `index.php` (find `.thank-you-text` section)

**Colors?**
→ `assets/css/style.css` (CSS variables at top)

**Fonts?**
→ `index.php` (Google Fonts link) and `style.css` (font variables)

**Button behavior?**
→ `assets/js/script.js` (find Valentine Question section)

**Animations?**
→ `assets/css/style.css` (keyframes) and `script.js` (JS animations)

**Photo captions?**
→ `index.php` (find `.polaroid-caption` sections)

## 🚀 Quick Start Files

### Minimum Required Files to Edit

For a basic customization, you only need to edit:

1. **index.php**
   - Lines 3-7: Names and dates
   - Lines 120-200: Photo captions
   - Lines 220-300: Love letter
   - Lines 320-450: Timeline
   - Lines 470-520: Thank you section

2. **assets/img/**
   - Add 6 photos

That's it! The rest is optional.

## 📱 File Sizes & Performance

| File | Size | Load Time |
|------|------|-----------|
| `index.php` | ~15 KB | Instant |
| `style.css` | ~25 KB | <100ms |
| `script.js` | ~15 KB | <100ms |
| Google Fonts | ~50 KB | <200ms |
| Photos (6x) | ~600 KB total | <500ms |
| Music (optional) | ~3 MB | 1-2s |

**Total Page Size:** ~700 KB (without music)
**Load Time:** <1 second on good connection

## 🔐 Security Notes

The `.htaccess` file includes:
- XSS protection headers
- Clickjacking prevention
- Content type security
- UTF-8 encoding

No sensitive data is stored in the code.

## 📦 Version Control

If using Git:
- Personal photos are ignored (`.gitignore`)
- Music files are ignored
- Only code and documentation are tracked
- Empty folders preserved with `.gitkeep`

## 🎁 Extensibility

Easy to add:
- More sections (create new `<section>` in index.php)
- More photos (add to gallery grid)
- More timeline events (duplicate `.timeline-item`)
- Custom animations (add to CSS or JS)
- PHP logic (use `includes/` folder)

## 📚 Learning Path

To understand the code:

1. **Beginner:** Read README.md, customize index.php
2. **Intermediate:** Explore style.css, change colors/fonts
3. **Advanced:** Modify script.js, add features

## ✨ Final Notes

- All files are heavily commented for learning
- Code is organized by sections
- Everything is customizable
- No external libraries required (except Google Fonts)
- Works with Laragon out of the box

---

**Happy customizing! 💗**
