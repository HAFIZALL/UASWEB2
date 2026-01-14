<?php
/**
 * QUICK FIX - Create Default Avatars
 * 
 * Script simpel untuk membuat default avatars dengan cepat
 * Gunakan ini jika Anda melihat error "fe us" atau avatar tidak muncul
 * 
 * CARA PAKAI:
 * 1. Simpan file ini sebagai quick-fix-avatars.php di root Laravel
 * 2. Jalankan: php quick-fix-avatars.php
 * 3. Selesai! Test di browser
 */

echo "\n";
echo "╔════════════════════════════════════════════════╗\n";
echo "║   QUICK FIX - CREATE DEFAULT AVATARS          ║\n";
echo "╚════════════════════════════════════════════════╝\n";
echo "\n";

// Setup
$imagesDir = __DIR__ . '/public/images';
$created = [];
$errors = [];

// Buat folder jika belum ada
if (!is_dir($imagesDir)) {
    mkdir($imagesDir, 0755, true);
    echo "✓ Folder public/images dibuat\n";
}

// Fungsi untuk download dengan retry
function downloadAvatar($url, $filepath, $name) {
    $maxRetries = 3;
    $retryDelay = 1; // detik
    
    for ($attempt = 1; $attempt <= $maxRetries; $attempt++) {
        try {
            $context = stream_context_create([
                'http' => [
                    'timeout' => 10,
                    'user_agent' => 'Mozilla/5.0 (compatible; PHP Script)',
                    'ignore_errors' => true
                ]
            ]);
            
            $content = @file_get_contents($url, false, $context);
            
            if ($content !== false && strlen($content) > 500) {
                file_put_contents($filepath, $content);
                $size = number_format(filesize($filepath) / 1024, 2);
                echo "✓ {$name} berhasil dibuat ({$size} KB)\n";
                return true;
            }
            
            if ($attempt < $maxRetries) {
                echo "  ↻ Retry {$attempt}/{$maxRetries}...\n";
                sleep($retryDelay);
            }
        } catch (Exception $e) {
            if ($attempt < $maxRetries) {
                sleep($retryDelay);
            }
        }
    }
    
    return false;
}

// Fungsi untuk membuat placeholder dengan GD
function createPlaceholder($filepath, $bgColor, $text) {
    if (!extension_loaded('gd')) {
        return false;
    }
    
    $size = 400;
    $img = imagecreatetruecolor($size, $size);
    
    // Allocate colors
    $bg = imagecolorallocate($img, $bgColor[0], $bgColor[1], $bgColor[2]);
    $white = imagecolorallocate($img, 255, 255, 255);
    
    // Fill background
    imagefill($img, 0, 0, $bg);
    
    // Draw simple avatar shape
    $centerX = $size / 2;
    $centerY = $size / 2;
    
    // Head circle
    imagefilledellipse($img, $centerX, $centerY - 40, 120, 120, $white);
    
    // Body circle
    imagefilledellipse($img, $centerX, $centerY + 100, 200, 200, $white);
    
    // Add text
    $font = 5;
    $textWidth = imagefontwidth($font) * strlen($text);
    $textX = ($size - $textWidth) / 2;
    $textY = $size - 30;
    imagestring($img, $font, $textX, $textY, $text, $white);
    
    // Save
    imagepng($img, $filepath);
    imagedestroy($img);
    
    $size = number_format(filesize($filepath) / 1024, 2);
    echo "✓ {$text} placeholder dibuat ({$size} KB)\n";
    return true;
}

// Avatar configs
$avatars = [
    'default-avatar.png' => [
        'url' => 'https://ui-avatars.com/api/?name=User&size=400&background=6c757d&color=fff&bold=true&rounded=true',
        'color' => [108, 117, 125],
        'text' => 'USER'
    ],
    'default-male.png' => [
        'url' => 'https://ui-avatars.com/api/?name=Male&size=400&background=0d6efd&color=fff&bold=true&rounded=true',
        'color' => [13, 110, 253],
        'text' => 'MALE'
    ],
    'default-female.png' => [
        'url' => 'https://ui-avatars.com/api/?name=Female&size=400&background=d63384&color=fff&bold=true&rounded=true',
        'color' => [214, 51, 132],
        'text' => 'FEMALE'
    ],
];

echo "\n📥 Downloading avatars...\n\n";

foreach ($avatars as $filename => $config) {
    $filepath = $imagesDir . '/' . $filename;
    
    // Skip jika sudah ada dan filesize valid
    if (file_exists($filepath) && filesize($filepath) > 500) {
        $size = number_format(filesize($filepath) / 1024, 2);
        echo "• {$filename} sudah ada ({$size} KB)\n";
        $created[] = $filename;
        continue;
    }
    
    echo "→ Creating {$filename}...\n";
    
    // Try download first
    $downloaded = downloadAvatar($config['url'], $filepath, $filename);
    
    // If download failed, create placeholder
    if (!$downloaded) {
        echo "  ⚠ Download gagal, membuat placeholder...\n";
        
        if (createPlaceholder($filepath, $config['color'], $config['text'])) {
            $created[] = $filename;
        } else {
            $errors[] = $filename;
            echo "  ✗ Gagal membuat {$filename}\n";
        }
    } else {
        $created[] = $filename;
    }
    
    echo "\n";
}

// Summary
echo "╔════════════════════════════════════════════════╗\n";
echo "║   SUMMARY                                      ║\n";
echo "╚════════════════════════════════════════════════╝\n";
echo "\n";
echo "✓ Berhasil : " . count($created) . "/" . count($avatars) . "\n";
echo "✗ Gagal    : " . count($errors) . "\n";
echo "\n";

if (count($created) === count($avatars)) {
    echo "🎉 SUKSES! Semua default avatars sudah siap!\n\n";
    
    echo "📍 Lokasi: public/images/\n";
    echo "   • default-avatar.png  (Abu-abu)\n";
    echo "   • default-male.png    (Biru)\n";
    echo "   • default-female.png  (Pink)\n";
    echo "\n";
    
    echo "✅ Next Steps:\n";
    echo "   1. Jalankan: php artisan serve\n";
    echo "   2. Buka: http://localhost:8000/mahasiswa\n";
    echo "   3. Tambah mahasiswa TANPA upload foto\n";
    echo "   4. Avatar default akan muncul otomatis!\n";
    echo "\n";
    
} else {
    echo "⚠️  Ada beberapa file yang gagal dibuat.\n";
    
    if (!empty($errors)) {
        echo "\nFile yang gagal:\n";
        foreach ($errors as $file) {
            echo "  • {$file}\n";
        }
    }
    
    echo "\n💡 Solusi:\n";
    echo "   1. Pastikan internet connection aktif\n";
    echo "   2. Pastikan GD extension terinstall\n";
    echo "   3. Coba download manual dari browser:\n";
    foreach ($avatars as $filename => $config) {
        if (in_array($filename, $errors)) {
            echo "      {$filename}: {$config['url']}\n";
        }
    }
    echo "\n";
}

echo "╔════════════════════════════════════════════════╗\n";
echo "║   SELESAI                                      ║\n";
echo "╚════════════════════════════════════════════════╝\n";
echo "\n";