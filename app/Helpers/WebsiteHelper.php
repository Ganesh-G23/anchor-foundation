<?php

if (!function_exists('website_strip_html')) {
    function website_strip_html($html): string
    {
        if ($html === null || $html === '') {
            return '';
        }

        $text = preg_replace('/<[^>]*>/', ' ', (string) $html);
        $text = str_replace('&nbsp;', ' ', $text);
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim(preg_replace('/\s+/', ' ', $text) ?? '');
    }
}

if (!function_exists('website_normalize_storage_url')) {
    function website_normalize_storage_url($url): string
    {
        if (!is_string($url) || trim($url) === '') {
            return '';
        }

        $url = trim($url);
        $filesystemUrl = rtrim((string) config('filesystems.disks.public.url'), '/');
        $appUrl = rtrim((string) config('app.url'), '/');

        if ($appUrl !== '' && str_starts_with($url, $appUrl . '/storage')) {
            return $filesystemUrl . substr($url, strlen($appUrl . '/storage'));
        }

        return $url;
    }
}

if (!function_exists('website_pick_image')) {
    function website_pick_image(...$candidates): string
    {
        foreach ($candidates as $candidate) {
            if (is_string($candidate) && trim($candidate) !== '') {
                return website_normalize_storage_url(trim($candidate));
            }
        }

        return asset('images/comunity.jpg');
    }
}

if (!function_exists('website_excerpt')) {
    function website_excerpt($html, int $words = 11): string
    {
        $text = website_strip_html($html);
        $parts = preg_split('/\s+/', $text, -1, PREG_SPLIT_NO_EMPTY) ?: [];

        if (count($parts) > $words) {
            return implode(' ', array_slice($parts, 0, $words)) . '...';
        }

        return $text;
    }
}

if (!function_exists('website_cms')) {
    function website_cms($html): string
    {
        $html = trim((string) $html);
        if ($html === '') {
            return '';
        }

        if (strip_tags($html) !== $html) {
            return $html;
        }

        return '<p>' . e($html) . '</p>';
    }
}

if (!function_exists('website_html_paragraphs')) {
    function website_html_paragraphs($html): array
    {
        $html = trim((string) $html);
        if ($html === '') {
            return [];
        }

        if (preg_match_all('/<p\b[^>]*>.*?<\/p>/is', $html, $matches) && !empty($matches[0])) {
            return $matches[0];
        }

        return [website_cms($html)];
    }
}

if (!function_exists('website_get_list')) {
    function website_get_list($payload): array
    {
        if (!$payload) {
            return [];
        }

        if (is_array($payload) && array_is_list($payload)) {
            return $payload;
        }

        if (is_array($payload) && isset($payload['list']) && is_array($payload['list'])) {
            return $payload['list'];
        }

        if (is_array($payload) && isset($payload['data']) && is_array($payload['data']) && array_is_list($payload['data'])) {
            return $payload['data'];
        }

        return [];
    }
}

if (!function_exists('website_format_date')) {
    function website_format_date($value, bool $withTime = false): string
    {
        if (!$value) {
            return '';
        }

        try {
            $date = \Carbon\Carbon::parse($value);
        } catch (\Throwable $e) {
            return (string) $value;
        }

        return $withTime
            ? $date->format('M j, Y g:i A')
            : $date->format('M j, Y');
    }
}

if (!function_exists('website_format_long_date')) {
    function website_format_long_date($value): string
    {
        if (!$value) {
            return '';
        }

        try {
            return \Carbon\Carbon::parse($value)->format('j F Y');
        } catch (\Throwable $e) {
            return (string) $value;
        }
    }
}

if (!function_exists('website_format_meta_date')) {
    function website_format_meta_date($value): string
    {
        if (!$value) {
            return '';
        }

        try {
            return \Carbon\Carbon::parse($value)->format('F j, Y');
        } catch (\Throwable $e) {
            return (string) $value;
        }
    }
}

if (!function_exists('website_format_day_month')) {
    function website_format_day_month($value): array
    {
        if (!$value) {
            return ['day' => '', 'month' => ''];
        }

        try {
            $date = \Carbon\Carbon::parse($value);
        } catch (\Throwable $e) {
            return ['day' => '', 'month' => ''];
        }

        return [
            'day' => $date->format('d'),
            'month' => strtoupper($date->format('M')),
        ];
    }
}

if (!function_exists('website_format_time')) {
    function website_format_time($value): string
    {
        if (!$value) {
            return '';
        }

        try {
            if (preg_match('/^\d{1,2}:\d{2}(:\d{2})?$/', (string) $value)) {
                return \Carbon\Carbon::createFromFormat(strlen($value) > 5 ? 'H:i:s' : 'H:i', $value)->format('h:i A');
            }

            return \Carbon\Carbon::parse($value)->format('h:i A');
        } catch (\Throwable $e) {
            return (string) $value;
        }
    }
}

if (!function_exists('website_format_time_from_date')) {
    function website_format_time_from_date($value): string
    {
        if (!$value) {
            return '';
        }

        try {
            $date = \Carbon\Carbon::parse($value);
        } catch (\Throwable $e) {
            return '';
        }

        if ((int) $date->format('His') === 0) {
            return '';
        }

        return $date->format('h:i A');
    }
}

if (!function_exists('website_normalize_images')) {
    function website_normalize_images($list): array
    {
        if (!is_array($list)) {
            return [];
        }

        $images = [];
        foreach ($list as $item) {
            if (is_string($item) && trim($item) !== '') {
                $images[] = trim($item);
                continue;
            }
            if (is_array($item)) {
                $path = $item['file_path'] ?? $item['path'] ?? $item['url'] ?? $item['image_path'] ?? $item['image'] ?? '';
                if (is_string($path) && trim($path) !== '') {
                    $images[] = trim($path);
                }
            }
        }

        return $images;
    }
}

if (!function_exists('website_project_status')) {
    function website_project_status(array $item, string $fallback = 'Ongoing'): string
    {
        if ((int) ($item['is_completed'] ?? 0) === 1) {
            return 'Completed';
        }
        if ((int) ($item['is_closed'] ?? 0) === 1) {
            return 'Closed';
        }
        if (!empty($item['project_status'])) {
            return $item['project_status'];
        }

        return $fallback;
    }
}

if (!function_exists('website_youtube_id')) {
    function website_youtube_id($url): ?string
    {
        if (!$url) {
            return null;
        }

        if (preg_match('/^.*(youtu.be\/|v\/|u\/\w\/|embed\/|watch\?v=|&v=)([^#&?]*).*/', (string) $url, $match)) {
            return strlen($match[2] ?? '') === 11 ? $match[2] : null;
        }

        return null;
    }
}

if (!function_exists('website_cause_target_amount')) {
    function website_cause_target_amount(array $cause): float
    {
        $totalAmount = (float) ($cause['total_amount'] ?? 0);
        $amount = (float) ($cause['amount'] ?? 0);

        return $totalAmount > 0 ? $totalAmount : $amount;
    }
}

if (!function_exists('website_social_urls')) {
    function website_social_urls($websiteSettings, $contactDetails): array
    {
        $settings = is_array($websiteSettings) ? $websiteSettings : [];
        $contact = is_array($contactDetails) ? $contactDetails : [];

        return [
            'facebook' => $settings['facebook_url'] ?? $contact['facebook_url'] ?? '',
            'twitter' => $settings['twitter_url'] ?? $settings['x_url'] ?? $contact['twitter_url'] ?? '',
            'instagram' => $settings['instagram_url'] ?? $contact['instagram_url'] ?? '',
            'youtube' => $settings['youtube_url'] ?? $contact['youtube_url'] ?? '',
            'linkedin' => $settings['linkedin_url'] ?? $contact['linkedin_url'] ?? '',
        ];
    }
}
