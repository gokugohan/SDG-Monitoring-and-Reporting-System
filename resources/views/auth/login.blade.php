<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email Address')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required
                autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required
                autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox"
                    class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800"
                    name="remember">
                <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800"
                    href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>

    <div class="mt-8 border-t border-gray-200 dark:border-gray-700 pt-6">
        <h3 class="text-sm font-medium text-gray-900 dark:text-gray-100 mb-4">{{ __('Demo Credentials') }}</h3>
        <div class="grid grid-cols-1 gap-3">
            <button type="button" onclick="fillLogin('admin@sdg.gov.tl', 'password')"
                class="flex items-center justify-between p-3 text-sm text-left border rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors border-gray-200 dark:border-gray-700">
                <div>
                    <span class="font-semibold text-indigo-600 dark:text-indigo-400">Admin:</span>
                    <span class="text-gray-600 dark:text-gray-400 ml-1">admin@sdg.gov.tl</span>
                </div>
                <span class="text-xs text-gray-400">password</span>
            </button>
            <button type="button" onclick="fillLogin('contributor@sdg.gov.tl', 'password')"
                class="flex items-center justify-between p-3 text-sm text-left border rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors border-gray-200 dark:border-gray-700">
                <div>
                    <span class="font-semibold text-emerald-600 dark:text-emerald-400">Contributor:</span>
                    <span class="text-gray-600 dark:text-gray-400 ml-1">contributor@sdg.gov.tl</span>
                </div>
                <span class="text-xs text-gray-400">password</span>
            </button>
            <button type="button" onclick="fillLogin('viewer@sdg.gov.tl', 'password')"
                class="flex items-center justify-between p-3 text-sm text-left border rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors border-gray-200 dark:border-gray-700">
                <div>
                    <span class="font-semibold text-amber-600 dark:text-amber-400">Viewer:</span>
                    <span class="text-gray-600 dark:text-gray-400 ml-1">viewer@sdg.gov.tl</span>
                </div>
                <span class="text-xs text-gray-400">password</span>
            </button>
        </div>
    </div>

    <script>
        function fillLogin(email, password) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = password;
        }
    </script>
</x-guest-layout>