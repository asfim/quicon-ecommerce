<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomepageSetting extends Model
{
    protected $primaryKey = 'key';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['key', 'value'];

    protected function casts(): array
    {
        return [
            'value' => 'array',
        ];
    }

    /**
     * Get a setting value by key, with optional default.
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        $setting = static::find($key);

        return $setting ? $setting->value : $default;
    }

    /**
     * Set (upsert) a setting value by key.
     */
    public static function set(string $key, mixed $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
    }

    /**
     * Resolve storefront branding, dynamic header logo, favicon, and contact details.
     *
     * @return array{
     *     company_name: string,
     *     site_name: string,
     *     logo_path: ?string,
     *     logo_url: ?string,
     *     has_custom_logo: bool,
     *     favicon_url: string,
     *     phone: ?string,
     *     email: ?string,
     *     address: ?string,
     *     whatsapp: ?string,
     *     google_map: ?string,
     *     announcement_1: string,
     *     announcement_2: string,
     *     announcement_3: string,
     *     announcement_cta: string,
     *     socials: array<string, string>
     * }
     */
    public static function branding(): array
    {
        $settings = static::get('company_settings', []);
        if (! is_array($settings)) {
            $settings = [];
        }

        $siteName = trim((string) ($settings['site_name'] ?? ''));
        if ($siteName === '') {
            $siteName = 'QuiconBD';
        }

        $companyName = trim((string) ($settings['name'] ?? ''));
        if ($companyName === '') {
            $companyName = $siteName;
        }

        $rawLogo = trim((string) ($settings['logo'] ?? ''));
        $logoUrl = null;
        $hasCustomLogo = false;
        if ($rawLogo !== '') {
            $logoUrl = str_starts_with($rawLogo, 'http://') || str_starts_with($rawLogo, 'https://') || str_starts_with($rawLogo, '/')
                ? $rawLogo
                : asset('storage/'.ltrim($rawLogo, '/'));
            $hasCustomLogo = true;
        }

        $rawFavicon = trim((string) ($settings['favicon'] ?? ''));
        $faviconUrl = $rawFavicon !== ''
            ? (str_starts_with($rawFavicon, 'http://') || str_starts_with($rawFavicon, 'https://') || str_starts_with($rawFavicon, '/')
                ? $rawFavicon
                : asset('storage/'.ltrim($rawFavicon, '/')))
            : asset('frontend/images/quiconbd-favicon.svg');

        $socials = [];
        foreach (['facebook', 'instagram', 'youtube', 'twitter', 'pinterest', 'linkedin'] as $network) {
            $url = trim((string) ($settings[$network] ?? ''));
            if ($url !== '') {
                $socials[$network] = $url;
            }
        }

        return [
            'company_name' => $companyName,
            'site_name' => $siteName,
            'logo_path' => $rawLogo !== '' ? $rawLogo : null,
            'logo_url' => $logoUrl,
            'has_custom_logo' => $hasCustomLogo,
            'favicon_url' => $faviconUrl,
            'phone' => trim((string) ($settings['phone'] ?? '')) ?: null,
            'email' => trim((string) ($settings['email'] ?? '')) ?: null,
            'address' => trim((string) ($settings['address'] ?? '')) ?: null,
            'whatsapp' => trim((string) ($settings['whatsapp'] ?? '')) ?: null,
            'google_map' => trim((string) ($settings['google_map'] ?? '')) ?: null,
            'announcement_1' => trim((string) ($settings['announcement_1'] ?? '')) ?: 'Cash On Delivery',
            'announcement_2' => trim((string) ($settings['announcement_2'] ?? '')) ?: 'Cloud-Soft Comfort',
            'announcement_3' => trim((string) ($settings['announcement_3'] ?? '')) ?: 'Easy Size Exchange',
            'announcement_cta' => trim((string) ($settings['announcement_cta'] ?? '')) ?: 'Need Help?',
            'socials' => $socials,
        ];
    }
}
