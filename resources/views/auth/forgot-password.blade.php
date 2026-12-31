<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        {{ __('Lupa kata laluan anda? Tiada masalah. Sila masukkan alamat emel anda dan kami akan hantarkan pautan tetapan semula kata laluan (reset password) yang membolehkan anda memilih kata laluan baru.') }}
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full border-purple-800 rounded-2xl" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button class="w-full justify-center py-3 bg-purple-800 hover:bg-purple-900 rounded-2xl">
                {{ __('Hantar Pautan Reset Kata Laluan') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
