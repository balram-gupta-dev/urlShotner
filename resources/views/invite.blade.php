<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Invite') }}
        </h2>
    </x-slot>
 <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
    <form method="POST" action="{{ route('invite') }}">
        @csrf

        <!-- Company Name  -->

        
            <div>
            @if(auth()->user()->role == 2) hidden value="{{ auth()->user()->company_name }}" <x-input-label for="Company" :value="__('Company Name')" /> @endif
            @if(auth()->user()->role == 2) <x-text-input type="text" name="company" :value="old('company')"/> @else <input type="hidden" name="company" value="{{ auth()->user()->company_name }}" > @endif
                <x-input-error :messages="$errors->get('company')" class="mt-2" />
            </div>
        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>
        <div>
            <x-input-label for="role" :value="__('Role')" />
            <select
                id="role"
                name="role"
                class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                required
            >
                <option value="">Select Role</option>
                <option value="0" {{ old('role') == 0 ? 'selected' : '' }}>
                    Member
                </option>
                <option value="1" {{ old('role') == 1 ? 'selected' : '' }}>
                    Admin
                </option>
            </select>

            <x-input-error :messages="$errors->get('role')" class="mt-2" />
        </div>
        <div class="flex items-center justify-end mt-4">

            <x-primary-button class="ms-3">
                {{ __('Send Invite') }}
            </x-primary-button>
        </div>
    </form>

</div>
</div>
</x-app-layout>
