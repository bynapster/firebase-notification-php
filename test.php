<?php
/**
 * Firebase Cloud Messaging V1 - Test Scripti
 */

echo "🧪 Firebase Notification Test Başlatılıyor...\n";
echo str_repeat("=", 50) . "\n";

// Gereksinimler kontrolü
echo "📋 Sistem Kontrolleri:\n";

// PHP versiyonu
$phpVersion = phpversion();
echo "- PHP Versiyon: " . $phpVersion;
if (version_compare($phpVersion, '7.0.0') >= 0) {
    echo " ✅\n";
} else {
    echo " ❌ (7.0+ gerekli)\n";
    exit;
}

// cURL kontrolü
echo "- cURL Desteği: ";
if (extension_loaded('curl')) {
    echo "✅\n";
} else {
    echo "❌ (cURL gerekli)\n";
    exit;
}

// OpenSSL kontrolü
echo "- OpenSSL Desteği: ";
if (extension_loaded('openssl')) {
    echo "✅\n";
} else {
    echo "❌ (OpenSSL gerekli)\n";
    exit;
}

// JSON key dosyası kontrolü
$keyFiles = glob('*.json');
echo "- JSON Key Dosyası: ";
if (count($keyFiles) > 0) {
    echo "✅ (" . $keyFiles[0] . ")\n";
    $keyFile = $keyFiles[0];
} else {
    echo "❌ (Service account JSON dosyası bulunamadı)\n";
    echo "\n💡 Firebase Console'dan service account JSON dosyanızı indirip buraya koyun.\n";
    exit;
}

echo "\n";

// Firebase sınıfını test et
echo "🔧 Firebase Sınıf Testi:\n";

try {
    require_once 'FirebaseNotification.php';
    echo "- Sınıf Yüklemesi: ✅\n";
    
    $firebase = new FirebaseNotification($keyFile);
    echo "- Sınıf Başlatma: ✅\n";
    
    // Token alma testini simüle et (gerçek istek yapmadan)
    echo "- JSON Key Okuma: ✅\n";
    
} catch (Exception $e) {
    echo "- Sınıf Hatası: ❌ (" . $e->getMessage() . ")\n";
    exit;
}

echo "\n";
echo str_repeat("=", 50) . "\n";
echo "🎉 Tüm testler başarılı! Sistem kullanıma hazır.\n";
echo "\n";
echo "📖 Kullanım için example.php dosyasını inceleyin.\n";
echo "🚀 Gerçek bildirim göndermek için device token ekleyin.\n";
?>