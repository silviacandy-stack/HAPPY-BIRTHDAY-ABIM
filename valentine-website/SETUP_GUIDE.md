# 🚀 Quick Setup Guide for Laragon

This guide will help you get the Valentine's Day website up and running in just a few minutes!

## 📋 Prerequisites

1. **Download Laragon** (if you haven't already)
   - Go to: https://laragon.org/download/
   - Download the latest version (Full or Lite)
   - Install Laragon on your computer

## 🎯 Step-by-Step Setup

### Step 1: Install Laragon

1. Run the Laragon installer
2. Follow the installation wizard
3. Choose installation directory (default: `C:\laragon`)
4. Complete installation

### Step 2: Add the Website

**Option A: Automatic (Recommended)**
1. Copy the `valentine-website` folder
2. Paste it into: `C:\laragon\www\`
3. Your path should be: `C:\laragon\www\valentine-website\`

**Option B: Using Laragon Menu**
1. Right-click Laragon tray icon
2. Click "Root" → This opens the www folder
3. Paste the `valentine-website` folder here

### Step 3: Start Laragon

1. Open Laragon
2. Click "Start All" button (bottom right)
3. Wait for Apache and MySQL to start (green indicators)

### Step 4: Access Your Website

**Method 1: Using localhost**
- Open your browser
- Go to: `http://localhost/valentine-website`

**Method 2: Using Pretty URLs (Laragon feature)**
- Laragon automatically creates: `http://valentine-website.test`
- Just type this in your browser!

## ✅ Verify Everything Works

1. ✨ Homepage loads with "To My Favorite Person"
2. 🎵 Music button appears in top-right corner
3. 📷 Polaroid gallery displays placeholder images
4. 💌 Love letter section is visible
5. 📅 Timeline shows relationship milestones
6. ❓ "Will You Be My Valentine?" section appears

## 🎨 Next Steps: Customize!

### Quick Customization Checklist

- [ ] **Edit names** in `index.php` (top of file)
- [ ] **Update dates** in PHP variables
- [ ] **Add your photos** to `assets/img/` folder
- [ ] **Customize love letter** content
- [ ] **Modify timeline** events
- [ ] **Add background music** (optional)
- [ ] **Test on mobile** device

### Adding Photos

1. Put your photos in: `valentine-website/assets/img/`
2. Open `index.php`
3. Find this code:
   ```html
   <div class="placeholder-image">
       <span>📷</span>
       <p>Add your<br>photo here</p>
   </div>
   ```
4. Replace with:
   ```html
   <img src="assets/img/your-photo.jpg" alt="Our memory">
   ```

### Adding Music

1. Add MP3 file to: `valentine-website/assets/audio/`
2. Open `index.php`
3. Find the `<audio>` tag
4. Uncomment this line:
   ```html
   <source src="assets/audio/background-music.mp3" type="audio/mpeg">
   ```

## 🐛 Common Issues & Solutions

### Issue: "This site can't be reached"

**Solution:**
- Make sure Laragon is running
- Check that Apache (green indicator) is started
- Try: `http://localhost/valentine-website` instead

### Issue: Page shows PHP code instead of rendering

**Solution:**
- Ensure file is named `index.php` not `index.html`
- Restart Laragon
- Check Apache is running

### Issue: Images not loading

**Solution:**
- Check file paths match exactly
- Images must be in `assets/img/` folder
- File names are case-sensitive

### Issue: Styles not applying

**Solution:**
- Hard refresh browser: `Ctrl + F5` (Windows) or `Cmd + Shift + R` (Mac)
- Clear browser cache
- Check `style.css` path in `index.php`

### Issue: JavaScript not working

**Solution:**
- Check browser console (F12) for errors
- Ensure `script.js` path is correct
- Try different browser

## 🔧 Laragon Tips

### Useful Laragon Features

1. **Quick Menu** (Right-click tray icon)
   - Start/Stop services
   - Open www folder
   - View website

2. **Database** (if needed later)
   - MySQL is already running
   - phpMyAdmin: `http://localhost/phpmyadmin`
   - Default login: `root` / (no password)

3. **Virtual Hosts**
   - Laragon auto-creates pretty URLs
   - Example: `valentine-website.test`
   - No configuration needed!

4. **SSL Certificate** (HTTPS)
   - Right-click Laragon → SSL → valentine-website
   - Access via: `https://valentine-website.test`

### Laragon Shortcuts

- **Start All**: `Ctrl + Alt + S`
- **Stop All**: `Ctrl + Alt + Q`
- **Reload Apache**: `Ctrl + Alt + R`
- **Open www folder**: Right-click → Root

## 📱 Testing on Mobile

1. Find your computer's IP address:
   - Windows: Open CMD → Type `ipconfig`
   - Look for "IPv4 Address"

2. On your phone (same WiFi):
   - Open browser
   - Type: `http://YOUR-IP/valentine-website`
   - Example: `http://192.168.1.100/valentine-website`

## 🎁 Bonus: Share Your Website

### Option 1: Local Network Only
- Use the IP method above
- Only works on same WiFi

### Option 2: Temporarily Share Online
- Use ngrok (https://ngrok.com)
- Free temporary public URL
- Great for showing to your valentine remotely!

### Option 3: Deploy Online (Permanent)
Upload to web hosting:
- 000webhost (free)
- InfinityFree (free)
- Your own hosting

## 📚 Learning Resources

### Want to learn more?

**HTML/CSS:**
- W3Schools: https://www.w3schools.com
- MDN Web Docs: https://developer.mozilla.org

**JavaScript:**
- JavaScript.info: https://javascript.info
- FreeCodeCamp: https://www.freecodecamp.org

**PHP:**
- PHP.net: https://www.php.net/manual/en/
- PHP The Right Way: https://phptherightway.com

## 💝 Final Checklist

Before sharing with your Valentine:

- [ ] Personalized all content (names, dates, messages)
- [ ] Added your actual photos
- [ ] Tested all interactive features
- [ ] Checked on mobile device
- [ ] Verified music works (if using)
- [ ] Proofread love letter
- [ ] All timeline events are accurate
- [ ] Tested the "Will you be my Valentine?" button
- [ ] Everything looks beautiful! 💗

## 🆘 Need Help?

1. Check the main README.md
2. Review code comments in files
3. Google specific errors
4. Check Laragon documentation

## 🎉 You're Ready!

Your romantic Valentine's website is ready to share! Remember, the most important thing isn't the code – it's the love and thought you put into it.

**Good luck! 💗**

---

*Made with love for Laragon users* ✨
