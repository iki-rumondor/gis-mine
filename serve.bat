@echo off
chcp 65001 >nul
setlocal
pushd "%~dp0"

echo ============================================================
echo   GIS Mine - Pemeriksaan Sistem ^& Menjalankan Server
echo ============================================================
echo.

set "BLOCKERS=0"
set "WARNINGS=0"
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

:: 4. Cek folder vendor (Composer)
if not exist "vendor\autoload.php" (
    echo [PENGHAMBAT] Dependensi Composer belum terinstall ^(vendor\autoload.php tidak ada^).
    echo              Solusi: Jalankan perintah "composer install".
    set /a BLOCKERS+=1
) else (
    echo [OK] Dependensi Composer ^(vendor/^) tersedia.
)

:: 5. Cek file .env & APP_KEY
if not exist ".env" (
    echo [PENGHAMBAT] File .env tidak ditemukan.
    if exist ".env.example" (
        echo              Solusi: Salin .env.example menjadi .env ^(copy .env.example .env^) lalu jalankan "php artisan key:generate".
    ) else (
        echo              Solusi: Buat file .env dan jalankan "php artisan key:generate".
    )
    set /a BLOCKERS+=1
) else (
    echo [OK] File .env ditemukan.
    php -r "$lines=file('.env',FILE_IGNORE_NEW_LINES|FILE_SKIP_EMPTY_LINES); $key=''; foreach($lines as $l){$l=trim($l); if($l===''||$l[0]==='#')continue; if(strpos($l,'APP_KEY=')===0){$key=trim(substr($l,8),chr(34).chr(39).' '); break;}} if($key===''){echo '[PENGHAMBAT] APP_KEY di file .env masih kosong.'.PHP_EOL.'             Solusi: Jalankan php artisan key:generate.'.PHP_EOL; exit(1);} echo '[OK] APP_KEY sudah terkonfigurasi.'.PHP_EOL;"
    if errorlevel 1 set /a BLOCKERS+=1
)

:: 6. Cek folder storage & bootstrap/cache
php -r "$dirs=['storage/logs','storage/framework/sessions','storage/framework/views','storage/framework/cache','bootstrap/cache']; $bad=[]; foreach($dirs as $d){if(!is_dir($d)||!is_writable($d)){$bad[]=$d;}} if($bad){echo '[PENGHAMBAT] Folder berikut tidak ada atau tidak bisa ditulis: '.implode(', ',$bad).PHP_EOL; exit(1);} echo '[OK] Direktori storage & bootstrap/cache siap digunakan.'.PHP_EOL;"
if errorlevel 1 set /a BLOCKERS+=1

if not exist "public\storage" (
    echo [PERINGATAN] Symlink public\storage belum ada. File upload mungkin tidak tampil.
    echo              Disarankan menjalankan: php artisan storage:link
    set /a WARNINGS+=1
)

:: 7. Cek aset frontend (Vite)
if not exist "public\build\manifest.json" (
    if not exist "public\hot" (
        echo [PENGHAMBAT] Aset frontend Vite belum di-build ^(public\build\manifest.json tidak ditemukan^).
        if not exist "node_modules" (
            echo              Solusi: Jalankan "npm install" lalu "npm run build" ^(atau "npm run dev"^).
        ) else (
            echo              Solusi: Jalankan "npm run build" ^(atau "npm run dev" di terminal terpisah^).
        )
        set /a BLOCKERS+=1
    ) else (
        echo [OK] Vite dev server aktif ^(public\hot ditemukan^).
    )
) else (
    echo [OK] Aset frontend ^(public\build\manifest.json^) tersedia.
)

:: 8. Cek koneksi Database & Migrasi (jika .env ada)
if exist ".env" (
    php -r "$env=[]; foreach(file('.env',FILE_IGNORE_NEW_LINES|FILE_SKIP_EMPTY_LINES) as $l){$l=trim($l); if($l===''||$l[0]==='#')continue; $p=strpos($l,'='); if($p===false)continue; $k=trim(substr($l,0,$p)); $v=trim(substr($l,$p+1)); $q1=chr(34); $q2=chr(39); if(strlen($v)>=2&&(($v[0]===$q1&&substr($v,-1)===$q1)||($v[0]===$q2&&substr($v,-1)===$q2))){$v=substr($v,1,-1);} $env[$k]=$v;} $conn=$env['DB_CONNECTION']??'mysql'; $host=$env['DB_HOST']??'127.0.0.1'; $port=(int)($env['DB_PORT']??3306); $db=$env['DB_DATABASE']??''; $user=$env['DB_USERNAME']??'root'; $pass=$env['DB_PASSWORD']??''; $sess=$env['SESSION_DRIVER']??'file'; if($conn==='sqlite'){if(!extension_loaded('pdo_sqlite')){echo '[PENGHAMBAT] Ekstensi PHP pdo_sqlite belum aktif di php.ini.'.PHP_EOL; exit(1);} $sqlitePath=$db?:'database/database.sqlite'; if(!file_exists($sqlitePath)){echo '[PENGHAMBAT] File database SQLite tidak ditemukan: '.$sqlitePath.PHP_EOL; exit(1);} try{$pdo=new PDO('sqlite:'.$sqlitePath); $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);}catch(Throwable $e){echo '[PENGHAMBAT] Gagal membuka SQLite: '.$e->getMessage().PHP_EOL; exit(1);}}elseif($conn==='mysql'||$conn==='mariadb'){if(!extension_loaded('pdo_mysql')){echo '[PENGHAMBAT] Ekstensi PHP pdo_mysql belum aktif di php.ini.'.PHP_EOL; exit(1);} $sock=@fsockopen($host,$port,$errno,$errstr,2); if(!$sock){echo '[PENGHAMBAT] Server database MySQL/MariaDB di '.$host.':'.$port.' tidak aktif atau menolak koneksi.'.PHP_EOL.'             Solusi: Jalankan layanan MySQL (Laragon / XAMPP / Docker / Windows Services).'.PHP_EOL; exit(1);} fclose($sock); try{$pdo=new PDO('mysql:host='.$host.';port='.$port.';charset=utf8mb4',$user,$pass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_TIMEOUT=>3]);}catch(PDOException $e){echo '[PENGHAMBAT] Gagal login ke MySQL ('.$user.'@'.$host.':'.$port.'): '.$e->getMessage().PHP_EOL.'             Solusi: Periksa DB_USERNAME dan DB_PASSWORD di file .env.'.PHP_EOL; exit(1);} try{$pdo->exec('USE `'.str_replace('`','``',$db).'`');}catch(PDOException $e){echo '[PENGHAMBAT] Database '.$db.' belum dibuat di MySQL.'.PHP_EOL.'             Solusi: Buat database '.$db.' lalu jalankan php artisan migrate --seed.'.PHP_EOL; exit(1);}}else{echo '[OK] DB_CONNECTION='.$conn.' (pengecekan otomatis dilewati).'.PHP_EOL; exit(0);} if($conn==='sqlite'){$tables=$pdo->query('SELECT name FROM sqlite_master WHERE type='.chr(39).'table'.chr(39))->fetchAll(PDO::FETCH_COLUMN);}else{$tables=$pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);} if(!in_array('migrations',$tables,true)){echo '[PENGHAMBAT] Tabel migrasi belum ada di database '.$db.'.'.PHP_EOL.'             Solusi: Jalankan php artisan migrate --seed.'.PHP_EOL; exit(1);} if($sess==='database'&&!in_array('sessions',$tables,true)){echo '[PENGHAMBAT] Tabel sessions belum ada padahal SESSION_DRIVER=database.'.PHP_EOL.'             Solusi: Jalankan php artisan migrate.'.PHP_EOL; exit(1);} $ranCount=(int)$pdo->query('SELECT COUNT(*) FROM migrations')->fetchColumn(); if($ranCount===0){echo '[PENGHAMBAT] Belum ada migrasi yang dijalankan di database '.$db.'.'.PHP_EOL.'             Solusi: Jalankan php artisan migrate --seed.'.PHP_EOL; exit(1);} echo '[OK] Koneksi database ('.$conn.': '.$db.') dan tabel dasar siap ('.$ranCount.' migrasi tercatat).'.PHP_EOL;"
    if errorlevel 1 set /a BLOCKERS+=1
)

:: 9. Cek ketersediaan port (mulai dari 8000)
if "%BLOCKERS%"=="0" (
    for /f "delims=" %%p in ('php -r "for($p=8000;$p<8050;$p++){$s=@stream_socket_server('tcp://127.0.0.1:'.$p,$e,$es); if($s){fclose($s); echo $p; exit(0);}} exit(1);"') do set "APP_PORT=%%p"
    if errorlevel 1 (
        echo [PENGHAMBAT] Tidak ditemukan port yang tersedia pada rentang 8000-8049.
        set /a BLOCKERS+=1
    ) else (
        if not "%APP_PORT%"=="8000" (
            echo [INFO] Port 8000 sedang dipakai. Menggunakan port alternatif: %APP_PORT%
        ) else (
            echo [OK] Port %APP_PORT% tersedia.
        )
    )
)

:summary
echo.
echo ============================================================
if not "%BLOCKERS%"=="0" (
    echo [GAGAL] Aplikasi TIDAK DAPAT dijalankan.
    echo         Ditemukan %BLOCKERS% penghambat yang harus diselesaikan di atas.
    echo ============================================================
    popd
    php -r "exit(strpos(getenv('CMDCMDLINE')?:'', chr(34).chr(34))!==false ? 0 : 1);" >nul 2>&1
    if not errorlevel 1 pause
    exit /b 1
)

if not "%WARNINGS%"=="0" (
    echo [INFO] Terdapat %WARNINGS% peringatan ^(opsional^), tetapi aplikasi tetap bisa dijalankan.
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
