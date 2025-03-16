<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Tasks') }}
            </h2>
            <a href="{{ route('tasks.create') }}" class="btn-collection inline-flex items-center px-4 py-2 
                                                        border border-transparent rounded-md font-semibold text-xs 
                                                        uppercase tracking-widest focus:outline-none focus:ring-2 focus:ring-black 
                                                        focus:ring-offset-2 transition ease-in-out duration-150">
                Create New Task
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-4">
                        <div class="flex justify-end space-x-4">
                            <a href="{{ route('tasks.index') }}" 
                               class="btn-collection px-3 py-2 rounded-md text-sm hover:bg-gray-100 {{ !request('status') ? 'bg-gray-200' : '' }}">
                                All
                            </a>
                            <a href="{{ route('tasks.index', ['status' => 'pending']) }}" 
                               class="btn-collection px-3 py-2 rounded-md text-sm hover:bg-gray-100 {{ request('status') === 'pending' ? 'bg-gray-200' : '' }}">
                                Pending
                            </a>
                            <a href="{{ route('tasks.index', ['status' => 'in_progress']) }}" 
                               class="btn-collection px-3 py-2 rounded-md text-sm hover:bg-gray-100 {{ request('status') === 'in_progress' ? 'bg-gray-200' : '' }}">
                                In Progress
                            </a>
                            <a href="{{ route('tasks.index', ['status' => 'completed']) }}" 
                               class="btn-collection px-3 py-2 rounded-md text-sm hover:bg-gray-100 {{ request('status') === 'completed' ? 'bg-gray-200' : '' }}">
                                Completed
                            </a>
                        </div>
                    </div>

                    @if($tasks->isEmpty())
                        <p class="text-center text-gray-500 my-8">No tasks found.</p>
                    @else
                        <div class="space-y-4">
                            @foreach($tasks as $task)
                                <div class="border rounded-lg p-4 bg-white shadow-sm">
                                    <div class="flex justify-between items-center">
                                        <div class="space-y-2">
                                            <h3 class="text-lg font-semibold text-gray-900">{{ $task->title }}</h3>
                                            @if($task->description)
                                                <p class="text-gray-600">{{ $task->description }}</p>
                                            @endif
                                            <div class="flex gap-4 text-sm">
                                                <span class="text-gray-500">
                                                    Status: 
                                                    <span class="px-2 py-1 rounded-full text-xs font-medium
                                                        @if($task->status === 'completed') bg-green-100 text-green-800
                                                        @elseif($task->status === 'in_progress') bg-yellow-100 text-yellow-800
                                                        @else bg-gray-100 text-gray-800
                                                        @endif">
                                                        {{ str_replace('_', ' ', ucfirst($task->status)) }}
                                                    </span>
                                                </span>
                                                @if($task->due_date)
                                                    <span class="text-gray-500">Due: {{ $task->due_date->format('M d, Y') }}</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="flex space-x-2">
                                            <a href="{{ route('tasks.edit', $task) }}" class="btn-collection inline-flex items-center px-3 py-2 border border-transparent 
                                                                                                rounded-md font-semibold text-xs uppercase tracking-widest 
                                                                                                focus:outline-none focus:ring-2 focus:ring-black 
                                                                                                focus:ring-offset-2 transition ease-in-out duration-150">
                                                Edit
                                            </a>
                                            <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-collection inline-flex items-center px-3 py-2 border border-transparent 
                                                                            rounded-md font-semibold text-xs uppercase tracking-widest 
                                                                            focus:outline-none focus:ring-2 focus:ring-black focus:ring-offset-2 
                                                                            transition ease-in-out duration-150" onclick="return confirm('Are you sure you want to delete this task?')">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <div class="mt-4">
                            {{ $tasks->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
