<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Usamamuneerchaudhary\Commentify\Traits\Commentable;
use App\Traits\CloudinaryImageable;

class Post extends Model
{
    use Commentable, CloudinaryImageable;

    protected $fillable = [
        'post_title',
        'description',
        'image',
        'user_name',
        'user_id',
    ];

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
}
