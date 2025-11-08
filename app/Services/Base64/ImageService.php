<?php

namespace App\Services\Base64;

use Illuminate\Http\UploadedFile;

class ImageService
{

    public function convertBase64ToFile(string $base64File, string $pattern = '/^data:(.*?);base64,(.*)$/'): DecodedFile
    {
        // Validate and decode base64
        if (!preg_match($pattern, $base64File, $matches)) {
            throw new \Exception('Invalid base64 format. Expected format: data:[type]/[subtype];base64,[data]');
        }

        // match 1: image/png (full MIME type)
        // match 2: base64 data
        $fullMimeType = $matches[1]; // e.g., "image/png", "application/pdf", "text/plain"
        $base64Data = $matches[2];   // base64 encoded data
        
        // Split MIME type into main and sub parts
        $mimeParts = explode('/', $fullMimeType);
        $mainType = $mimeParts[0] ?? 'unknown'; // e.g., "image", "application", "text"
        $subType = $mimeParts[1] ?? 'unknown';  // e.g., "png", "pdf", "plain"
        
        $fileData = base64_decode($base64Data);

        if ($fileData === false) {
            throw new \Exception('Invalid base64 data - could not decode');
        }

        return new DecodedFile($fileData, $fullMimeType, $mainType, $subType);
    }

    /**
     * Convert base64 image to file and save to storage.
     *
     * @param string $base64Image
     * @param string $directory
     * @return array
     */
    public function saveBase64Image(string $base64Image, string $directory = 'products'): array
    {
        // Validate and decode base64
        if (!preg_match('/^data:image\/(\w+);base64,/', $base64Image, $matches)) {
            throw new \Exception('Invalid base64 image format. Expected format: data:image/[type];base64,[data]');
        }

        $imageExtension = $matches[1];
        $base64Image = substr($base64Image, strpos($base64Image, ',') + 1);
        $imageData = base64_decode($base64Image);

        if ($imageData === false) {
            throw new \Exception('Invalid base64 image data - could not decode');
        }

        // Save image
        $fileName = time() . '_' . uniqid() . '.' . $imageExtension;
        $destinationPath = storage_path("app/public/{$directory}");

        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        file_put_contents($destinationPath . '/' . $fileName, $imageData);

        return [
            'success' => true,
            'url' => url("/storage/{$directory}/" . $fileName),
            'path' => "{$directory}/" . $fileName,
            'extension' => $imageExtension
        ];
    }

    /**
     * Save decoded file data to storage.
     *
     * @param string $fileData
     * @param string $extension
     * @param string $directory
     * @return array
     */
    public function saveFileToStorage(string $fileData, string $extension, string $directory = 'uploads'): array
    {
        $fileName = time() . '_' . uniqid() . '.' . $extension;
        $destinationPath = storage_path("app/public/{$directory}");

        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        file_put_contents($destinationPath . '/' . $fileName, $fileData);

        return [
            'success' => true,
            'url' => url("/storage/{$directory}/" . $fileName),
            'path' => "{$directory}/" . $fileName,
            'filename' => $fileName
        ];
    }

    /**
     * Delete image file from storage.
     *
     * @param string $imageUrl
     * @param string $directory
     * @return bool
     */
    public function deleteImage(string $imageUrl, string $directory = 'products'): bool
    {
        try {
            // Extract filename from URL
            $urlParts = parse_url($imageUrl);
            $path = $urlParts['path'] ?? '';
            
            // Remove /storage/ prefix from path
            $relativePath = str_replace('/storage/', '', $path);
            
            $filePath = storage_path('app/public/' . $relativePath);
            
            if (file_exists($filePath)) {
                return unlink($filePath);
            }
            
            return false;
        } catch (\Exception $e) {
            // Log error if needed
            return false;
        }
    }

    /**
     * Convert DecodedFile to UploadedFile for validation purposes.
     *
     * @param DecodedFile $decodedFile
     * @return UploadedFile
     */
    public function convertToUploadedFile(DecodedFile $decodedFile): UploadedFile
    {
        // Create a temporary file
        $tempFile = tempnam(sys_get_temp_dir(), 'validation_');
        file_put_contents($tempFile, $decodedFile->getData());

        // Create UploadedFile instance
        $originalName = 'file.' . $decodedFile->getExtension();
        $mimeType = $decodedFile->getMimeType();

        return new UploadedFile(
            $tempFile,
            $originalName,
            $mimeType,
            null,
            true,
        );
    }
}
