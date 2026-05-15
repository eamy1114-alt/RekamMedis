<?php

namespace App\Helpers;

class AES256Encryption
{
    private static $key;
    private static $cipher = 'AES-256-CBC';
    
    /**
     * Inisialisasi kunci enkripsi dari .env
     */
    private static function getKey()
    {
        if (!self::$key) {
            $key = env('ENCRYPTION_KEY') ?: config('app.key');

            if (str_starts_with((string) $key, 'base64:')) {
                $decoded = base64_decode(substr((string) $key, 7), true);
                $key = $decoded !== false ? $decoded : $key;
            }

            if (blank($key)) {
                throw new \RuntimeException('ENCRYPTION_KEY or APP_KEY must be configured.');
            }
            
            // Pastikan panjang kunci 32 byte (256 bit)
            self::$key = substr(hash('sha256', $key, true), 0, 32);
        }
        return self::$key;
    }
    
    /**
     * Enkripsi data ke AES-256
     */
    public static function encrypt($plaintext)
    {
        if ($plaintext === null || $plaintext === '') {
            return $plaintext;
        }

        $key = self::getKey();
        $iv = random_bytes(16); // 16 byte IV untuk AES-256-CBC
        $encrypted = openssl_encrypt((string) $plaintext, self::$cipher, $key, OPENSSL_RAW_DATA, $iv);

        if ($encrypted === false) {
            throw new \RuntimeException('Unable to encrypt data.');
        }

        $mac = hash_hmac('sha256', $iv.$encrypted, $key, true);

        // Prefix v2 keeps new authenticated ciphertext backward compatible with legacy rows.
        return 'v2:'.base64_encode($iv.$encrypted.$mac);
    }
    
    /**
     * Dekripsi data dari AES-256
     */
    public static function decrypt($ciphertext)
    {
        if ($ciphertext === null || $ciphertext === '') {
            return $ciphertext;
        }
        
        // Cek apakah ini data terenkripsi (dimulai dengan "AES:")
        if (!str_starts_with($ciphertext, 'AES:')) {
            // Jika tidak ada prefix, coba deteksi format base64
            if (self::isBase64Encoded($ciphertext)) {
                $decoded = base64_decode($ciphertext);
                if (strlen($decoded) > 16) {
                    try {
                        $iv = substr($decoded, 0, 16);
                        $encrypted = substr($decoded, 16);
                        $key = self::getKey();
                        $decrypted = openssl_decrypt($encrypted, self::$cipher, $key, OPENSSL_RAW_DATA, $iv);
                        return $decrypted !== false ? $decrypted : $ciphertext;
                    } catch (\Exception $e) {
                        return $ciphertext;
                    }
                }
            }

            return $ciphertext;
        }
        
        try {
            // Hapus prefix "AES:"
            $key = self::getKey();

            $data = substr($ciphertext, 4);

            if (str_starts_with($data, 'v2:')) {
                $decoded = base64_decode(substr($data, 3), true);

                if ($decoded === false || strlen($decoded) <= 48) {
                    return $ciphertext;
                }

                $iv = substr($decoded, 0, 16);
                $mac = substr($decoded, -32);
                $encrypted = substr($decoded, 16, -32);
                $expectedMac = hash_hmac('sha256', $iv.$encrypted, $key, true);

                if (! hash_equals($expectedMac, $mac)) {
                    return $ciphertext;
                }
            } else {
                $decoded = base64_decode($data, true);

                if ($decoded === false || strlen($decoded) <= 16) {
                    return $ciphertext;
                }

                $iv = substr($decoded, 0, 16);
                $encrypted = substr($decoded, 16);
            }
            
            $decrypted = openssl_decrypt($encrypted, self::$cipher, $key, OPENSSL_RAW_DATA, $iv);
            
            return $decrypted !== false ? $decrypted : $ciphertext;
        } catch (\Exception $e) {
            return $ciphertext;
        }
    }
    
    /**
     * Cek apakah string adalah base64
     */
    private static function isBase64Encoded($str)
    {
        if (!is_string($str)) return false;
        return base64_encode(base64_decode($str, true)) === $str;
    }
}
