<?php

use App\Models\Admin;
use App\Models\HomepageSetting;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->withoutMiddleware(ValidateCsrfToken::class);
    $this->seed(RolePermissionSeeder::class);
    Storage::fake('public');

    $this->admin = Admin::create([
        'email' => 'standard-admin@example.com',
        'password' => bcrypt('password123'),
    ]);
    $this->admin->assignRole('Super Admin');

    $this->save = fn (array $data) => $this->actingAs($this->admin, 'admin')
        ->post(route('admin.settings.homepage.update', 'standard_config'), $data);
});

function standardPhoto(): UploadedFile
{
    return UploadedFile::fake()->createWithContent('photo.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='));
}

test('admin sees the section form', function () {
    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.settings.homepage', ['tab' => 'standard_config']))
        ->assertSuccessful()
        ->assertSee('name="title_accent"', false)
        ->assertSee('name="features[3][title]"', false)
        ->assertSee('Multi-Layer Memory Foam');
});

test('saved content, photo and highlights appear on the homepage and blank fields are hidden', function () {
    ($this->save)([
        'is_enabled' => '1',
        'eyebrow' => 'Our Promise',
        'title' => 'Made to walk far',
        'title_accent' => '',
        'chip_value' => '',
        'image' => standardPhoto(),
        'button_text' => 'See offers',
        'button_url' => '/flash-sale',
        'features' => [
            ['icon' => 'truck', 'title' => 'Fast Delivery', 'text' => 'All over Bangladesh.'],
            ['icon' => 'star', 'title' => '', 'text' => 'Dropped because it has no title'],
        ],
    ])->assertRedirect(route('admin.settings.homepage', ['tab' => 'standard_config']));

    $config = HomepageSetting::get('standard_config');
    Storage::disk('public')->assertExists($config['image']);
    expect($config['features'])->toHaveCount(1);

    $this->get(route('home'))
        ->assertSuccessful()
        ->assertSee('Our Promise')
        ->assertSee('Made to walk far')
        ->assertSee('Fast Delivery')
        ->assertSee('storage/'.$config['image'], false)
        ->assertSee('href="/flash-sale" class="qbs-button"', false)
        ->assertDontSee('class="qbs-chip', false)
        ->assertDontSee('Dropped because it has no title')
        ->assertDontSee('cloud-soft comfort.');
});

test('replacing or removing the photo deletes the old file', function () {
    ($this->save)(['title' => 'A', 'image' => standardPhoto()]);
    $first = HomepageSetting::get('standard_config')['image'];

    ($this->save)(['title' => 'A', 'image' => standardPhoto()]);
    $second = HomepageSetting::get('standard_config')['image'];
    Storage::disk('public')->assertMissing($first);

    ($this->save)(['title' => 'A', 'remove_image' => '1']);
    Storage::disk('public')->assertMissing($second);
    expect(HomepageSetting::get('standard_config')['image'])->toBeNull();
});

test('the section can be switched off', function () {
    ($this->save)(['title' => 'Hidden Section']);

    $this->get(route('home'))->assertSuccessful()->assertDontSee('class="qbs-section"', false);
});

test('unsafe button links are rejected', function (string $url) {
    ($this->save)(['title' => 'A', 'button_url' => $url])->assertSessionHasErrors('button_url');
})->with(['javascript:alert(1)', '//evil.example.com']);

test('unknown icons are rejected', function () {
    ($this->save)(['title' => 'A', 'features' => [['icon' => 'bogus', 'title' => 'X']]])
        ->assertSessionHasErrors('features.0.icon');
});

test('a failed save keeps the switch as the admin left it', function () {
    $url = route('admin.settings.homepage', ['tab' => 'standard_config']);

    $content = $this->actingAs($this->admin, 'admin')
        ->from($url)
        ->followingRedirects()
        ->post(route('admin.settings.homepage.update', 'standard_config'), ['title' => 'A', 'button_url' => 'shop'])
        ->assertSuccessful()
        ->getContent();

    expect($content)->toMatch('/id="standardEnabled" name="is_enabled" value="1"\s*>/');
});

test('line breaks count once toward the description limit', function () {
    $lead = str_repeat('a', 149)."\r\n".str_repeat('b', 150);

    ($this->save)(['title' => 'A', 'lead' => $lead])->assertSessionHasNoErrors();
});
