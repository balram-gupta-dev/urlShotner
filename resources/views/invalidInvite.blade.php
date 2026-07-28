<x-guest-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Invalid Invite') }}
        </h2>
    </x-slot>
 <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <h2 class="text-gray-900 dark:text-gray-100 text-xl font-semibold">
                        Invalid Invitation
                    </h2>
                    <p class="mt-2 text-gray-600 dark:text-gray-400">
                        The invitation token you provided is invalid or has expired. Please contact the administrator for assistance.
                    </p>
                </div>
            </div>
             <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <button >
                       <a href="{{ route('login') }}" class="text-blue-600 dark:text-blue-400 hover:underline">
                            Return to Login
                        </a>
                    </button>
                </div>
            </div>
        </div>
</div>
</x-guest-layout>
