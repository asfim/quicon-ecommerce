<?php

use App\Models\Admin;
use App\Models\HomepageSetting;
use App\Models\NewsletterSubscriber;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;

beforeEach(function () {
    $this->withoutMiddleware(ValidateCsrfToken::class);
});

function newsletterAdmin(): Admin
{
    test()->seed(RolePermissionSeeder::class);
    $admin = Admin::create(['email' => 'news-admin@example.com', 'password' => bcrypt('password123')]);
    $admin->assignRole('Super Admin');

    return $admin;
}

test('a visitor can subscribe and a repeat email is stored once', function () {
    $this->postJson(route('newsletter.subscribe'), ['email' => 'Shopper@Example.com'])
        ->assertSuccessful()
        ->assertJson(['message' => 'Welcome to the QuiconBD Style Club!']);

    $this->postJson(route('newsletter.subscribe'), ['email' => 'shopper@example.com'])->assertSuccessful();

    expect(NewsletterSubscriber::pluck('email')->all())->toBe(['shopper@example.com']);
});

test('subscribing without javascript redirects back to the section', function () {
    $this->post(route('newsletter.subscribe'), ['email' => 'plain@example.com'])
        ->assertRedirect(route('home').'#newsletter')
        ->assertSessionHas('newsletter_success');
});

test('an invalid email is rejected', function () {
    $this->postJson(route('newsletter.subscribe'), ['email' => 'not-an-email'])
        ->assertJsonValidationErrors('email');

    expect(NewsletterSubscriber::count())->toBe(0);
});

test('admin edits the section text and can switch it off', function () {
    $admin = newsletterAdmin();

    $this->actingAs($admin, 'admin')
        ->post(route('admin.settings.homepage.update', 'newsletter_config'), [
            'is_enabled' => '1',
            'title' => 'Eid Offers First',
            'button_text' => 'Join Now',
        ])
        ->assertSessionHasNoErrors();

    $this->get(route('home'))
        ->assertSee('Eid Offers First')
        ->assertSee('Join Now')
        ->assertDontSee('Private Invitations');

    $this->actingAs($admin, 'admin')
        ->post(route('admin.settings.homepage.update', 'newsletter_config'), ['title' => 'Off', 'button_text' => 'Go']);

    expect(HomepageSetting::get('newsletter_config')['is_enabled'])->toBeFalse();
    $this->get(route('home'))->assertDontSee('id="newsletter-form"', false);
});

test('admin sees, exports and removes subscribers', function () {
    $admin = newsletterAdmin();
    $subscriber = NewsletterSubscriber::factory()->create(['email' => 'list@example.com']);
    NewsletterSubscriber::factory()->create(['email' => '=cmd@example.com']);

    $this->actingAs($admin, 'admin')
        ->get(route('admin.settings.homepage', ['tab' => 'newsletter_config']))
        ->assertSuccessful()
        ->assertSee('list@example.com');

    $csv = $this->actingAs($admin, 'admin')
        ->get(route('admin.settings.subscribers.export'))
        ->assertDownload('newsletter-subscribers.csv')
        ->streamedContent();

    expect($csv)->toContain('list@example.com')->toContain("'=cmd@example.com");

    $this->actingAs($admin, 'admin')->delete(route('admin.settings.subscribers.destroy', $subscriber));

    expect(NewsletterSubscriber::where('email', 'list@example.com')->exists())->toBeFalse();
});

test('guests cannot reach the subscriber export', function () {
    $this->get(route('admin.settings.subscribers.export'))->assertRedirect();
});

test('a quoted email cannot break out of its csv cell', function () {
    $email = 'a\\",=1+1,b"@example.com';
    NewsletterSubscriber::factory()->create(['email' => $email]);

    $csv = $this->actingAs(newsletterAdmin(), 'admin')
        ->get(route('admin.settings.subscribers.export'))
        ->streamedContent();

    $row = str_getcsv(explode("\n", $csv)[1], ',', '"', '');

    expect($row)->toHaveCount(2)->and($row[0])->toBe($email);
});
