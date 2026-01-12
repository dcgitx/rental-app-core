<?php

namespace App\Http\Controllers\Api\v1\Auth;

use App\Actions\Email\EmailEnabled;
use App\Actions\Email\LogEmailSent;
use App\Actions\NewsLetter\StoreNewsLetterSubscriber;
use App\Actions\Users\StoreUserAvatar;
use App\Actions\Users\UserDevices\GetNewDeviceCookie;
use App\Models\Setting;
use App\Models\User;
use App\Notifications\NewSignUpAttempted;
use App\Rules\ValidateVatNumber;
use Carbon\Carbon;
use Illuminate\Auth\Events\Registered;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\Rules\Password;
use InvalidArgumentException;

class RegisterController
{
    public function __construct(
        private GetNewDeviceCookie $getNewDeviceCookie,
        private StoreNewsLetterSubscriber $storeNewsLetterSubscriber,
    ) {}

    public function __invoke(Request $request, EmailEnabled $emailEnabled): JsonResponse
    {

        $sendEMail = $emailEnabled->handle('New Sign Up Attempted');

        $googleUser = User::where('email', $request->email)
            ->where('google_id', '!=', null)
            ->whereNot('google_id', '')
            ->first();

        if ($googleUser && $sendEMail) {
            Notification::send($googleUser, new NewSignUpAttempted('Google'));
        } else {
            $user = User::where('email', $request->email)->first();
            if ($user && $sendEMail) {
                Notification::send($user, new NewSignUpAttempted('us'));
            }
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'surname' => 'required|string|max:255',
            'username' => 'required|string|max:255',
            'email' => 'required|string|lowercase|email|max:255|unique:'.User::class,
            'phone_number' => 'required|string',
            'password' => ['required', 'confirmed', Password::defaults()],
            'avatar' => 'nullable|file|max:5120',
            'news_email' => 'required|boolean',
            'promo_email' => 'required|boolean',
            'languages' => 'required|array|min:1',
            'vat_number' => ['nullable', 'string', new ValidateVatNumber],
        ], ['languages.required' => 'At least one language is required.']);

        $avatar_url = null;

        if ($avatar = $request->file('avatar')) {
            if (! $avatar instanceof UploadedFile) {
                throw new InvalidArgumentException('Avatar must be a single file.');
            }
            $avatar_url = StoreUserAvatar::handle($avatar);
        }

        $password = $request->input('password');

        if (! is_string($password)) {
            throw new InvalidArgumentException('Password must be a string.');
        }

        $password = (string) $password;

        $user = User::create([
            'name' => $request->name,
            'surname' => $request->surname,
            'username' => $request->username,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'password' => Hash::make($password),
            'avatar' => $avatar_url ?? null,
            'last_login_date' => Carbon::now(),
            'news_email' => $request->news_email,
            'promo_email' => $request->promo_email,
            'last_active_at' => now(),
            'vat_number' => $request->vat_number ?? null,
            'listing_fee' => Setting::where('setting', 'Lister_fee')->value('value') ?? 0,
        ]);

        $user->languages()->attach($request->languages);

        if ($user->news_email) {
            $this->storeNewsLetterSubscriber->handle(['email' => $user->email]);
        }

        $enabled = (new EmailEnabled)->handle('Email Verification');

        if ($enabled == true) {
            (new LogEmailSent)->handle('Email Verification');
        }

        event(new Registered($user));

        Auth::login($user);

        Model::withoutTimestamps(fn () => Auth::user()?->update(['last_login_date' => Carbon::now()]));

        $device = $this->getNewDeviceCookie->handle($user, $request);

        $token = $user->createToken($device ?? 'rl_spa')->plainTextToken;

        return response()
            ->json([
                'user' => $request->user(),
                'token' => $token,
                'device' => $device,
            ])
            ->cookie('device', $device, 1051920);

        // return redirect(route('/', absolute: false))->cookie('device', $new_device, 525960); // one year expiry
    }
}
