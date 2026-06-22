<?php

namespace App\Utils;
use Exception;

class FileUpload
{
public static function handleUpload(array $file, string $filesystemUploadDir, array $options = []): array
    {
        $options = array_merge([
            'allowedExtensions' => ['jpg', 'jpeg', 'png', 'webp'],
            'maxSize' => 2 * 1024 * 1024, // 2MB
            'optimize' => true,
            'maxWidth' => 800,
            'maxHeight' => 800,
            'quality' => 80
        ], $options);

        try {
            self::checkUploadError($file['error']);
            self::checkFileSize($file['size'], $options['maxSize']);
            
            $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            self::checkFileExtension($extension, $options['allowedExtensions']);
            
            $mimeType = self::getMimeType($file['tmp_name']);
            self::checkMimeType($mimeType, $options['allowedExtensions']);

            $newFileNameBase = bin2hex(random_bytes(16));

            self::ensureDirectoryExists($filesystemUploadDir);

            if ($options['optimize']) {
                $newExtension = 'webp';
                $newFileName = $newFileNameBase . '.' . $newExtension;
                $destination = $filesystemUploadDir . '/' . $newFileName;
                
                self::optimizeImage(
                    $file['tmp_name'],
                    $destination,
                    $mimeType,
                    $options['maxWidth'],
                    $options['maxHeight'],
                    $options['quality']
                );
                
            } else {
                $newExtension = $extension;
                $newFileName = $newFileNameBase . '.' . $newExtension;
                $destination = $filesystemUploadDir . '/' . $newFileName;
                
                if (!move_uploaded_file($file['tmp_name'], $destination)) {
                    throw new Exception('Gagal memindahkan file yang di-upload.');
                }
            }
            
            return [
                'status' => 'success',
                'fileName' => $newFileName
            ];

        } catch (Exception $e) {
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }


    private static function optimizeImage(string $sourcePath, string $destinationPath, string $mimeType, int $maxWidth, int $maxHeight, int $quality): void
    {
        list($sourceWidth, $sourceHeight) = getimagesize($sourcePath);

        $widthRatio = $maxWidth / $sourceWidth;
        $heightRatio = $maxHeight / $sourceHeight;
        $ratio = min($widthRatio, $heightRatio);

        $targetWidth = ($ratio < 1) ? (int)($sourceWidth * $ratio) : $sourceWidth;
        $targetHeight = ($ratio < 1) ? (int)($sourceHeight * $ratio) : $sourceHeight;

        $sourceImage = match ($mimeType) {
            'image/jpeg' => imagecreatefromjpeg($sourcePath),
            'image/png' => imagecreatefrompng($sourcePath),
            'image/webp' => imagecreatefromwebp($sourcePath),
            default => throw new Exception('Tipe gambar tidak didukung untuk optimasi.')
        };

        $targetCanvas = imagecreatetruecolor($targetWidth, $targetHeight);
        
        if ($mimeType === 'image/png' || $mimeType === 'image/webp') {
            imagealphablending($targetCanvas, false);
            imagesavealpha($targetCanvas, true);
            $transparent = imagecolorallocatealpha($targetCanvas, 255, 255, 255, 127);
            imagefilledrectangle($targetCanvas, 0, 0, $targetWidth, $targetHeight, $transparent);
        }

        imagecopyresampled(
            $targetCanvas, $sourceImage,
            0, 0, 0, 0,
            $targetWidth, $targetHeight,
            $sourceWidth, $sourceHeight
        );

        if (!imagewebp($targetCanvas, $destinationPath, $quality)) {
             throw new Exception('Gagal menyimpan gambar yang dioptimasi.');
        }

        imagedestroy($sourceImage);
        imagedestroy($targetCanvas);
    }

    /**
     * @param string $fileRelativePath - Path relatif dari DB (e.g., 'products/123abcde.jpg')
     * @param string $filesystemBaseUploadDir - Path *absolut* ke folder /uploads (e.g., /var/www/html/public/uploads)
     * @return bool - True jika berhasil hapus, false jika gagal atau file tidak ada.
     */
    public static function deleteFile(string $fileRelativePath, string $filesystemBaseUploadDir): bool
    {
        try {
            $absolutePath = $filesystemBaseUploadDir . '/' . $fileRelativePath;

            // Sanitasi path
            $realBasePath = realpath($filesystemBaseUploadDir);
            $realFilePath = realpath($absolutePath);

            if ($realBasePath === false || $realFilePath === false) {
                return false;
            }

            if (strpos($realFilePath, $realBasePath) !== 0) {
                error_log("Path traversal detected: " . $absolutePath);
                return false;
            }

            if (file_exists($realFilePath) && is_writable($realFilePath)) {
                return unlink($realFilePath);
            }

            return false;
        
        } catch (\Exception $e) {
            error_log("Error deleting file: " . $e->getMessage());
            return false;
        }
    }


    private static function getMimeType(string $tmpName): string
    {
        if (!function_exists('finfo_open')) {
            throw new Exception('Finfo module tidak aktif.');
        }
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $tmpName);
        finfo_close($finfo);
        return $mimeType;
    }

    private static function checkMimeType(string $mimeType, array $allowedExtensions): void
    {
        $allowedMimeTypesMap = [
            'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png', 'webp' => 'image/webp'
        ];
        $validMimeTypes = array_intersect_key($allowedMimeTypesMap, array_flip($allowedExtensions));
        
        if (!in_array($mimeType, $validMimeTypes)) {
             throw new Exception("Tipe file tidak valid (MIME type mismatch). Dideteksi: $mimeType.");
        }
    }
    
    private static function ensureDirectoryExists(string $dir): void
    {
        if (!is_dir($dir)) {
            if (!mkdir($dir, 0755, true)) {
                throw new Exception("Gagal membuat direktori upload: " . $dir);
            }
        }
        if (!is_writable($dir)) {
            throw new Exception("Direktori upload tidak writable: " . $dir);
        }
    }
    /**
     * Memeriksa error code dari upload PHP.
     */
    private static function checkUploadError(int $errorCode): void
    {
        if ($errorCode !== UPLOAD_ERR_OK) {
            $message = 'Terjadi kesalahan saat upload. ';
            switch ($errorCode) {
                case UPLOAD_ERR_INI_SIZE:
                case UPLOAD_ERR_FORM_SIZE:
                    $message .= 'Ukuran file melebihi batas yang diizinkan.';
                    break;
                case UPLOAD_ERR_PARTIAL:
                    $message .= 'File hanya ter-upload sebagian.';
                    break;
                case UPLOAD_ERR_NO_FILE:
                    $message .= 'Tidak ada file yang di-upload.';
                    break;
                default:
                    $message .= 'Error tidak diketahui (Code: ' . $errorCode . ').';
                    break;
            }
            throw new \Exception($message);
        }
    }

    /**
     * Memvalidasi ukuran file.
     */
    private static function checkFileSize(int $fileSize, int $maxSize): void
    {
        if ($fileSize === 0) {
            throw new \Exception("File kosong.");
        }
        if ($fileSize > $maxSize) {
            $maxSizeMB = round($maxSize / 1024 / 1024, 1);
            throw new \Exception("Ukuran file melebihi batas (Maks: {$maxSizeMB} MB).");
        }
    }

    /**
     * Memvalidasi ekstensi file.
     */
    private static function checkFileExtension(string $extension, array $allowedExtensions): void
    {
        if (empty($extension) || !in_array($extension, $allowedExtensions)) {
            throw new \Exception('Tipe file tidak diizinkan. Hanya boleh: ' . implode(', ', $allowedExtensions));
        }
    }
}
?>