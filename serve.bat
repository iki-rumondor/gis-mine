@echo off
chcp 65001 >nul
setlocal
pushd "%~dp0"

echo ============================================================
echo   GIS Mine - Pemeriksaan Sistem ^& Menjalankan Server
echo ============================================================
echo.

set "BLOCKERS=0"
set "APP_PORT=8000"

:: 1. Cek file artisan (pastikan berada di root proyek Laravel)
if not exist "artisan" (
    echo [PENGHAMBAT] File "artisan" tidak ditemukan di folder ini:
    echo              %CD%
    echo              Pastikan script dijalankan dari root folder proyek GIS Mine.
    set /a BLOCKERS+=1
    goto :summary
)

:: 2. Cek apakah PHP terinstall dan ada di PATH
where php >nul 2>&1
if errorlevel 1 (
    echo [PENGHAMBAT] PHP tidak ditemukan di Environment Variable PATH.
    echo              Solusi: Install PHP ^>= 8.2 ^(atau Laragon/XAMPP/Herd^) dan tambahkan ke PATH.
    set /a BLOCKERS+=1
    goto :summary
)

for /f "delims=" %%v in ('php -r "echo PHP_VERSION;"') do set "PHP_VER=%%v"
php -r "exit(version_compare(PHP_VERSION, '8.2.0', '>=') ? 0 : 1);"
if errorlevel 1 (
    echo [PENGHAMBAT] Versi PHP saat ini ^(%PHP_VER%^) terlalu rendah. Minimal dibutuhkan PHP 8.2.0.
    set /a BLOCKERS+=1
) else (
    echo [OK] PHP versi %PHP_VER% terdeteksi.
)

:: 3. Cek ekstensi PHP yang dibutuhkan Laravel & Filament
php -r "$req=['bcmath','ctype','curl','dom','fileinfo','filter','hash','intl','json','mbstring','openssl','pcre','pdo','session','tokenizer','xml','zip']; $miss=[]; foreach($req as $e){if(!extension_loaded($e)){$miss[]=$e;}} if($miss){echo '[PENGHAMBAT] Ekstensi PHP berikut belum aktif: '.implode(', ',$miss).PHP_EOL; echo '             Aktifkan di php.ini: '.(php_ini_loaded_file()?:'tidak terdeteksi').PHP_EOL; exit(1);} echo '[OK] Semua ekstensi PHP dasar aktif.'.PHP_EOL;"
if errorlevel 1 set /a BLOCKERS+=1

:: 4. Cek & auto-install folder vendor (Composer)
if not exist "vendor\autoload.php" (
    where composer >nul 2>&1
    if errorlevel 1 (
        echo [PENGHAMBAT] Folder vendor/ belum ada dan Composer tidak ditemukan di PATH.
        echo              Solusi: Install Composer lalu jalankan "composer install".
        set /a BLOCKERS+=1
    ) else (
        echo [AUTO] Folder vendor/ belum ada. Menjalankan "composer install"...
        call composer install --no-interaction
        if errorlevel 1 (
            echo [PENGHAMBAT] Gagal menjalankan "composer install". Periksa koneksi internet atau output error di atas.
            set /a BLOCKERS+=1
        ) else (
            echo [OK] Dependensi Composer berhasil diinstall.
        )
    )
) else (
    echo [OK] Dependensi Composer ^(vendor/^) tersedia.
)

:: 5. Cek & auto-setup file .env & APP_KEY
if not exist ".env" (
    if exist ".env.example" (
        echo [AUTO] File .env belum ada. Menyalin dari .env.example...
        copy /y ".env.example" ".env" >nul
        echo [OK] File .env berhasil dibuat.
    ) else (
        echo [PENGHAMBAT] File .env dan .env.example tidak ditemukan.
        set /a BLOCKERS+=1
    )
) else (
    echo [OK] File .env ditemukan.
)

if exist ".env" (
    php -r "$lines=file('.env',FILE_IGNORE_NEW_LINES|FILE_SKIP_EMPTY_LINES); $key=''; foreach($lines as $l){$l=trim($l); if($l===''||$l[0]==='#')continue; if(strpos($l,'APP_KEY=')===0){$key=trim(substr($l,8),chr(34).chr(39).' '); break;}} exit($key===''?1:0);"
    if errorlevel 1 (
        if exist "vendor\autoload.php" (
            echo [AUTO] APP_KEY masih kosong. Menjalankan "php artisan key:generate"...
            php artisan key:generate --force --no-interaction >nul
            if errorlevel 1 (
                echo [PENGHAMBAT] Gagal generate APP_KEY.
                set /a BLOCKERS+=1
            ) else (
                echo [OK] APP_KEY berhasil di-generate.
            )
        ) else (
            echo [PENGHAMBAT] APP_KEY masih kosong dan belum bisa di-generate karena vendor/ belum ada.
            set /a BLOCKERS+=1
        )
    ) else (
        echo [OK] APP_KEY sudah terkonfigurasi.
    )
)

:: 6. Cek & auto-create folder storage & bootstrap/cache + symlink public/storage
php -r "$dirs=['storage/logs','storage/framework/sessions','storage/framework/views','storage/framework/cache','bootstrap/cache']; $bad=[]; foreach($dirs as $d){if(!is_dir($d)){@mkdir($d,0777,true);} if(!is_dir($d)||!is_writable($d)){$bad[]=$d;}} if($bad){echo '[PENGHAMBAT] Folder berikut tidak bisa dibuat atau tidak bisa ditulis: '.implode(', ',$bad).PHP_EOL; exit(1);} echo '[OK] Direktori storage & bootstrap/cache siap digunakan.'.PHP_EOL;"
if errorlevel 1 set /a BLOCKERS+=1

if not exist "public\storage" (
    if exist "vendor\autoload.php" (
        echo [AUTO] Symlink public\storage belum ada. Menjalankan "php artisan storage:link"...
        php artisan storage:link --no-interaction >nul 2>&1
        if exist "public\storage" (
            echo [OK] Symlink public\storage berhasil dibuat.
        ) else (
            echo [INFO] Symlink public\storage belum terbuat ^(mungkin perlu izin Developer Mode/Admin Windows^).
        )
    )
) else (
    echo [OK] Symlink public\storage tersedia.
)

:: 7. Cek & auto-build aset frontend (Vite)
if not exist "public\build\manifest.json" (
    if not exist "public\hot" (
        where npm >nul 2>&1
        if errorlevel 1 (
            echo [PENGHAMBAT] Aset Vite belum di-build dan Node.js/npm tidak ditemukan di PATH.
            echo              Solusi: Install Node.js ^(termasuk npm^) lalu jalankan ulang script ini.
            set /a BLOCKERS+=1
        ) else (
            if not exist "node_modules" (
                echo [AUTO] Folder node_modules belum ada. Menjalankan "npm install"...
                call npm install
                if errorlevel 1 (
                    echo [PENGHAMBAT] Gagal menjalankan "npm install". Periksa koneksi internet atau output error di atas.
                    set /a BLOCKERS+=1
                )
            )
            if exist "node_modules" (
                echo [AUTO] Aset Vite belum di-build. Menjalankan "npm run build"...
                call npm run build
                if errorlevel 1 (
                    echo [PENGHAMBAT] Gagal menjalankan "npm run build".
                    set /a BLOCKERS+=1
                ) else (
                    echo [OK] Aset frontend Vite berhasil di-build.
                )
            )
        )
    ) else (
        echo [OK] Vite dev server aktif ^(public\hot ditemukan^).
    )
) else (
    echo [OK] Aset frontend ^(public\build\manifest.json^) tersedia.
)

:: 8. Cek koneksi Database (eksternal) & auto-create DB / auto-migrate jika perlu
if not exist ".env" goto :check_port

php -r "$env=[]; foreach(file('.env',FILE_IGNORE_NEW_LINES|FILE_SKIP_EMPTY_LINES) as $l){$l=trim($l); if($l===''||$l[0]==='#')continue; $p=strpos($l,'='); if($p===false)continue; $k=trim(substr($l,0,$p)); $v=trim(substr($l,$p+1)); $q1=chr(34); $q2=chr(39); if(strlen($v)>=2&&(($v[0]===$q1&&substr($v,-1)===$q1)||($v[0]===$q2&&substr($v,-1)===$q2))){$v=substr($v,1,-1);} $env[$k]=$v;} $conn=$env['DB_CONNECTION']??'mysql'; $host=$env['DB_HOST']??'127.0.0.1'; $port=(int)($env['DB_PORT']??3306); $db=$env['DB_DATABASE']??''; $user=$env['DB_USERNAME']??'root'; $pass=$env['DB_PASSWORD']??''; $sess=$env['SESSION_DRIVER']??'file'; if($conn==='sqlite'){if(!extension_loaded('pdo_sqlite')){echo '[PENGHAMBAT] Ekstensi PHP pdo_sqlite belum aktif di php.ini.'.PHP_EOL; exit(1);} $sqlitePath=$db?:'database/database.sqlite'; if(!file_exists($sqlitePath)){@mkdir(dirname($sqlitePath),0777,true); @touch($sqlitePath); echo '[AUTO] File database SQLite dibuat: '.$sqlitePath.PHP_EOL;} try{$pdo=new PDO('sqlite:'.$sqlitePath); $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);}catch(Throwable $e){echo '[PENGHAMBAT] Gagal membuka SQLite: '.$e->getMessage().PHP_EOL; exit(1);}}elseif($conn==='mysql'||$conn==='mariadb'){if(!extension_loaded('pdo_mysql')){echo '[PENGHAMBAT] Ekstensi PHP pdo_mysql belum aktif di php.ini.'.PHP_EOL; exit(1);} $sock=@fsockopen($host,$port,$errno,$errstr,2); if(!$sock){echo '[PENGHAMBAT] Server database MySQL/MariaDB di '.$host.':'.$port.' tidak aktif atau menolak koneksi.'.PHP_EOL.'             Solusi: Jalankan layanan MySQL (Laragon / XAMPP / Docker / Windows Services).'.PHP_EOL; exit(1);} fclose($sock); try{$pdo=new PDO('mysql:host='.$host.';port='.$port.';charset=utf8mb4',$user,$pass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_TIMEOUT=>3]);}catch(PDOException $e){echo '[PENGHAMBAT] Gagal login ke MySQL ('.$user.'@'.$host.':'.$port.'): '.$e->getMessage().PHP_EOL.'             Solusi: Periksa DB_USERNAME dan DB_PASSWORD di file .env.'.PHP_EOL; exit(1);} try{$pdo->exec('USE `'.str_replace('`','``',$db).'`');}catch(PDOException $e){try{$pdo->exec('CREATE DATABASE IF NOT EXISTS `'.str_replace('`','``',$db).'` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci'); $pdo->exec('USE `'.str_replace('`','``',$db).'`'); echo '[AUTO] Database '.$db.' berhasil dibuat otomatis.'.PHP_EOL;}catch(PDOException $e2){echo '[PENGHAMBAT] Database '.$db.' belum ada dan gagal dibuat otomatis: '.$e2->getMessage().PHP_EOL; exit(1);}}}else{echo '[OK] DB_CONNECTION='.$conn.' (pengecekan otomatis dilewati).'.PHP_EOL; exit(0);} if($conn==='sqlite'){$tables=$pdo->query('SELECT name FROM sqlite_master WHERE type='.chr(39).'table'.chr(39))->fetchAll(PDO::FETCH_COLUMN);}else{$tables=$pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);} if(!in_array('migrations',$tables,true)||(int)$pdo->query('SELECT COUNT(*) FROM migrations')->fetchColumn()===0){exit(2);} if($sess==='database'&&!in_array('sessions',$tables,true)){exit(3);} echo '[OK] Koneksi database ('.$conn.': '.$db.') dan tabel dasar siap.'.PHP_EOL;"
set "DB_STATUS=%errorlevel%"
if "%DB_STATUS%"=="1" (
    set /a BLOCKERS+=1
) else if "%DB_STATUS%"=="2" (
    if exist "vendor\autoload.php" (
        echo [AUTO] Database belum dimigrasi. Menjalankan "php artisan migrate --seed --force"...
        php artisan migrate --seed --force --no-interaction
        if errorlevel 1 (
            echo [PENGHAMBAT] Gagal menjalankan migrasi ^& seeder database.
            set /a BLOCKERS+=1
        ) else (
            echo [OK] Migrasi ^& seeder database berhasil dijalankan.
        )
    )
) else if "%DB_STATUS%"=="3" (
    if exist "vendor\autoload.php" (
        echo [AUTO] Tabel sessions belum ada. Menjalankan "php artisan migrate --force"...
        php artisan migrate --force --no-interaction
        if errorlevel 1 (
            echo [PENGHAMBAT] Gagal menjalankan migrasi database.
            set /a BLOCKERS+=1
        ) else (
            echo [OK] Migrasi database berhasil dijalankan.
        )
    )
)

:check_port
:: 9. Cek ketersediaan port (mulai dari 8000)
if not "%BLOCKERS%"=="0" goto :summary

php -r "for($p=8000;$p<8050;$p++){$s=@stream_socket_server('tcp://127.0.0.1:'.$p,$e,$es); if($s){fclose($s); echo $p; exit(0);}} exit(1);" > "%TEMP%\gis_mine_port.tmp"
if errorlevel 1 (
    del /q "%TEMP%\gis_mine_port.tmp" >nul 2>&1
    echo [PENGHAMBAT] Tidak ditemukan port yang tersedia pada rentang 8000-8049.
    set /a BLOCKERS+=1
) else (
    set /p APP_PORT=<"%TEMP%\gis_mine_port.tmp"
    del /q "%TEMP%\gis_mine_port.tmp" >nul 2>&1
    if not "%APP_PORT%"=="8000" (
        echo [INFO] Port 8000 sedang dipakai. Menggunakan port alternatif: %APP_PORT%
    ) else (
        echo [OK] Port %APP_PORT% tersedia.
    )
)

:summary
echo.
echo ============================================================
if not "%BLOCKERS%"=="0" (
    echo [GAGAL] Aplikasi TIDAK DAPAT dijalankan.
    echo         Ditemukan %BLOCKERS% penghambat lingkungan di atas.
    echo ============================================================
    popd
    php -r "exit(strpos(getenv('CMDCMDLINE')?:'', chr(34).chr(34))!==false ? 0 : 1);" >nul 2>&1
    if not errorlevel 1 pause
    exit /b 1
)

echo [SIAP] Menjalankan server GIS Mine...
echo        Peta Publik : http://127.0.0.1:%APP_PORT%
echo        Panel Admin : http://127.0.0.1:%APP_PORT%/admin
echo        Tekan Ctrl+C untuk menghentikan server.
echo ============================================================
echo.

php artisan serve --host=127.0.0.1 --port=%APP_PORT%
set "SERVE_EXIT=%errorlevel%"

if not "%SERVE_EXIT%"=="0" (
    echo.
    echo [ERROR] "php artisan serve" berhenti dengan kode error %SERVE_EXIT%.
    popd
    php -r "exit(strpos(getenv('CMDCMDLINE')?:'', chr(34).chr(34))!==false ? 0 : 1);" >nul 2>&1
    if not errorlevel 1 pause
    exit /b %SERVE_EXIT%
)

popd
exit /b 0
