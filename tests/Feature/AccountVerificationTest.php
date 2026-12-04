<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Constants\Role;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Tests\LocalDatabaseTestCase;

class AccountVerificationTest extends LocalDatabaseTestCase
{
    public function test_public_signup_rejects_privileged_roles(): void
    {
        $this->postJson('/register', [
            'name' => 'Local Test User',
            'email' => 'registration@example.test',
            'password' => 'local-test-password',
            'password_confirmation' => 'local-test-password',
            'role' => Role::ADMIN,
        ])->assertUnprocessable()->assertJsonValidationErrors('role');

        $this->assertDatabaseMissing('users', ['email' => 'registration@example.test']);
    }

    public function test_registration_delivers_the_verification_code_over_https(): void
    {
        config(['services.resend.key' => 'fixture-key', 'mail.from.address' => 'verify@example.test']);
        Http::preventStrayRequests();
        Http::fake(['https://api.resend.com/emails' => Http::response(['id' => 'fixture-message'], 200)]);

        $this->post('/register', $this->registrationData())->assertRedirect('/home')
            ->assertSessionHas('verification_email_sent', true);

        $user = User::where('email', 'registration@example.test')->sole();
        $this->assertAuthenticatedAs($user);
        $this->assertNull($user->email_verified_at);
        $this->assertArrayNotHasKey('verify_tocken', $user->toArray());
        Http::assertSent(fn (Request $request) =>
            $request->hasHeader('Authorization', 'Bearer fixture-key')
            && $request['from'] === 'verify@example.test'
            && $request['to'] === [$user->email]
            && str_contains($request['text'], $user->verify_tocken)
        );
    }

    public function test_mail_rejection_keeps_the_account_and_resend_can_deliver(): void
    {
        config(['services.resend.key' => 'fixture-key', 'mail.from.address' => 'verify@example.test']);
        Http::preventStrayRequests();
        Http::fake([
            'https://api.resend.com/emails' => Http::sequence()
                ->push(['message' => 'Sender not verified'], 403)
                ->push(['id' => 'retry-message'], 200),
        ]);

        $this->post('/register', $this->registrationData())->assertRedirect('/home')
            ->assertSessionHas('verification_email_sent', false);
        $user = User::where('email', 'registration@example.test')->sole();
        $this->assertAuthenticatedAs($user);
        $this->get('/home')->assertOk()->assertSee('Your account is saved');

        $this->post(route('verification.resend-code'))->assertRedirect('/home')
            ->assertSessionHas('verification_email_sent', true);
        Http::assertSentCount(2);
        $this->post('/verify_code', ['code' => $user->verify_tocken])->assertRedirect('/home');
        $this->assertNotNull($user->fresh()->email_verified_at);
    }

    public function test_production_array_mailer_reports_that_email_was_not_delivered(): void
    {
        $this->app->instance('env', 'production');
        config(['services.resend.key' => null, 'mail.default' => 'array']);

        $this->withSession(['_token' => 'fixture-csrf-token'])
            ->post('/register', $this->registrationData() + ['_token' => 'fixture-csrf-token'])->assertRedirect('/home')
            ->assertSessionHas('verification_email_sent', false);
        $this->assertAuthenticated();
    }

    private function registrationData(): array
    {
        return [
            'name' => 'Local Test User',
            'email' => 'registration@example.test',
            'password' => 'local-test-password',
            'password_confirmation' => 'local-test-password',
            'role' => Role::USER,
        ];
    }

    public function test_email_verification_uses_the_authenticated_users_code(): void
    {
        $user = User::factory()->unverified()->create(['verify_tocken' => '314159']);

        $this->post('/verify_code', ['code' => '314159'])->assertRedirect('/login');
        $this->actingAs($user)->post('/verify_code', ['code' => '999999'])->assertSessionHasErrors('code');
        $this->assertNull($user->fresh()->email_verified_at);

        $this->post('/verify_code', ['code' => '314159'])->assertRedirect('/home');
        $this->assertNotNull($user->fresh()->email_verified_at);
        $this->assertNull($user->fresh()->verify_tocken);
    }

    public function test_password_reset_uses_the_token_sent_by_the_password_broker(): void
    {
        Notification::fake();
        $user = User::factory()->create();
        $token = null;

        $this->get('/password/reset')->assertOk()->assertSee(route('password.email'), false);
        $this->post('/password/email', ['email' => $user->email])->assertSessionHas('status');
        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use (&$token): bool {
            $token = $notification->token;
            return true;
        });

        $passwords = [
            'email' => $user->email,
            'password' => 'updated-local-password',
            'password_confirmation' => 'updated-local-password',
        ];

        $this->post('/password/reset', $passwords + ['token' => 'wrong-token'])->assertSessionHasErrors('email');
        $this->assertFalse(Hash::check($passwords['password'], $user->fresh()->password));

        $this->get(route('password.reset', ['token' => $token, 'email' => $user->email]))->assertOk();
        $this->post('/password/reset', $passwords + ['token' => $token])->assertRedirect('/home');
        $this->assertTrue(Hash::check($passwords['password'], $user->fresh()->password));
    }
}
