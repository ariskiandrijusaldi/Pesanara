<?php

namespace App\Services;

use Cloudinary\Cloudinary;
use Illuminate\Http\UploadedFile;

class CloudinaryUploader
{
    public static function enabled(): bool
    {
        return filled(config('services.cloudinary.cloud_name'))
            && filled(config('services.cloudinary.api_key'))
            && filled(config('services.cloudinary.api_secret'));
    }

    private function client(): Cloudinary
    {
        return new Cloudinary([
            'cloud' => [
                'cloud_name' => config('services.cloudinary.cloud_name'),
                'api_key'    => config('services.cloudinary.api_key'),
                'api_secret' => config('services.cloudinary.api_secret'),
            ],
            'url' => ['secure' => true],
        ]);
    }

    public function upload(UploadedFile $file, string $publicId): string
    {
        $result = $this->client()->uploadApi()->upload($file->getRealPath(), [
            'folder'        => 'menus',
            'public_id'     => $publicId,
            'resource_type' => 'image',
        ]);

        return $result['secure_url'];
    }

    public function deleteByUrl(string $url): void
    {
        // Ambil public_id (termasuk folder) dari URL Cloudinary.
        if (! preg_match('#/upload/(?:v\d+/)?(.+)\.[a-z0-9]+$#i', $url, $m)) {
            return;
        }

        $this->client()->uploadApi()->destroy($m[1]);
    }
}