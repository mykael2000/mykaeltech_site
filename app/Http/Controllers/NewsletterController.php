<?php

namespace App\Http\Controllers;

use App\Mail\NewsletterConfirmation;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class NewsletterController extends Controller
{
    public function subscribe(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:190'],
        ]);

        $subscriber = NewsletterSubscriber::firstOrNew(['email' => $validated['email']]);
        $wasActive = (bool) $subscriber->is_active;
        $subscriber->is_active = true;
        $subscriber->save();

        if (! $wasActive) {
            try {
                Mail::to($subscriber->email)->send(new NewsletterConfirmation($subscriber->email));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return back()->with('success', 'You are in! Welcome to the MykaelTech community newsletter.');
    }
}
