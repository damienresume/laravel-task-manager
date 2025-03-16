<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
                                                                <div class="text-sm">
                                                                    <a href="{{ route('tasks.index', ['status' => 'pending']) }}" class="inline-flex items-center px-3 py-1 bg-black border border-transparent rounded-md font-medium text-xs text-white hover:bg-gray-800">
                                                                        View all
                                                                    </a>
                                                                </div>
                                                                <div class="text-sm">
                                                                    <a href="{{ route('tasks.index', ['status' => 'in_progress']) }}" class="inline-flex items-center px-3 py-1 bg-black border border-transparent rounded-md font-medium text-xs text-white hover:bg-gray-800">
                                                                        View all
                                                                    </a>
                                                                </div>
                                                                <div class="text-sm">
                                                                    <a href="{{ route('tasks.index', ['status' => 'completed']) }}" class="inline-flex items-center px-3 py-1 bg-black border border-transparent rounded-md font-medium text-xs text-white hover:bg-gray-800">
                                                                        View all
                                                                    </a>
                                                                </div>
                                                    <div class="mt-8 flex justify-end">
                                                        <a href="{{ route('tasks.create') }}" class="inline-flex items-center px-4 py-2 bg-black border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-800 focus:bg-gray-800 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-black focus:ring-offset-2 transition ease-in-out duration-150">
                                                            Create New Task
                                                        </a>
                                                    </div>
