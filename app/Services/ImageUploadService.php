<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class ImageUploadService
{
    private const UPLOAD_ENDPOINT = 'https://upload.imagekit.io/api/v1/files/upload';
    private const FILES_API_ENDPOINT = 'https://api.imagekit.io/v1/files';

    public function isImageKitConfigured(): bool
    {
        return trim((string) config('services.imagekit.private_key', '')) !== '';
    }

    /**
     * Upload an image to ImageKit when configured, or fall back to public local disk.
     */
    public function upload(UploadedFile $file, string $folder): string
    {
        $cleanFolder = trim($folder, '/');

        if (!$this->isImageKitConfigured()) {
            return $file->store($cleanFolder, 'public');
        }

        $privateKey = (string) config('services.imagekit.private_key');
        $baseFolder = trim((string) config('services.imagekit.folder', ''), '/');
        $targetFolder = $baseFolder !== ''
            ? "/{$baseFolder}/{$cleanFolder}"
            : "/{$cleanFolder}";

        $contents = file_get_contents($file->getRealPath());
        if ($contents === false) {
            throw new RuntimeException('Unable to read uploaded image file.');
        }

        $ext = strtolower($file->extension() ?: pathinfo($file->getClientOriginalName(), PATHINFO_EXTENSION) ?: 'jpg');
        $rawBase = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $slugBase = Str::slug($rawBase) ?: 'image';
        $safeFileName = Str::limit($slugBase, 80, '') . '.' . $ext;

        $response = Http::withBasicAuth($privateKey, '')
            ->timeout(30)
            ->attach('file', $contents, $safeFileName)
            ->post(self::UPLOAD_ENDPOINT, [
                'fileName' => $safeFileName,
                'folder' => $targetFolder,
                'useUniqueFileName' => 'true',
            ]);

        if (!$response->successful()) {
            $message = $response->json('message') ?: $response->body() ?: 'Unknown ImageKit API error.';
            throw new RuntimeException("ImageKit upload failed: {$message}");
        }

        $url = (string) $response->json('url', '');
        if ($url === '') {
            throw new RuntimeException('ImageKit upload succeeded but returned no URL.');
        }

        return $url;
    }

    /**
     * Resolve a stored image path or URL to a browser-usable src string.
     */
    public static function resolveUrl(?string $pathOrUrl): ?string
    {
        if (!$pathOrUrl) {
            return null;
        }

        if (Str::startsWith($pathOrUrl, ['http://', 'https://', '/'])) {
            return $pathOrUrl;
        }

        return '/storage/' . ltrim($pathOrUrl, '/');
    }

    /**
     * Delete a stored image from ImageKit (best-effort) or local public disk.
     */
    public function delete(?string $pathOrUrl): void
    {
        if (!$pathOrUrl) {
            return;
        }

        if (Str::startsWith($pathOrUrl, ['http://', 'https://'])) {
            $this->deleteFromImageKit($pathOrUrl);
            return;
        }

        Storage::disk('public')->delete($pathOrUrl);
    }

    private function deleteFromImageKit(string $url): void
    {
        if (!$this->isImageKitConfigured()) {
            return;
        }

        $endpoint = rtrim((string) config('services.imagekit.url_endpoint', ''), '/');
        $isImageKitUrl = str_contains($url, 'ik.imagekit.io')
            || ($endpoint !== '' && Str::startsWith($url, $endpoint));

        if (!$isImageKitUrl) {
            return;
        }

        try {
            $parsedPath = (string) parse_url($url, PHP_URL_PATH);
            $filename = basename($parsedPath);
            if ($filename === '' || $filename === '/') {
                return;
            }

            $privateKey = (string) config('services.imagekit.private_key');
            $searchResponse = Http::withBasicAuth($privateKey, '')
                ->timeout(10)
                ->get(self::FILES_API_ENDPOINT, [
                    'name' => $filename,
                    'limit' => 5,
                ]);

            if (!$searchResponse->successful()) {
                return;
            }

            $files = $searchResponse->json();
            if (!is_array($files)) {
                return;
            }

            foreach ($files as $file) {
                if (!empty($file['fileId']) && (($file['url'] ?? null) === $url || str_ends_with($parsedPath, (string) ($file['filePath'] ?? '')))) {
                    Http::withBasicAuth($privateKey, '')
                        ->timeout(10)
                        ->delete(self::FILES_API_ENDPOINT . '/' . $file['fileId']);
                    break;
                }
            }
        } catch (Throwable) {
            // Best-effort cleanup; never block article or setting updates/deletions.
        }
    }
}
