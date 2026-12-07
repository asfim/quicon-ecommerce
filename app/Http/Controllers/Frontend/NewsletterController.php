<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Admin\HomepageSettingController;
use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class NewsletterController extends Controller
{
    /**
     * Save a newsletter subscriber. A repeat email gets the same reply, so the
     * form does not reveal who is already subscribed.
     */
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'email' => 'required|string|email|max:255',
        ]);

        NewsletterSubscriber::firstOrCreate(['email' => Str::lower($validated['email'])]);

        $message = HomepageSettingController::newsletterConfig()['success_message']
            ?: HomepageSettingController::defaultNewsletterConfig()['success_message'];

        if ($request->expectsJson()) {
            return response()->json(['message' => $message]);
        }

        return redirect()->to(route('home').'#newsletter')->with('newsletter_success', $message);
    }
}
