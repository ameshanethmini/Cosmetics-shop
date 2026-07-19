# cPanel එකට CosmeticShop.lk Add කරන්න හරි විදිය

මේ මාර්ගෝපදේශය පියවරෙන් පියවර follow කරන්න. එක් පියවරක් miss කළොත් site එක හරියට work නොවේ.

---

## කොටස 1: Local (ඔයාගේ PC එකේ) සකස් කිරීම

### 1.1 Build එක හදන්න

PowerShell / Terminal එක open කරලා project folder එකට යන්න:

```powershell
cd C:\dev\cosmeticsshop
```

Scripts run වෙන්න අකමැති නම් `npm` වෙනුවට `npm.cmd` use කරන්න:

```powershell
npm.cmd install
npm.cmd run build
```

හෝ (scripts enable නම්):

```powershell
npm install
npm run build
```

**සාර්ථක නම්:** `public\build` යටේ `manifest.json` සහ `assets` folder එක පෙනෙන්න ඕනේ.

### 1.2 cPanel එකට යන්න ZIP එක හදන්න

එම Terminal එකේම:

```powershell
.\prepare-cpanel-upload.ps1
```

(PowerShell scripts තහනම් නම්: `powershell -ExecutionPolicy Bypass -File .\prepare-cpanel-upload.ps1`)

**ප්‍රතිඵලය:** `cosmeticsshop_cpanel_upload.zip` එක project folder එකේ හැදෙනවා.

---

## කොටස 2: cPanel එකේ කරන්න ඕනේ දේ

### 2.1 Database එක හදන්න (MySQL)

1. cPanel → **MySQL® Databases** (හෝ **MySQL Databases**).
2. **Create New Database** → name එක දාන්න (උදා: `username_cosmetic`).
3. **Create Database** click කරන්න.
4. **Add New User** → username + password තෝරන්න (හෝ existing user use කරන්න).
5. **Add User To Database** → අලුතෙන් හැදු user එක select කරලා database එකට add කරන්න.
6. **All Privileges** දාන්න → **Make Changes**.
7. **Database name**, **Username**, **Password** තියෙන තැන copy කරලා තියාගන්න (හෝ .env එකට පස්සේ දාන්න).

---

### 2.2 ZIP එක Upload කරන්න

1. cPanel → **File Manager**.
2. **home** (හෝ ඔයාගේ username folder එක) එකට යන්න.
3. **Upload** click කරන්න.
4. `cosmeticsshop_cpanel_upload.zip` එක select කරලා upload කරන්න.
5. Upload ඉවර වුණාම File Manager එකට ආපසු යන්න.

---

### 2.3 ZIP එක Extract කරන්න

1. `cosmeticsshop_cpanel_upload.zip` එක right‑click කරන්න.
2. **Extract** (හෝ **Extract All**) choose කරන්න.
3. Extract කරන්න ඕනේ **එම folder එකේම** (home හෝ username folder යටේ).  
   එතකොට එක්කම `app`, `bootstrap`, `config`, `database`, `public`, `resources`, `routes`, `storage`, `vendor`, `.env.example`, `artisan` වගේ folders/files හැදෙනවා.
4. Extract ඉවර වුණාම **ZIP එක delete කරන්න පුළුවන්** (space ඉතිරි කරගන්න).

Extract කළ පස්සේ තියෙන්න ඕනේ විදිහ:

```
home (හෝ username)
├── app/
├── bootstrap/
├── config/
├── database/
├── public/          ← මේකට යටින් index.php, build/, css/, .htaccess
├── resources/
├── routes/
├── storage/
├── vendor/
├── .env.example
├── artisan
├── composer.json
└── composer.lock
```

(මේ folders **public_html ඇතුළට නෙමෙයි** – home/username යටේම තියෙන්න ඕනේ.)

---

### 2.4 Document Root එක වෙනස් කරන්න (වැදගත්)

Website එක හරියට run වෙන්න **Laravel run වෙන්න ඕනේ `public` folder එකෙන්**. ඒකට cPanel එකේ **Document Root** එක `public` folder එකට point කරන්න ඕනේ.

1. cPanel → **Domains** (හෝ **Domains** → **Domains** / **Addon Domains**).
2. ඔයා deploy කරන්න ඕනේ **domain එක** click කරන්න (උදා: cosmeticsshop.lk හෝ www.cosmeticsshop.lk).
3. **Document Root** (හෝ **Root Directory**) එක edit කරන්න.
4. දැන් තියෙන්නේ එක්කොට: `public_html` (හෝ `cosmeticsshop/public_html`).
5. වෙනස් කරන්න ඕනේ:
   - ZIP එක **home යටේ** extract කළා නම්:  
     `public_html` → **cosmeticsshop_cpanel_upload/public**  
     (හෝ extract කළ folder name එක අනුව, උදා: `cosmeticsshop/public`).
   - හරියට තියෙන්න ඕනේ path:  
     `.../cosmeticsshop_cpanel_upload/public`  
     (extract කළ folder එකේ name අනුව).
6. **Save** / **Change** කරන්න.

cPanel versions අනුව තියෙන්නේ:
- **Domains** → domain එක → **Edit** → Document Root
- හෝ **Addon Domain** එකක් නම් එහෙත් **Document Root** එක edit කරන්න පුළුවන්.

Document Root හරියට `.../public` කළා නම් browser එකේ domain එක open කරන විට Laravel එක හරියට load වෙන්න ඕනේ.

---

### 2.5 .env File එක හදන්න

1. File Manager එකේ extract කළ folder එකට යන්න (vendor, app, public තියෙන තැන).
2. `.env.example` එක පෙනෙනවා නම් එය **Copy** කරන්න.
3. Copy එකේ name එක **`.env`** කරන්න (Rename).
4. `.env` එක **Edit** කරන්න. අවම වශයෙන් මේවා හරි කරන්න:

```env
APP_NAME="CosmeticShop"
APP_ENV=production
APP_KEY=                          ← 2.6 එකේ generate කරලා දාන්න
APP_DEBUG=false
APP_URL=https://ඔයාගේ-domain.lk

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=ඔයා-හැදු-database-name
DB_USERNAME=ඔයා-හැදු-username
DB_PASSWORD=ඔයා-හැදු-password
```

- **APP_URL:** ඔයාගේ site එකේ URL එක (උදා: `https://cosmeticsshop.lk`). `http` නෙමෙයි `https` දාන්න තියෙනවා නම්.
- **DB_***:** 2.1 එකේ හැදු database, user, password එක.

Save කරන්න.

---

### 2.6 APP_KEY එක Generate කරන්න

cPanel එකේ **Terminal** (හෝ **SSH Access**) තියෙනවා නම්:

1. **Terminal** (හෝ SSH) open කරන්න.
2. Extract කළ folder එකට යන්න:

```bash
cd ~/cosmeticsshop_cpanel_upload
```

(folder name එක වෙනස් නම් ඒ අනුව: `cd ~/ඔයා-extract-කළ-folder-name`)

3. Key එක generate කරන්න:

```bash
php artisan key:generate
```

4. Storage link එක හදන්න (images/files හරියට තියෙන්න):

```bash
php artisan storage:link
```

5. Cache clear කරලා config/route cache දාන්න:

```bash
php artisan config:cache
php artisan route:cache
```

**Terminal / SSH නැත්නම්:**  
`APP_KEY` එක local PC එකේ project එකේ `.env` එකෙන් copy කරලා server එකේ `.env` එකට paste කරන්න. (Local එකේ `php artisan key:generate` කළා නම් එහි `.env` එකේ `APP_KEY=` එක තියෙනවා.)

---

### 2.7 Database Tables හදන්න (Migrations)

Terminal / SSH තියෙනවා නම්, එම folder එකේම:

```bash
php artisan migrate --force
```

`--force` එක production එකේ run කරන්න ඕනේ කියලා Laravel එක අහන warning එක bypass කරන්න.

**Terminal නැත්නම්:**  
Local එකේම database එකට migrate කරලා, cPanel **phpMyAdmin** එකෙන් export කරලා server database එකට import කරන්න පුළුවන් (advanced).

---

### 2.8 Permissions (අවශ්‍ය නම්)

සමහර hosts එකේ `storage` සහ `bootstrap/cache` permissions නිසා error එනවා. Terminal තියෙනවා නම්:

```bash
chmod -R 775 storage bootstrap/cache
```

File Manager එකෙන් නම් `storage` සහ `bootstrap/cache` folders එකට right‑click → **Change Permissions** → **755** හෝ **775** දාන්න.

---

## කොටස 3: බැලීම

1. Browser එකේ ඔයාගේ domain එක open කරන්න (උදා: `https://cosmeticsshop.lk`).
2. Home page එක හරියට load වෙනවා නම් හෝ login/register පෙනෙනවා නම් හරි.
3. CSS/JS (styles, scripts) නොපෙනෙනවා නම්:
   - Local එකේ නැවත `npm run build` කරලා `public/build` එක නැවත upload කරන්න හෝ
   - Document Root හරියට `.../public` කරලා තියෙනවාද බලන්න.

---

## ඉක්මන් Checklist

| # | කාර්යය | ඉවර ද? |
|---|--------|--------|
| 1 | Local: `npm run build` | ☐ |
| 2 | Local: `.\prepare-cpanel-upload.ps1` | ☐ |
| 3 | cPanel: MySQL database + user හදන්න | ☐ |
| 4 | cPanel: ZIP එක upload + extract | ☐ |
| 5 | cPanel: Document Root = `.../public` | ☐ |
| 6 | cPanel: `.env` හදන්න (APP_URL, DB_*) | ☐ |
| 7 | Terminal: `php artisan key:generate` | ☐ |
| 8 | Terminal: `php artisan storage:link` | ☐ |
| 9 | Terminal: `php artisan migrate --force` | ☐ |
| 10 | Browser එකේ site එක බලන්න | ☐ |

---

## ගැටළු තියෙනවා නම්

- **500 error:** `.env` එක හරියට තියෙනවාද, `APP_KEY` තියෙනවාද, `storage` / `bootstrap/cache` permissions බලන්න.
- **CSS/JS නොපෙනෙනවා:** Document Root `public` එකට point කළාද, `public/build` යටේ `manifest.json` සහ assets තියෙනවාද බලන්න.
- **Database error:** `.env` එකේ `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` cPanel MySQL එකට හරියට දාලා තියෙනවාද බලන්න.

මේ විදියට cPanel එකට හරි විදියට add කරන්න පුළුවන්.
