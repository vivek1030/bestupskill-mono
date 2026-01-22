<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscription;
use Illuminate\Http\Request;

/**
 * NewsletterController
 */
class NewsletterController extends Controller
{
    /**
     * Method subscribe
     *
     * @param  Request  $request  [explicite description]
     * @return void
     */
    public function subscribe(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $email = $request->input('email');

        $exists = NewsletterSubscription::where(NewsletterSubscription::EMAIL, $email)->exists();

        if ($exists) {
            return back()->with('newsletter_error', 'This email is already subscribed.');
        }

        NewsletterSubscription::create([
            NewsletterSubscription::EMAIL => $email,
            NewsletterSubscription::STATUS => 'newsletter_subscribe',
            NewsletterSubscription::SOURCE => 'footer',
        ]);

        return back()->with('newsletter_success', 'Thank you for subscribing!');
    }
}
