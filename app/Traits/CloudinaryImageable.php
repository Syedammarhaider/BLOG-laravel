<?php

namespace App\Traits;

use Cloudinary\Cloudinary;

trait CloudinaryImageable
{
    /**
     * Get the Cloudinary image URL with transformations
     */
    public function getImageUrlAttribute()
    {
        if (!$this->image) {
            return null;
        }

        // If it's already a Cloudinary URL, return it
        if (str_contains($this->image, 'cloudinary.com')) {
            return $this->image;
        }

        // If it's a local image, construct the full URL
        if (str_starts_with($this->image, 'img/')) {
            return asset($this->image);
        }

        // For backward compatibility, assume it's a local image filename
        return asset('img/' . $this->image);
    }

    /**
     * Get thumbnail version of the image
     */
    public function getThumbnailUrlAttribute()
    {
        if (!$this->image) {
            return null;
        }

        if (str_contains($this->image, 'cloudinary.com')) {
            // Extract public ID from Cloudinary URL
            $publicId = $this->extractPublicIdFromUrl($this->image);
            if ($publicId) {
                $cloudinary = new Cloudinary([
                    'cloud' => [
                        'cloud_name' => config('cloudinary.cloud_name'),
                        'api_key' => config('cloudinary.api_key'),
                        'api_secret' => config('cloudinary.api_secret'),
                    ]
                ]);

                return $cloudinary->image($publicId)->resize(
                    \Cloudinary\Transformation\Resize::thumbnail(300, 300, ['crop' => 'fill', 'gravity' => 'auto'])
                )->toUrl();
            }
        }

        // Fallback for local images
        return $this->image_url;
    }

    /**
     * Get medium version of the image
     */
    public function getMediumUrlAttribute()
    {
        if (!$this->image) {
            return null;
        }

        if (str_contains($this->image, 'cloudinary.com')) {
            $publicId = $this->extractPublicIdFromUrl($this->image);
            if ($publicId) {
                $cloudinary = new Cloudinary([
                    'cloud' => [
                        'cloud_name' => config('cloudinary.cloud_name'),
                        'api_key' => config('cloudinary.api_key'),
                        'api_secret' => config('cloudinary.api_secret'),
                    ]
                ]);

                return $cloudinary->image($publicId)->resize(
                    \Cloudinary\Transformation\Resize::thumbnail(600, 400, ['crop' => 'fit'])
                )->toUrl();
            }
        }

        return $this->image_url;
    }

    /**
     * Extract public ID from Cloudinary URL
     */
    private function extractPublicIdFromUrl($url)
    {
        // Pattern to match Cloudinary URL and extract public ID
        $pattern = '/\/v\d+\/(.+)\.\w+$/';
        if (preg_match($pattern, $url, $matches)) {
            return $matches[1];
        }
        return null;
    }

    /**
     * Upload image to Cloudinary and return the URL
     */
    public static function uploadToCloudinary($file, $folder = 'blog_images')
    {
        try {
            $cloudinary = new Cloudinary([
                'cloud' => [
                    'cloud_name' => config('cloudinary.cloud_name'),
                    'api_key' => config('cloudinary.api_key'),
                    'api_secret' => config('cloudinary.api_secret'),
                ]
            ]);

            $upload = $cloudinary->uploadApi()->upload(
                $file->getRealPath(),
                [
                    'folder' => $folder,
                    'resource_type' => 'auto',
                    'quality' => 'auto',
                    'format' => null,
                ]
            );

            return $upload['secure_url'];
        } catch (\Exception $e) {
            // Fallback to local storage if Cloudinary upload fails
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('img'), $filename);
            return 'img/' . $filename;
        }
    }

    /**
     * Delete image from Cloudinary
     */
    public function deleteFromCloudinary()
    {
        if (!$this->image || !str_contains($this->image, 'cloudinary.com')) {
            return false;
        }

        $publicId = $this->extractPublicIdFromUrl($this->image);
        if (!$publicId) {
            return false;
        }

        $cloudinary = new Cloudinary([
            'cloud' => [
                'cloud_name' => config('cloudinary.cloud_name'),
                'api_key' => config('cloudinary.api_key'),
                'api_secret' => config('cloudinary.api_secret'),
            ]
        ]);

        try {
            $cloudinary->uploadApi()->destroy($publicId);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }
}
