<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        {{ __('app.forgot_password_message') }}
        <br><br>
        <strong>{{ __('app.note_students') }}</strong>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email ou Matrícula -->
        <div>
            <x-input-label for="email" value="{{ __('app.email_or_registration') }}" />
            <x-text-input id="email" class="block mt-1 w-full" type="text" name="email" :value="old('email')" required autofocus placeholder="{{ __('app.enter_email_or_registration') }}" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('app.send_reset_link') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
