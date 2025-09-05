<?php
/**
 * Firebase Cloud Messaging API V1 - Bildiri Gönderme Scripti
 * Salt PHP ile hazırlanmış, basit kullanım
 */

class FirebaseNotification {
    
    private $projectId;
    private $privateKey;
    private $clientEmail;
    private $accessToken;
    
    public function __construct($jsonKeyFile) {
        // JSON key dosyasını oku
        $keyData = json_decode(file_get_contents($jsonKeyFile), true);
        
        $this->projectId = $keyData['project_id'];
        $this->privateKey = $keyData['private_key'];
        $this->clientEmail = $keyData['client_email'];
        
        // Access token al
        $this->accessToken = $this->getAccessToken();
    }
    
    /**
     * Google OAuth2 Access Token al
     */
    private function getAccessToken() {
        // JWT oluştur
        $header = json_encode(['typ' => 'JWT', 'alg' => 'RS256']);
        $header = $this->base64UrlEncode($header);
        
        $now = time();
        $payload = json_encode([
            'iss' => $this->clientEmail,
            'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
            'aud' => 'https://oauth2.googleapis.com/token',
            'exp' => $now + 3600,
            'iat' => $now
        ]);
        $payload = $this->base64UrlEncode($payload);
        
        $signature = $this->base64UrlEncode($this->signRSA256($header . '.' . $payload));
        $jwt = $header . '.' . $payload . '.' . $signature;
        
        // Access token iste
        $data = [
            'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
            'assertion' => $jwt
        ];
        
        $ch = curl_init('https://oauth2.googleapis.com/token');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/x-www-form-urlencoded']);
        
        $response = curl_exec($ch);
        curl_close($ch);
        
        $tokenData = json_decode($response, true);
        return $tokenData['access_token'];
    }
    
    /**
     * Tekil cihaza bildirim gönder
     */
    public function sendToDevice($deviceToken, $title, $body, $data = []) {
        $message = [
            'message' => [
                'token' => $deviceToken,
                'notification' => [
                    'title' => $title,
                    'body' => $body
                ]
            ]
        ];
        
        // Ek veri varsa ekle
        if (!empty($data)) {
            $message['message']['data'] = $data;
        }
        
        return $this->sendMessage($message);
    }
    
    /**
     * Konuya (topic) bildirim gönder
     */
    public function sendToTopic($topic, $title, $body, $data = []) {
        $message = [
            'message' => [
                'topic' => $topic,
                'notification' => [
                    'title' => $title,
                    'body' => $body
                ]
            ]
        ];
        
        // Ek veri varsa ekle
        if (!empty($data)) {
            $message['message']['data'] = $data;
        }
        
        return $this->sendMessage($message);
    }
    
    /**
     * Koşullu bildirim gönder (örnek: iOS veya Android)
     */
    public function sendWithCondition($condition, $title, $body, $data = []) {
        $message = [
            'message' => [
                'condition' => $condition,
                'notification' => [
                    'title' => $title,
                    'body' => $body
                ]
            ]
        ];
        
        // Ek veri varsa ekle
        if (!empty($data)) {
            $message['message']['data'] = $data;
        }
        
        return $this->sendMessage($message);
    }
    
    /**
     * Firebase'e mesaj gönder
     */
    private function sendMessage($message) {
        $url = "https://fcm.googleapis.com/v1/projects/{$this->projectId}/messages:send";
        
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($message));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $this->accessToken
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        return [
            'success' => $httpCode == 200,
            'response' => json_decode($response, true),
            'http_code' => $httpCode
        ];
    }
    
    /**
     * RSA SHA256 ile imzala
     */
    private function signRSA256($data) {
        $key = openssl_pkey_get_private($this->privateKey);
        openssl_sign($data, $signature, $key, OPENSSL_ALGO_SHA256);
        openssl_free_key($key);
        return $signature;
    }
    
    /**
     * Base64 URL güvenli kodlama
     */
    private function base64UrlEncode($data) {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
}

// KULLANIM ÖRNEKLERİ
try {
    // Firebase notification sınıfını başlat
    $firebase = new FirebaseNotification('your-service-account.json');
    
    // Örnek 1: Tekil cihaza bildirim gönder
    $deviceToken = 'DEVICE_TOKEN_BURAYA'; // Gerçek device token yazın
    $result = $firebase->sendToDevice(
        $deviceToken,
        'Uygulama Bildirimi',
        'Yeni bir içerik yayınlandı!',
        ['url' => 'https://yourwebsite.com/content/123', 'category' => 'general']
    );
    
    if ($result['success']) {
        echo "✅ Tekil cihaza bildirim gönderildi!\n";
        echo "Mesaj ID: " . $result['response']['name'] . "\n";
    } else {
        echo "❌ Hata: " . json_encode($result['response']) . "\n";
    }
    
    // Örnek 2: Konuya (topic) bildirim gönder
    $result2 = $firebase->sendToTopic(
        'news_topic',
        'Son Dakika',
        'Önemli bir gelişme yaşandı!',
        ['type' => 'breaking', 'priority' => 'high']
    );
    
    if ($result2['success']) {
        echo "✅ Konuya bildirim gönderildi!\n";
    } else {
        echo "❌ Konu bildirimi hatası: " . json_encode($result2['response']) . "\n";
    }
    
    // Örnek 3: Koşullu bildirim (sadece Android cihazlara)
    $result3 = $firebase->sendWithCondition(
        "'android' in topics",
        'Android Güncelleme',
        'Android uygulaması güncellendi!',
        ['update_required' => 'true']
    );
    
    if ($result3['success']) {
        echo "✅ Koşullu bildirim gönderildi!\n";
    }
    
} catch (Exception $e) {
    echo "❌ Genel Hata: " . $e->getMessage() . "\n";
}

?>