<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\HomepageSetting;
use App\Models\NewsletterSubscriber;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class HomepageSettingController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:manage-homepage-settings,admin'),
        ];
    }

    /**
     * Section definitions: key => max images
     *
     * @var array<string, int>
     */
    private array $sections = [
        'hero_banners' => 20,
        'best_selling_banners' => 3,
        'discounted_products_banner' => 1,
    ];

    /**
     * Default Hero section text & CTA configuration.
     *
     * @return array<string, string>
     */
    public static function defaultHeroConfig(): array
    {
        return [
            'badge_text' => 'New Collection '.date('Y').' · Women\'s Footwear',
            'title_line_1' => 'Walk In',
            'title_line_2' => 'Effortless Grace.',
            'subtitle' => 'Modern women\'s flats, sculpted heels, and everyday dress shoes crafted with cloud-soft memory foam insoles. Timeless poise from morning errands to evening celebrations.',
            'primary_btn_text' => 'Shop Collection',
            'primary_btn_url' => '/shop',
            'secondary_btn_text' => 'Explore Categories',
            'secondary_btn_url' => '#shop',
            'featured_tag' => 'Signature Edit',
            'spec_tag' => 'Cloud-Soft Memory Foam · EU 36–41',
            'trust_1_title' => 'Cloud-Soft',
            'trust_1_sub' => 'Memory Foam Sole',
            'trust_2_title' => 'Fast COD',
            'trust_2_sub' => 'Nationwide Delivery',
            'trust_3_title' => 'EU 36–41',
            'trust_3_sub' => 'Easy Size Exchange',
        ];
    }

    /**
     * Merged Hero configuration from DB with sensible defaults.
     *
     * @return array<string, string>
     */
    public static function heroConfig(): array
    {
        $saved = HomepageSetting::get('hero_config', []);
        if (! is_array($saved)) {
            $saved = [];
        }

        return array_merge(self::defaultHeroConfig(), array_filter($saved, fn ($v) => $v !== null && $v !== ''));
    }

    /**
     * Icons selectable for the "QuiconBD Standard" feature rows: key => SVG path.
     *
     * @var array<string, string>
     */
    public const STANDARD_ICONS = [
        'sparkle' => 'M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z',
        'shield' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
        'truck' => 'M3 6h11v10H3V6zm11 4h4l3 3v3h-7v-6zM7 19a2 2 0 100-4 2 2 0 000 4zm10 0a2 2 0 100-4 2 2 0 000 4z',
        'refresh' => 'M4 4v5h5M20 20v-5h-5M5.5 15a7 7 0 0012 2.5M18.5 9a7 7 0 00-12-2.5',
        'heart' => 'M12 20s-7.5-4.6-9-9.2C2 7.6 4.2 5 7.2 5c2 0 3.6 1.1 4.8 2.8C13.2 6.1 14.8 5 16.8 5c3 0 5.2 2.6 4.2 5.8C19.5 15.4 12 20 12 20z',
        'star' => 'M12 4l2.4 5 5.6.7-4.1 3.8 1.1 5.5-5-2.8-5 2.8 1.1-5.5L4 9.7 9.6 9 12 4z',
    ];

    /**
     * Default "QuiconBD Standard" homepage section content.
     *
     * @return array<string, mixed>
     */
    public static function defaultStandardConfig(): array
    {
        return [
            'is_enabled' => true,
            'eyebrow' => 'The QuiconBD Standard',
            'title' => 'Sculpted elegance meets',
            'title_accent' => 'cloud-soft comfort.',
            'lead' => 'Every pair is shaped to look graceful and feel easy, from the first step of the morning to the last dance of the night.',
            'image' => null,
            'button_text' => 'Shop the collection',
            'button_url' => '/shop',
            'note' => 'Cash on delivery · Easy size exchange',
            'features' => [
                ['icon' => 'sparkle', 'title' => 'Multi-Layer Memory Foam', 'text' => 'Plush impact-absorbing footbeds cushion every step through long workdays and festive nights.'],
                ['icon' => 'shield', 'title' => 'Precision EU 36–41 Fit', 'text' => 'Contoured toe boxes, anti-slip outsoles and gentle heel linings crafted to prevent blisters.'],
            ],
        ];
    }

    /**
     * Saved "QuiconBD Standard" content over the defaults. A field the admin left blank stays blank
     * (and is hidden on the storefront) instead of falling back to the default text.
     *
     * @return array<string, mixed>
     */
    public static function standardConfig(): array
    {
        $saved = HomepageSetting::get('standard_config', []);

        return array_merge(self::defaultStandardConfig(), is_array($saved) ? $saved : []);
    }

    private function updateStandardConfig(Request $request): RedirectResponse
    {
        // Textareas submit CRLF, which would count each line break twice against max:300.
        if (is_string($request->input('lead'))) {
            $request->merge(['lead' => str_replace("\r\n", "\n", $request->input('lead'))]);
        }

        $validated = $request->validate([
            'eyebrow' => 'nullable|string|max:60',
            'title' => 'required|string|max:90',
            'title_accent' => 'nullable|string|max:60',
            'lead' => 'nullable|string|max:300',
            'image' => 'nullable|image|max:10240',
            'remove_image' => 'nullable|boolean',
            'button_text' => 'nullable|string|max:40',
            'button_url' => ['nullable', 'string', 'max:255', 'regex:~^(/(?![/\\\\])|#|https?://)~i'],
            'note' => 'nullable|string|max:90',
            'features' => 'nullable|array|max:4',
            'features.*.icon' => ['nullable', Rule::in(array_keys(self::STANDARD_ICONS))],
            'features.*.title' => 'nullable|string|max:60',
            'features.*.text' => 'nullable|string|max:180',
        ], [
            'button_url.regex' => 'The button link must start with /, # or http(s)://.',
        ]);

        $image = self::standardConfig()['image'];

        if ($request->hasFile('image') || $request->boolean('remove_image')) {
            if ($image) {
                Storage::disk('public')->delete($image);
            }
            $image = $request->hasFile('image')
                ? $request->file('image')->store('homepage/standard', 'public')
                : null;
        }

        $features = collect($validated['features'] ?? [])
            ->filter(fn (array $feature): bool => ! empty($feature['title']))
            ->map(fn (array $feature): array => [
                'icon' => $feature['icon'] ?? 'sparkle',
                'title' => $feature['title'],
                'text' => $feature['text'] ?? null,
            ])
            ->values()
            ->all();

        unset($validated['remove_image']);

        // Every key is written, so a blank field is not refilled from the defaults.
        $blank = array_fill_keys(array_keys(self::defaultStandardConfig()), null);

        HomepageSetting::set('standard_config', array_merge($blank, $validated, [
            'features' => $features,
            'image' => $image,
            'is_enabled' => $request->boolean('is_enabled'),
        ]));
        ActivityLog::log('homepage_updated', 'Updated the QuiconBD Standard homepage section');

        return redirect()
            ->route('admin.settings.homepage', ['tab' => 'standard_config'])
            ->with('success', 'The QuiconBD Standard section updated successfully.');
    }

    /**
     * Default "Private Invitations" newsletter section content.
     *
     * @return array<string, mixed>
     */
    public static function defaultNewsletterConfig(): array
    {
        return [
            'is_enabled' => true,
            'eyebrow' => 'Private Invitations',
            'title' => 'Join The QuiconBD Style Club',
            'subtitle' => 'Subscribe for early access to new women\'s footwear drops, styling notes, and exclusive member-only privileges.',
            'placeholder' => 'Enter your email address',
            'button_text' => 'Subscribe',
            'success_message' => 'Welcome to the QuiconBD Style Club!',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function newsletterConfig(): array
    {
        $saved = HomepageSetting::get('newsletter_config', []);

        return array_merge(self::defaultNewsletterConfig(), is_array($saved) ? $saved : []);
    }

    private function updateNewsletterConfig(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'eyebrow' => 'nullable|string|max:60',
            'title' => 'required|string|max:90',
            'subtitle' => 'nullable|string|max:250',
            'placeholder' => 'nullable|string|max:60',
            'button_text' => 'required|string|max:30',
            'success_message' => 'nullable|string|max:150',
        ]);

        $blank = array_fill_keys(array_keys(self::defaultNewsletterConfig()), null);

        HomepageSetting::set('newsletter_config', array_merge($blank, $validated, [
            'is_enabled' => $request->boolean('is_enabled'),
        ]));
        ActivityLog::log('homepage_updated', 'Updated the newsletter homepage section');

        return redirect()
            ->route('admin.settings.homepage', ['tab' => 'newsletter_config'])
            ->with('success', 'Newsletter section updated successfully.');
    }

    /**
     * Default "Customer Notes" section heading.
     *
     * @return array<string, mixed>
     */
    public static function defaultReviewsConfig(): array
    {
        return [
            'is_enabled' => true,
            'eyebrow' => 'Loved Across Bangladesh',
            'title' => 'Customer Notes',
            'subtitle' => 'Real stories from women who walk with confidence in QuiconBD.',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function reviewsConfig(): array
    {
        $saved = HomepageSetting::get('reviews_config', []);

        return array_merge(self::defaultReviewsConfig(), is_array($saved) ? $saved : []);
    }

    private function updateReviewsConfig(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'eyebrow' => 'nullable|string|max:60',
            'title' => 'required|string|max:90',
            'subtitle' => 'nullable|string|max:200',
        ]);

        $blank = array_fill_keys(array_keys(self::defaultReviewsConfig()), null);

        HomepageSetting::set('reviews_config', array_merge($blank, $validated, [
            'is_enabled' => $request->boolean('is_enabled'),
        ]));
        ActivityLog::log('homepage_updated', 'Updated the customer reviews homepage section');

        return redirect()
            ->route('admin.settings.homepage', ['tab' => 'reviews_config'])
            ->with('success', 'Customer reviews section updated successfully.');
    }

    public function exportSubscribers(): StreamedResponse
    {
        return response()->streamDownload(function (): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Email', 'Subscribed At'], ',', '"', '');

            foreach (NewsletterSubscriber::query()->orderBy('id')->lazy() as $subscriber) {
                // A leading = + - @ would be run as a formula by spreadsheet apps.
                $email = preg_match('/^[=+\-@]/', $subscriber->email) ? "'".$subscriber->email : $subscriber->email;
                fputcsv($handle, [$email, $subscriber->created_at->format('Y-m-d H:i')], ',', '"', '');
            }

            fclose($handle);
        }, 'newsletter-subscribers.csv', ['Content-Type' => 'text/csv']);
    }

    public function destroySubscriber(NewsletterSubscriber $subscriber): RedirectResponse
    {
        $subscriber->delete();

        return redirect()
            ->route('admin.settings.homepage', ['tab' => 'newsletter_config'])
            ->with('success', 'Subscriber removed.');
    }

    public function index(): View
    {
        $settings = [];
        foreach (array_keys($this->sections) as $key) {
            $val = HomepageSetting::get($key, []);
            $settings[$key] = is_array($val) ? $val : [];
        }

        $heroConfig = self::heroConfig();

        $standardConfig = self::standardConfig();
        $standardIcons = array_keys(self::STANDARD_ICONS);

        return view('backend.settings.homepage', compact('settings', 'heroConfig', 'standardConfig', 'standardIcons') + [
            'newsletterConfig' => self::newsletterConfig(),
            'reviewsConfig' => self::reviewsConfig(),
            'testimonialCount' => Testimonial::where('is_active', true)->count(),
            'subscribers' => NewsletterSubscriber::query()->latest('id')->paginate(20)->withQueryString(),
        ]);
    }

    public function update(Request $request, string $section): RedirectResponse
    {
        if ($section === 'reviews_config') {
            return $this->updateReviewsConfig($request);
        }

        if ($section === 'newsletter_config') {
            return $this->updateNewsletterConfig($request);
        }

        if ($section === 'standard_config') {
            return $this->updateStandardConfig($request);
        }

        if ($section === 'hero_config') {
            $validated = $request->validate([
                'badge_text' => 'required|string|max:100',
                'title_line_1' => 'required|string|max:80',
                'title_line_2' => 'required|string|max:80',
                'subtitle' => 'required|string|max:400',
                'primary_btn_text' => 'required|string|max:60',
                'primary_btn_url' => 'required|string|max:255',
                'secondary_btn_text' => 'nullable|string|max:60',
                'secondary_btn_url' => 'nullable|string|max:255',
                'featured_tag' => 'nullable|string|max:60',
                'spec_tag' => 'nullable|string|max:80',
                'trust_1_title' => 'nullable|string|max:40',
                'trust_1_sub' => 'nullable|string|max:60',
                'trust_2_title' => 'nullable|string|max:40',
                'trust_2_sub' => 'nullable|string|max:60',
                'trust_3_title' => 'nullable|string|max:40',
                'trust_3_sub' => 'nullable|string|max:60',
            ]);

            HomepageSetting::set('hero_config', $validated);
            ActivityLog::log('homepage_updated', 'Updated dynamic Hero section text & settings');

            return redirect()
                ->route('admin.settings.homepage', ['tab' => 'hero_config'])
                ->with('success', 'Hero section text & settings updated successfully.');
        }

        if (! array_key_exists($section, $this->sections)) {
            abort(404);
        }

        $request->validate([
            'images' => 'nullable|array',
            'images.*' => 'image|max:10240',
        ]);

        $maxImages = $this->sections[$section];
        $existing = HomepageSetting::get($section, []);
        $images = is_array($existing) ? array_values($existing) : [];

        // Handle reorder left / right
        if ($request->filled('move_left')) {
            $idx = (int) $request->input('move_left');
            if ($idx > 0 && isset($images[$idx])) {
                [$images[$idx - 1], $images[$idx]] = [$images[$idx], $images[$idx - 1]];
            }
        } elseif ($request->filled('move_right')) {
            $idx = (int) $request->input('move_right');
            if ($idx >= 0 && isset($images[$idx]) && isset($images[$idx + 1])) {
                [$images[$idx], $images[$idx + 1]] = [$images[$idx + 1], $images[$idx]];
            }
        }

        // Handle deletions
        if ($request->has('delete_images')) {
            foreach ((array) $request->input('delete_images') as $path) {
                if (is_string($path) && Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
                }
                $images = array_values(array_filter($images, fn ($i) => $i !== $path));
            }
        }

        // Handle new uploads (preserving auto-cutout PNG suffixes for seamless hero floating)
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                if (count($images) >= $maxImages) {
                    break;
                }
                $origName = strtolower((string) $file->getClientOriginalName());
                if (str_ends_with($origName, '-top-cutout.png')) {
                    $path = $file->storeAs('homepage', Str::random(24).'-top-cutout.png', 'public');
                } elseif (str_ends_with($origName, '-cutout.png')) {
                    $path = $file->storeAs('homepage', Str::random(24).'-cutout.png', 'public');
                } else {
                    $path = $file->store('homepage', 'public');
                }
                $images[] = $path;
            }
        }

        HomepageSetting::set($section, $images);
        ActivityLog::log('homepage_updated', "Updated homepage section: {$section}");

        return redirect()
            ->route('admin.settings.homepage', ['tab' => $section])
            ->with('success', 'Hero showcase images updated successfully.');
    }
}
