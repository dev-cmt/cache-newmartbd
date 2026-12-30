<?php

if (!function_exists('apiCall')) {
    function apiCall(string $endpoint, string $method = 'GET', array $data = [])
    {
        $url = rtrim(env('IMS_APP_BASE_URL'), '/') . '/' . ltrim($endpoint, '/');

        // dd($data);

        $methodUpper = strtoupper($method);

        if ($methodUpper === 'GET' && !empty($data)) {
            $queryString = http_build_query($data);
            $url .= (strpos($url, '?') === false ? '?' : '&') . $queryString;
        }

        $curl = curl_init();
        $opts = [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_CUSTOMREQUEST  => $methodUpper,
            CURLOPT_HTTPHEADER     => ['Accept: application/json', 'Content-Type: application/json'],
        ];

        if ($methodUpper !== 'GET' && !empty($data)) {
            $opts[CURLOPT_POSTFIELDS] = json_encode($data);
        }

        curl_setopt_array($curl, $opts);
        $res = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        // dd($res, $err);

        if ($err) {
            \Illuminate\Support\Facades\Log::error("Api call error [$method $url]: $err");
            return null;
        }

        return json_decode($res, true);
    }
}

if (!function_exists('img_cache_url')) {
    /**
     * Return a locally cached, resized WebP/JPEG URL via AppApiService (static file in public/img-cache/).
     */
    function img_cache_url(?string $url, int $width = 480, string $ext = 'webp'): string
    {
        static $apiService = null;

        if (!$url) {
            return asset('frontEnd/images/no_image.png');
        }

        $trimmed = trim($url);
        if ($trimmed === '') {
            return asset('frontEnd/images/no_image.png');
        }

        $pathOnly = strtolower((string) parse_url($trimmed, PHP_URL_PATH));
        if (preg_match('/\.(gif|svg)$/i', $pathOnly)) {
            return asset($trimmed);
        }

        // Keep small local theme assets (icons, fallback no_image.png) direct
        if (!preg_match('#^https?://#i', $trimmed) && strpos(ltrim($trimmed, '/'), 'frontEnd/') === 0) {
            return asset($trimmed);
        }

        if ($apiService === null) {
            $apiService = new \App\Services\AppApiService();
        }

        $urls = $apiService->getCachedImageUrls($trimmed, [$width], $ext);
        return $urls[$width] ?? asset($trimmed);
    }
}

if (!function_exists('img_attrs')) {
    /**
     * Build src, srcset, sizes, width, height, loading, decoding, and fetchpriority attributes.
     */
    function img_attrs(?string $url, array $options = []): \Illuminate\Support\HtmlString
    {
        static $apiService = null;

        $widths        = $options['widths'] ?? [240, 360, 480, 720];
        $defaultWidth  = (int) ($options['default'] ?? 480);
        $sizes         = $options['sizes'] ?? '(max-width: 767px) 48vw, 180px';
        $htmlWidth     = $options['width'] ?? 400;
        $htmlHeight    = $options['height'] ?? 400;
        $loading       = $options['loading'] ?? 'lazy';
        $decoding      = $options['decoding'] ?? 'async';
        $fetchPriority = $options['fetchpriority'] ?? null;
        $ext           = $options['ext'] ?? 'webp';

        $fallbackSrc = asset('frontEnd/images/no_image.png');
        $trimmed     = $url ? trim($url) : '';
        $isOptimizable = $trimmed !== ''
            && !preg_match('/\.(gif|svg)$/i', (string) parse_url($trimmed, PHP_URL_PATH))
            && (preg_match('#^https?://#i', $trimmed) || strpos(ltrim($trimmed, '/'), 'frontEnd/') !== 0);

        if (!$isOptimizable) {
            $src   = $trimmed !== '' ? asset($trimmed) : $fallbackSrc;
            $attrs = [
                'src="' . e($src) . '"',
                'width="' . (int) $htmlWidth . '"',
                'height="' . (int) $htmlHeight . '"',
                'loading="' . e($loading) . '"',
                'decoding="' . e($decoding) . '"',
            ];
            if ($fetchPriority) {
                $attrs[] = 'fetchpriority="' . e($fetchPriority) . '"';
            }
            return new \Illuminate\Support\HtmlString(implode(' ', $attrs));
        }

        if ($apiService === null) {
            $apiService = new \App\Services\AppApiService();
        }

        $allWidths = array_values(array_unique(array_merge($widths, [$defaultWidth])));
        $urlMap    = $apiService->getCachedImageUrls($trimmed, $allWidths, $ext);

        $src    = $urlMap[$defaultWidth] ?? $trimmed;
        $srcset = [];
        foreach ($widths as $w) {
            $w = (int) $w;
            $srcset[] = ($urlMap[$w] ?? $trimmed) . " {$w}w";
        }

        $attrs = [
            'src="' . e($src) . '"',
            'srcset="' . e(implode(', ', $srcset)) . '"',
            'sizes="' . e($sizes) . '"',
            'width="' . (int) $htmlWidth . '"',
            'height="' . (int) $htmlHeight . '"',
            'loading="' . e($loading) . '"',
            'decoding="' . e($decoding) . '"',
        ];

        if ($fetchPriority) {
            $attrs[] = 'fetchpriority="' . e($fetchPriority) . '"';
        }

        return new \Illuminate\Support\HtmlString(implode(' ', $attrs));
    }
}
