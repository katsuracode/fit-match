<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        {{-- 登録区分（ロール選択） --}}
        <div class="mb-4">
            <x-input-label value="登録区分" />
            <div class="grid grid-cols-2 gap-3 mt-1">
                <label class="cursor-pointer">
                    <input type="radio" name="role" value="{{ App\Enums\UserRole::User->value }}" class="peer sr-only"
                        @checked(old('role', App\Enums\UserRole::User->value) === App\Enums\UserRole::User->value)>
                    <div
                        class="p-3 text-center border rounded-lg text-sm font-medium text-gray-700 peer-checked:border-orange-500 peer-checked:bg-orange-50 peer-checked:text-orange-700 transition">
                        一般会員として登録
                    </div>
                </label>

                <label class="cursor-pointer">
                    <input type="radio" name="role" value="{{ App\Enums\UserRole::Trainer->value }}"
                        class="peer sr-only" @checked(old('role') === App\Enums\UserRole::Trainer->value)>
                    <div
                        class="p-3 text-center border rounded-lg text-sm font-medium text-gray-700 peer-checked:border-orange-500 peer-checked:bg-orange-50 peer-checked:text-orange-700 transition">
                        トレーナーとして登録
                    </div>
                </label>
            </div>
            <x-input-error :messages="$errors->get('role')" class="mt-2" />
        </div>

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')"
                required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')"
                required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required
                autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password"
                name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
