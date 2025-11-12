<?php

if (! function_exists('videoThumbnail')) {
    /**
     * Return a thumbnail URL for YouTube, Vimeo or a fallback placeholder.
     *
     * @param  string|null  $url
     * @return string
     */
    function videoThumbnail(?string $url): string
    {
        if (! $url) {
            return asset('images/video-placeholder.jpg');
        }

        // ---- YouTube -------------------------------------------------
        if (preg_match(
            '/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i',
            $url,
            $m
        )) {
            return "https://img.youtube.com/vi/{$m[1]}/maxresdefault.jpg";
        }

        // ---- Vimeo ---------------------------------------------------
        if (preg_match('/vimeo\.com\/(\d+)/i', $url, $m)) {
            $videoId = $m[1];

            // optional: cache for a day so we don’t hit Vimeo on every request
            $cacheKey = "vimeo_thumb_{$videoId}";
            return \Illuminate\Support\Facades\Cache::remember(
                $cacheKey,
                now()->addDay(),
                function () use ($videoId) {
                    $data = @unserialize(file_get_contents("https://vimeo.com/api/v2/video/{$videoId}.php"));
                    return $data[0]['thumbnail_large'] ?? asset('images/video-placeholder.jpg');
                }
            );
        }

        // ---- Fallback ------------------------------------------------
        return asset('images/video-placeholder.jpg');
    }
}
