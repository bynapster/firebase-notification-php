<?php
/**
 * Firebase Cloud Messaging V1 - Kullanım Örnekleri
 */

require_once 'FirebaseNotification.php';

try {
    // Firebase notification sınıfını başlat
    $firebase = new FirebaseNotification('your-service-account.json');
    
    // Örnek device token (gerçek token ile değiştirin)
    $deviceToken = 'YOUR_DEVICE_TOKEN_HERE';
    
    echo "🚀 Firebase Bildirim Örnekleri\n";
    echo str_repeat("-", 40) . "\n";
    
    // 1. Basit bildirim
    echo "📱 Tekil cihaza bildirim gönderiliyor...\n";
    $result1 = $firebase->sendToDevice(
        $deviceToken,
        'Test Bildirimi',
        'Bu bir test mesajıdır!',
        ['test_data' => 'example_value']
    );
    
    if ($result1['success']) {
        echo "✅ Başarılı! Mesaj ID: " . $result1['response']['name'] . "\n";
    } else {
        echo "❌ Hata: " . json_encode($result1['response']) . "\n";
    }
    
    echo "\n";
    
    // 2. Topic bildirimi
    echo "📢 Topic'e bildirim gönderiliyor...\n";
    $result2 = $firebase->sendToTopic(
        'general_news',
        'Son Dakika',
        'Yeni haber yayınlandı!',
        ['category' => 'breaking_news', 'priority' => 'high']
    );
    
    if ($result2['success']) {
        echo "✅ Topic bildirimi gönderildi!\n";
    } else {
        echo "❌ Topic hatası: " . json_encode($result2['response']) . "\n";
    }
    
    echo "\n";
    
    // 3. Koşullu bildirim
    echo "📋 Koşullu bildirim gönderiliyor...\n";
    $result3 = $firebase->sendWithCondition(
        "'general' in topics && !('premium' in topics)",
        'Genel Duyuru',
        'Tüm ücretsiz kullanıcılar için!',
        ['user_type' => 'free']
    );
    
    if ($result3['success']) {
        echo "✅ Koşullu bildirim gönderildi!\n";
    } else {
        echo "❌ Koşul hatası: " . json_encode($result3['response']) . "\n";
    }
    
    echo "\n" . str_repeat("-", 40) . "\n";
    echo "🎉 Örnek çalıştırma tamamlandı!\n";
    
} catch (Exception $e) {
    echo "💥 Genel Hata: " . $e->getMessage() . "\n";
}
?>