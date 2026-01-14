<?php
/**
 * Script untuk download default avatar images
 * 
 * CARA PAKAI:
 * 1. Simpan file ini di root project Laravel (sejajar dengan artisan)
 * 2. Jalankan: php download-avatars.php
 * 3. Selesai! Default avatars akan tersimpan di public/images/
 */

echo "=================================================\n";
echo "  DOWNLOAD DEFAULT AVATARS - SIMPLE VERSION\n";
echo "=================================================\n\n";

// Pastikan folder images ada
$imagesDir = __DIR__ . '/public/images';
if (!is_dir($imagesDir)) {
    mkdir($imagesDir, 0755, true);
    echo "[✓] Folder public/images dibuat\n\n";
} else {
    echo "[✓] Folder public/images sudah ada\n\n";
}

// List avatar yang akan di-download
$images = [
    'default-avatar.png' => [
        'url' => 'https://ui-avatars.com/api/?name=User&size=400&background=6c757d&color=fff&bold=true',
        'description' => 'Avatar Umum (Abu-abu)'
    ],
    'default-male.png' => [
        'url' => 'https://ui-avatars.com/api/?name=Male&size=400&background=0d6efd&color=fff&bold=true',
        'description' => 'Avatar Laki-laki (Biru)'
    ],
    'default-female.png' => [
        'url' => 'https://ui-avatars.com/api/?name=Female&size=400&background=d63384&color=fff&bold=true',
        'description' => 'Avatar Perempuan (Pink)'
    ],
];

echo "Downloading avatars...\n\n";

$success = 0;
$failed = 0;

foreach ($images as $filename => $data) {
    $filepath = $imagesDir . '/' . $filename;
    
    // Cek apakah file sudah ada
    if (file_exists($filepath)) {
        echo "[•] {$filename} - Sudah ada, skip download\n";
        echo "    {$data['description']}\n\n";
        $success++;
        continue;
    }
    
    // Download file
    echo "[↓] Downloading {$filename}...\n";
    echo "    {$data['description']}\n";
    
    try {
        $content = @file_get_contents($data['url']);
        
        if ($content !== false) {
            file_put_contents($filepath, $content);
            $filesize = filesize($filepath);
            $filesizeKB = number_format($filesize / 1024, 2);
            
            echo "    [✓] Berhasil! ({$filesizeKB} KB)\n\n";
            $success++;
        } else {
            echo "    [✗] Gagal download\n\n";
            $failed++;
        }
    } catch (Exception $e) {
        echo "    [✗] Error: " . $e->getMessage() . "\n\n";
        $failed++;
    }
}

// Summary
echo "=================================================\n";
echo "  SUMMARY\n";
echo "=================================================\n";
echo "Berhasil   : {$success}\n";
echo "Gagal      : {$failed}\n";
echo "Total      : " . count($images) . "\n\n";

if ($failed > 0) {
    echo "⚠️  Beberapa file gagal di-download.\n";
    echo "    Coba download manual dari browser:\n\n";
    
    foreach ($images as $filename => $data) {
        $filepath = $imagesDir . '/' . $filename;
        if (!file_exists($filepath)) {
            echo "    {$filename}:\n";
            echo "    {$data['url']}\n\n";
        }
    }
} else {
    echo "✅ Semua default avatars berhasil dibuat!\n\n";
    echo "Lokasi: {$imagesDir}\n\n";
    echo "File yang dibuat:\n";
    foreach ($images as $filename => $data) {
        echo "  • {$filename} - {$data['description']}\n";
    }
}

echo "\n=================================================\n";
echo "✅ SELESAI!\n";
echo "=================================================\n\n";

echo "Next steps:\n";
echo "1. Buat folder: public/uploads/mahasiswa\n";
echo "   Windows: mkdir public\\uploads\\mahasiswa\n";
echo "   Linux/Mac: mkdir -p public/uploads/mahasiswa\n\n";
echo "2. Jalankan server: php artisan serve\n\n";
echo "3. Test upload foto mahasiswa di browser!\n\n";