<x-mail::message>
# {{ __('Password Reset Request') }}

{{ __('Hello :name,', ['name' => $user->name]) }}

{{ __('You have requested to reset your password. Please use the following OTP code to reset your password:') }}

<x-mail::panel>
**{{ $otp }}**
</x-mail::panel>

{{ __('This OTP will expire in 15 minutes.') }}

{{ __('If you did not request a password reset, please ignore this email.') }}

{{ __('Thanks,') }}<br>
{{ config('app.name') }}
</x-mail::message>
