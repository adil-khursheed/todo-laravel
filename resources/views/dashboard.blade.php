<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Todos') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('Add New Todo') }}</h3>
                    <form method="POST" action="{{ route('todos.store') }}">
                        @csrf
                        <div>
                            <x-input-label for="title" :value="__('Title')" />
                            <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" required
                                autofocus />
                            <x-input-error :messages="$errors->get('title')" class="mt-2" />
                        </div>
                        <div class="mt-4">
                            <x-input-label for="description" :value="__('Description')" />
                            <textarea id="description" name="description"
                                class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full"
                                rows="3"></textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>
                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button>
                                {{ __('Add Todo') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('Your Todos') }}</h3>
                    @if($todos->isEmpty())
                        <p class="text-gray-500">{{ __('No todos found. Add one above!') }}</p>
                    @else
                        <ul class="divide-y divide-gray-200">
                            @foreach($todos as $todo)
                                <li class="py-4 flex items-center justify-between">
                                    <div>
                                        <h4
                                            class="text-md font-semibold {{ $todo->is_completed ? 'text-gray-400 line-through' : 'text-gray-800' }}">
                                            {{ $todo->title }}
                                        </h4>
                                        @if($todo->description)
                                            <p
                                                class="text-sm {{ $todo->is_completed ? 'text-gray-400 line-through' : 'text-gray-600' }}">
                                                {{ $todo->description }}
                                            </p>
                                        @endif
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <form method="POST" action="{{ route('todos.update', $todo) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="checkbox" onChange="this.form.submit()" {{ $todo->is_completed ? 'checked' : '' }}
                                                class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 cursor-pointer">
                                        </form>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>