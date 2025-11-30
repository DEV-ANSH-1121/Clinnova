<x-mail::message>
# {{ __('Welcome to :app', ['app' => config('app.name')]) }}

{{ __('Hello :name,', ['name' => $user->name]) }}

{{ __('Thank you for signing up with us! Your account has been successfully created.') }}

{{ __('You can now log in to your account and start using our services.') }}

<x-mail::button :url="url('/login')">
{{ __('Login to Your Account') }}
</x-mail::button>

{{ __('If you have any questions, please feel free to contact us.') }}

{{ __('Thanks,') }}<br>
{{ config('app.name') }}
</x-mail::message>
