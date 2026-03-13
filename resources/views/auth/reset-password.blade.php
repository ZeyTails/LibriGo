<x-guest-layout>
    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4" x-data="{ show: false }">
            <x-input-label for="password" :value="__('Password')" />
            <div class="relative mt-1">
                <x-text-input id="password" class="hide-password-reveal block w-full pr-12" :type="show ? 'text' : 'password'"
                    name="password" required autocomplete="new-password" />
                <button type="button" @click="show = !show"
                    class="absolute right-3 top-1/2 -translate-y-1/2 text-[#666] hover:text-[#333]"
                    aria-label="Afficher / masquer le mot de passe">
                    <svg x-show="!show" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                        class="h-5 w-5">
                        <path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z" />
                        <circle cx="12" cy="12" r="3.2" />
                    </svg>
                    <svg x-show="show" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                        class="h-5 w-5">
                        <path d="M3 3l18 18" />
                        <path d="M10.6 10.6a2.9 2.9 0 0 0 3.8 3.8" />
                        <path d="M9.9 4.3A9.7 9.7 0 0 1 12 4c6 0 9.5 6 9.5 6a17.9 17.9 0 0 1-4.1 4.9" />
                        <path d="M6.3 6.3A17.8 17.8 0 0 0 2.5 10s3.5 6 9.5 6c1.2 0 2.3-.2 3.3-.6" />
                    </svg>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4" x-data="{ show: false }">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <div class="relative mt-1">
                <x-text-input id="password_confirmation" class="hide-password-reveal block w-full pr-12"
                    :type="show ? 'text' : 'password'" name="password_confirmation" required
                    autocomplete="new-password" />
                <button type="button" @click="show = !show"
                    class="absolute right-3 top-1/2 -translate-y-1/2 text-[#666] hover:text-[#333]"
                    aria-label="Afficher / masquer le mot de passe">
                    <svg x-show="!show" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                        class="h-5 w-5">
                        <path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z" />
                        <circle cx="12" cy="12" r="3.2" />
                    </svg>
                    <svg x-show="show" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                        class="h-5 w-5">
                        <path d="M3 3l18 18" />
                        <path d="M10.6 10.6a2.9 2.9 0 0 0 3.8 3.8" />
                        <path d="M9.9 4.3A9.7 9.7 0 0 1 12 4c6 0 9.5 6 9.5 6a17.9 17.9 0 0 1-4.1 4.9" />
                        <path d="M6.3 6.3A17.8 17.8 0 0 0 2.5 10s3.5 6 9.5 6c1.2 0 2.3-.2 3.3-.6" />
                    </svg>
                </button>
            </div>

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('Reset Password') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
