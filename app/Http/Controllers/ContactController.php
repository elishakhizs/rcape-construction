<?php

namespace App\Http\Controllers;

use App\Mail\ContactEnquiryMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Throwable;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'service' => ['required', 'string', Rule::in([
                'Wooden Fencing',
                'Palisade Fencing',
                'ClearVu and Mesh Fencing',
                'Welding',
                'General Construction',
                'Paving',
                'Cupboard Fitting',
                'Tiling',
                'Other Enquiry',
            ])],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $messageId = DB::table('contact_messages')->insertGetId([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'service' => $validated['service'],
            'message' => $validated['message'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $recipient = config('services.contact_form.recipient');
        $mailIsDisabledInProduction = app()->environment('production')
            && in_array(config('mail.default'), ['log', 'array'], true);

        if (! filled($recipient) || $mailIsDisabledInProduction) {
            Log::warning('RCape contact enquiry saved without email notification.', [
                'contact_message_id' => $messageId,
                'recipient_configured' => filled($recipient),
                'mailer' => config('mail.default'),
            ]);

            return redirect()
                ->route('contact')
                ->with('error', 'Your enquiry was saved, but email delivery is not configured. Please contact us directly to make sure we receive it.');
        }

        try {
            Mail::to($recipient)->send(new ContactEnquiryMail($validated));
        } catch (Throwable $exception) {
            Log::error('RCape contact enquiry email failed.', [
                'contact_message_id' => $messageId,
                'exception' => $exception->getMessage(),
            ]);

            return redirect()
                ->route('contact')
                ->with('error', 'Your enquiry was saved, but we could not send the email notification. Please contact us directly to make sure we receive it.');
        }

        return redirect()
            ->route('contact')
            ->with('success', 'Thank you for contacting RCape Construction. Your enquiry has been received.');
    }
}
