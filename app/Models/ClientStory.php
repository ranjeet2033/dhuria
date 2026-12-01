<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientStory extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function getMediaUrlAttribute(): ?string
    {
        if (!empty($this->media_path)) {
            if (str_starts_with($this->media_path, 'http://') || str_starts_with($this->media_path, 'https://')) {
                return $this->media_path;
            }
            return asset($this->media_path);
        }

        return $this->video_url ?: null;
    }

    public function getYoutubeIdAttribute(): ?string
    {
        $url = $this->video_url;
        if (empty($url)) {
            return null;
        }
        if (preg_match('~(?:youtube\.com/(?:watch\?v=|embed/|shorts/)|youtu\.be/)([a-zA-Z0-9_-]{11})~', $url, $m)) {
            return $m[1];
        }
        return null;
    }

    public function getThumbnailUrlAttribute(): string
    {
        if (!empty($this->thumbnail_path)) {
            if (str_starts_with($this->thumbnail_path, 'http://') || str_starts_with($this->thumbnail_path, 'https://')) {
                return $this->thumbnail_path;
            }
            return asset($this->thumbnail_path);
        }

        if ($this->type === 'photo' && !empty($this->media_path)) {
            return $this->media_url;
        }

        if ($this->youtube_id) {
            return "https://img.youtube.com/vi/{$this->youtube_id}/hqdefault.jpg";
        }

        return asset('images/enriched_nature_banner.jpg');
    }
}
