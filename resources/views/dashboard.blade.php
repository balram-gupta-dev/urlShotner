<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        @if (auth()->user()->role != 0)
        <div class="max-w-full mx-auto sm:px-6 lg:px-8">
           <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="flex items-center justify-between p-6">
                    <h2 class="text-gray-900 dark:text-gray-100 text-xl font-semibold">
                        Clients
                    </h2>
                         <a href="{{ route('invite') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                            @if (auth()->user()->role == 2) Add Client  @else Add Member @endif
                        </a>
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full table-auto">
                    <thead class="bg-gray-100 dark:bg-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left">Name</th>
                            <th class="px-6 py-3 text-left">Email</th>
                            <th class="px-6 py-3 text-left">Company Name</th>
                            <th class="px-6 py-3 text-left">Role</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800">
                        <!-- Rows -->
                    </tbody>
                </table>
            </div>
        </div>
        @endIf
        <div class="max-w-full mx-auto sm:px-6 lg:px-8">
           <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="flex items-center justify-between p-6">
                    <h2 class="text-gray-900 dark:text-gray-100 text-xl font-semibold">
                        Urls
                    </h2>
                    <a href="{{ route('invite') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        Generate Url                  
                    </a>
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full table-auto">
                    <thead class="bg-gray-100 dark:bg-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left">Original URL</th>
                            <th class="px-6 py-3 text-left">Short URL</th>
                            <th class="px-6 py-3 text-left">Clicks</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800">
                        <!-- Rows -->
                    </tbody>
                </table>
            </div>
        </div>
        @endIf
    </div>
</x-app-layout>
