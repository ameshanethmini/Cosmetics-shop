# 💾 Storage සුරකින්න - CosmeticShop Project

මේ project එක **3.5GB - 10GB** විතර storage ගන්නවා. 10GB තියෙන නිසා අනවශ්‍ය දේවල් ඉවත් කරලා storage ඉතිරි කරගන්න පුළුවන්.

---

## 📊 මොනවා storage ගන්නවද?

| Folder/File | ආසන්න size | අවශ්‍යද? |
|-------------|-------------|----------|
| **node_modules/** | ~500MB - 2GB+ | ❌ නැහැ - `npm install` කරලා නැවත ගන්න පුළුවන් |
| **vendor/** | ~100MB - 300MB | ❌ නැහැ - `composer install` කරලා නැවත ගන්න පුළුවන් |
| **storage/framework/views/** | කුඩා | ❌ Auto generate වෙනවා |
| **public/build/** | කුඩා | ✅ ඕනේ - npm run build output |
| **.git/** (තියෙනවා නම්) | විශාල | ❌ Version history |

**node_modules + vendor** මල්ලෙන් **2-3GB** විතර ඉවත් කරගන්න පුළුවන්!

---

## ✅ ක්‍රම 1: OneDrive "Free up space" (මේක ඉක්මනින්)

OneDrive folder එකේ project තියෙනවා නම්:

1. **node_modules** folder එකට යන්න
2. **Right-click** කරන්න → **Free up space** (හෝ "Free up space" / "Always keep on this device" තෝරන්න)
3. එහෙමම **vendor** folder එකටත් කරන්න

එතකොට OneDrive ඒ folders sync කරන්නේ නැහැ - **2-3GB** save වෙනවා!  
කවදා හරි local එකේ වැඩ කරන්න ඕනෙ නම් `npm install` හා `composer install` run කරන්න.

---

## ✅ ක්‍රම 2: Project එක OneDrive එකෙන් පිටට යවන්න

Desktop එක OneDrive සමඟ sync වෙනවා නම්:

1. Project එක **C:\dev\cosmeticsshop** වගේ OneDrive නැති තැනකට copy කරන්න
2. එතනින් වැඩ කරන්න
3. Backup ඕනෙනම් **prepare-cpanel-upload.ps1** run කරලා ZIP එක ගන්න (node_modules/vendor නැහැ)

---

## ✅ ක්‍රම 3: අනිවාර්‍ය දේවල් විතරක් Backup

- **PREPARE_UPLOAD.bat** හෝ **prepare-cpanel-upload.ps1** run කරන්න
- ඒක **node_modules** හා අනවශ්‍ය දේවල් exclude කරලා **cosmeticsshop_cpanel_upload.zip** එකක් හදනවා
- මේ ZIP එක cloud එකට save කරන්න - ඒක විතරක් ~50-100MB

---

## ⚠️ මතක තබාගන්න

- **node_modules** delete කරලා තියෙනවා නම්: `npm install` run කරන්න
- **vendor** delete කරලා තියෙනවා නම්: `composer install` run කරන්න
- Website එක run කරන්න: `npm run build` run කරන්න (public/build create වෙන්න)

---

## 🚀 OneDrive වලින් node_modules Free up කරන්න (Quick)

1. File Explorer එකේ cosmeticsshop folder එකට යන්න
2. **node_modules** folder එක Right-click
3. **Free up space** තෝරන්න
4. **vendor** folder එකටත් එහෙමම කරන්න

**එතකොට 2-3GB storage ඉතිරි වෙයි!**
