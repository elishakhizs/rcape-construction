<?php

namespace Tests\Feature;

use App\Mail\ContactEnquiryMail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_enquiry_is_saved_and_sent_to_the_configured_inbox(): void
    {
        config(['services.contact_form.recipient' => 'projects@rcape.test']);
        Mail::fake();

        $payload = [
            'name' => 'Taylor Client',
            'email' => 'taylor@example.test',
            'phone' => '0712345678',
            'service' => 'Palisade Fencing',
            'message' => 'Please quote for a boundary fence.',
        ];

        $this->post(route('contact.store'), $payload)
            ->assertRedirect(route('contact'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('contact_messages', [
            'name' => $payload['name'],
            'email' => $payload['email'],
            'service' => $payload['service'],
            'message' => $payload['message'],
        ]);

        Mail::assertSent(ContactEnquiryMail::class, function (ContactEnquiryMail $mail) use ($payload): bool {
            return $mail->hasTo('projects@rcape.test')
                && $mail->enquiry['email'] === $payload['email']
                && $mail->enquiry['service'] === $payload['service'];
        });
    }

    public function test_enquiry_is_saved_but_not_reported_as_emailed_without_a_recipient(): void
    {
        config(['services.contact_form.recipient' => null]);
        Mail::fake();

        $this->post(route('contact.store'), [
            'name' => 'Taylor Client',
            'email' => 'taylor@example.test',
            'service' => 'Paving',
            'message' => 'Please quote for paving.',
        ])
            ->assertRedirect(route('contact'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('contact_messages', ['email' => 'taylor@example.test']);
        Mail::assertNothingSent();
    }
}
