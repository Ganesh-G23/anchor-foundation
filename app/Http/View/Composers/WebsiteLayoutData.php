<?php

namespace App\Http\View\Composers;

use App\Services\WebsiteApiClient;

class WebsiteLayoutData
{
    public array $websiteSettings = [];
    public array $contactDetails = [];
    public array $downloadCategories = [];

    public function __construct(WebsiteApiClient $api)
    {
        try {
            $settings = $api->get('common/website-settings');
            $contact = $api->get('contactus/get');
            $categories = $api->get('common/download-category-list');

            $this->websiteSettings = is_array($settings['data'] ?? null) ? $settings['data'] : [];
            $this->contactDetails = is_array($contact['data'] ?? null) ? $contact['data'] : [];
            $this->downloadCategories = website_get_list($categories['data'] ?? []);
        } catch (\Throwable $e) {
            $this->websiteSettings = [];
            $this->contactDetails = [];
            $this->downloadCategories = [];
        }
    }

    public function toArray(): array
    {
        return [
            'websiteSettings' => $this->websiteSettings,
            'contactDetails' => $this->contactDetails,
            'downloadCategories' => $this->downloadCategories,
        ];
    }
}
