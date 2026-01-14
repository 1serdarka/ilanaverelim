<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class ImageHelper
{
    /**
     * Logo için optimize edilmiş görsel kaydet
     * Max: 400x400, Quality: 80
     */
    public static function storeLogo(UploadedFile $file, string $directory = 'listings/logos'): string
    {
        return self::storeAndResize($file, $directory, 400, 400, 80);
    }

    /**
     * Kapak fotoğrafı için optimize edilmiş görsel kaydet
     * Max: 1200x800, Quality: 85
     */
    public static function storeCover(UploadedFile $file, string $directory = 'listings/covers'): string
    {
        return self::storeAndResize($file, $directory, 1200, 800, 85);
    }

    /**
     * Galeri fotoğrafı için optimize edilmiş görsel kaydet
     * Max: 1000x1000, Quality: 85
     */
    public static function storeGallery(UploadedFile $file, string $directory = 'listings/gallery'): string
    {
        return self::storeAndResize($file, $directory, 1000, 1000, 85);
    }

    /**
     * Thumbnail oluştur ve kaydet
     * Max: 300x300, Quality: 75
     */
    public static function storeThumbnail(UploadedFile $file, string $directory = 'listings/thumbnails'): string
    {
        return self::storeAndResize($file, $directory, 300, 300, 75);
    }

    /**
     * Görseli resize edip kaydet
     */
    protected static function storeAndResize(
        UploadedFile $file,
        string $directory,
        int $maxWidth,
        int $maxHeight,
        int $quality = 85
    ): string {
        // Önce dosyayı geçici olarak kaydet
        $path = $file->store('temp', 'public');
        $fullPath = storage_path('app/public/' . $path);

        try {
            // PHP GD kullanarak resize işlemi
            $imageInfo = getimagesize($fullPath);
            
            if (!$imageInfo) {
                // Desteklenmeyen format, orijinal dosyayı kullan
                $newPath = $file->store($directory, 'public');
                Storage::disk('public')->delete($path);
                return $newPath;
            }

            $originalWidth = $imageInfo[0];
            $originalHeight = $imageInfo[1];
            $mimeType = $imageInfo['mime'];

            // Yeni boyutları hesapla (aspect ratio korunarak)
            $ratio = min($maxWidth / $originalWidth, $maxHeight / $originalHeight);
            $newWidth = (int)($originalWidth * $ratio);
            $newHeight = (int)($originalHeight * $ratio);

            // Eğer orijinal boyut daha küçükse resize yapma
            if ($newWidth >= $originalWidth && $newHeight >= $originalHeight) {
                $newWidth = $originalWidth;
                $newHeight = $originalHeight;
            }

            // Kaynak görseli yükle
            switch ($mimeType) {
                case 'image/jpeg':
                    $sourceImage = imagecreatefromjpeg($fullPath);
                    break;
                case 'image/png':
                    $sourceImage = imagecreatefrompng($fullPath);
                    break;
                case 'image/gif':
                    $sourceImage = imagecreatefromgif($fullPath);
                    break;
                case 'image/webp':
                    $sourceImage = imagecreatefromwebp($fullPath);
                    break;
                default:
                    // Desteklenmeyen format
                    $newPath = $file->store($directory, 'public');
                    Storage::disk('public')->delete($path);
                    return $newPath;
            }

            if (!$sourceImage) {
                // Hata durumunda orijinal dosyayı kullan
                $newPath = $file->store($directory, 'public');
                Storage::disk('public')->delete($path);
                return $newPath;
            }

            // Yeni görsel oluştur
            $newImage = imagecreatetruecolor($newWidth, $newHeight);

            // PNG ve GIF için şeffaflık desteği
            if ($mimeType === 'image/png' || $mimeType === 'image/gif') {
                imagealphablending($newImage, false);
                imagesavealpha($newImage, true);
                $transparent = imagecolorallocatealpha($newImage, 255, 255, 255, 127);
                imagefill($newImage, 0, 0, $transparent);
            }

            // Resize işlemi
            imagecopyresampled(
                $newImage,
                $sourceImage,
                0, 0, 0, 0,
                $newWidth,
                $newHeight,
                $originalWidth,
                $originalHeight
            );

            // Yeni dosya adı
            $filename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME) . '_' . time() . '.jpg';
            $newPath = $directory . '/' . $filename;
            $savePath = storage_path('app/public/' . $newPath);

            // Dizin yoksa oluştur
            $dir = dirname($savePath);
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }

            // JPEG olarak kaydet (küçük dosya boyutu için)
            imagejpeg($newImage, $savePath, $quality);

            // Bellek temizliği
            imagedestroy($sourceImage);
            imagedestroy($newImage);

            // Geçici dosyayı sil
            Storage::disk('public')->delete($path);

            return $newPath;

        } catch (\Exception $e) {
            // Hata durumunda orijinal dosyayı kullan
            $newPath = $file->store($directory, 'public');
            Storage::disk('public')->delete($path);
            return $newPath;
        }
    }

    /**
     * Eski görseli sil
     */
    public static function deleteImage(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    /**
     * Thumbnail URL'i oluştur (eğer thumbnail varsa onu, yoksa orijinali döndür)
     */
    public static function getThumbnailUrl(?string $imagePath, int $width = 300, int $height = 300): ?string
    {
        if (!$imagePath) {
            return null;
        }

        // Thumbnail dizinini kontrol et
        $thumbnailPath = str_replace(['listings/covers', 'listings/logos', 'listings/gallery'], 'listings/thumbnails', $imagePath);
        
        if (Storage::disk('public')->exists($thumbnailPath)) {
            return asset('storage/' . $thumbnailPath);
        }

        return asset('storage/' . $imagePath);
    }
}
