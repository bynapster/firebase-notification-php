# Firebase Cloud Messaging V1 - PHP Library

Firebase Cloud Messaging API V1 için basit, bağımlılık gerektirmeyen PHP kütüphanesi.

## 🚀 Özellikler

- ✅ **Salt PHP** - Composer gerektirmez
- ✅ **OAuth2 Otomatik** - Token yönetimi otomatik
- ✅ **3 Bildirim Türü** - Device, Topic, Condition
- ✅ **Kolay Kullanım** - Tek satırda bildirim gönder
- ✅ **Hata Yönetimi** - Detaylı hata mesajları
- ✅ **Türkçe Dokümantasyon**

## 📋 Gereksinimler

- PHP 7.0+
- cURL desteği
- OpenSSL desteği
- Firebase Cloud Messaging API V1 aktif projesi

## 🔧 Kurulum

1. Repository'yi klonlayın veya ZIP indirin:
```bash
git clone https://github.com/bynapster/firebase-notification-php.git
cd firebase-notification-php
```

2. Firebase Console'dan Service Account JSON dosyanızı indirin
3. JSON dosyasını proje klasörüne koyun

## 📖 Kullanım

### Temel Kullanım

```php
require_once 'FirebaseNotification.php';

// Firebase sınıfını başlat
$firebase = new FirebaseNotification('your-service-account.json');

// Tekil cihaza bildirim gönder
$result = $firebase->sendToDevice(
    'DEVICE_TOKEN',
    'Başlık',
    'Mesaj içeriği',
    ['custom_data' => 'value'] // opsiyonel
);

if ($result['success']) {
    echo "Bildirim gönderildi!";
} else {
    echo "Hata: " . json_encode($result['response']);
}
```

### Topic'e Bildirim Gönder

```php
$result = $firebase->sendToTopic(
    'news_topic',
    'Son Dakika',
    'Önemli haber!',
    ['url' => 'https://example.com/haber']
);
```

### Koşullu Bildirim

```php
// Sadece Android cihazlara gönder
$result = $firebase->sendWithCondition(
    "'android' in topics",
    'Android Güncelleme',
    'Yeni sürüm mevcut!'
);

// iOS veya Android'e gönder
$result = $firebase->sendWithCondition(
    "'ios' in topics || 'android' in topics",
    'Genel Duyuru',
    'Tüm platformlar için!'
);
```

## 💡 Kullanım Örnekleri

### E-ticaret Uygulaması
```php
// Sipariş bildirimi
$firebase->sendToDevice($userToken, 'Sipariş Onaylandı', 'Siparişiniz hazırlanıyor!');

// İndirim kampanyası
$firebase->sendToTopic('customers', 'Özel İndirim', '%50 indirim fırsatı!');
```

### Haber Uygulaması
```php
// Son dakika haberi
$firebase->sendToTopic('breaking_news', 'Son Dakika', 'Önemli gelişme...');

// Kategori bazlı haber
$firebase->sendToCondition("'sports' in topics", 'Spor Haberi', 'Maç sonucu...');
```

### Sosyal Medya Uygulaması
```php
// Yeni takipçi bildirimi
$firebase->sendToDevice($userToken, 'Yeni Takipçi', 'Sizi takip etmeye başladı!');

// Grup mesajı
$firebase->sendToTopic('group_123', 'Yeni Mesaj', 'Grubunuzda yeni mesaj var');
```

## 🔑 Firebase Kurulum

1. [Firebase Console](https://console.firebase.google.com/)'a gidin
2. Projenizi seçin
3. **Project Settings > Service Accounts** bölümüne gidin
4. **Generate New Private Key** butonuna tıklayın
5. JSON dosyasını indirin ve proje klasörüne koyun

## 📊 API Yanıt Formatı

Tüm metodlar şu formatta yanıt verir:

```php
[
    'success' => true/false,           // Başarı durumu
    'response' => [...],               // Firebase API yanıtı
    'http_code' => 200                 // HTTP status kodu
]
```

## 🛠️ Hata Yönetimi

```php
try {
    $firebase = new FirebaseNotification('service-account.json');
    $result = $firebase->sendToDevice($token, $title, $body);
    
    if (!$result['success']) {
        // Hata detaylarını logla
        error_log("FCM Error: " . json_encode($result));
    }
} catch (Exception $e) {
    echo "Genel Hata: " . $e->getMessage();
}
```

## 📋 Yaygın Hata Kodları

| Kod | Açıklama | Çözüm |
|-----|----------|--------|
| 400 | Geçersiz mesaj formatı | Mesaj yapısını kontrol edin |
| 401 | Yetkilendirme hatası | JSON key dosyasını kontrol edin |
| 404 | Geçersiz token | Device token'ı güncelleyin |
| 429 | Rate limit | Gönderim hızını azaltın |

## 🧪 Test

Test scripti ile kurulumunuzu test edin:

```bash
php test.php
```

## 🤝 Katkıda Bulunma

1. Repository'yi fork edin
2. Feature branch oluşturun (`git checkout -b feature/amazing-feature`)
3. Değişikliklerinizi commit edin (`git commit -m 'Add amazing feature'`)
4. Branch'i push edin (`git push origin feature/amazing-feature`)
5. Pull Request açın

## 📄 Lisans

Bu proje MIT lisansı altında lisanslanmıştır - detaylar için [LICENSE](LICENSE) dosyasına bakın.

## 📚 Ek Kaynaklar

- [Firebase Console](https://console.firebase.google.com/)
- [FCM HTTP v1 API Dokümantasyonu](https://firebase.google.com/docs/reference/fcm/rest/v1/projects.messages)
- [Firebase Admin SDK](https://firebase.google.com/docs/admin/setup)

---

**Firebase Cloud Messaging API V1** ile güçlü bildirim sistemi kurun! 🔥