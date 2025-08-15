<x-layout>
    <x-slot:title>
        Edit Job
    </x-slot:title>

    <x-slot:heading>
       Edit Job: {{$job->title}}
    </x-slot:heading>

    <form class="space-y-12" method="POST" action="/jobs/{{$job->id}}">
        @csrf
        @method('PATCH')
        <!-- Profile Section -->
        <div class="border-b border-gray-200 pb-10">
            <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-6">
                <div class="sm:col-span-4">
                    <label for="title" class="block text-sm font-medium text-gray-900">
                        Title
                    </label>
                    <div class="mt-2 flex rounded-lg shadow-sm border border-gray-300 bg-white focus-within:ring-2 focus-within:ring-indigo-500">
                        <input
                            id="title"
                            name="title"
                            type="text"
                            value="{{$job->title}}"
                            placeholder="Job title"
                            class="block w-full rounded-lg border-0 py-2 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm"
                            required
                        />
                    </div>
                    @error('title')
                    <p class="text-red-500 italic"> {{$message}} </p>
                    @enderror
                </div>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-6">
                <div class="sm:col-span-4">
                    <label for="salary" class="block text-sm font-medium text-gray-900">
                        Salary
                    </label>
                    <div class="mt-2 flex rounded-lg shadow-sm border border-gray-300 bg-white focus-within:ring-2 focus-within:ring-indigo-500">
                        <input
                            id="salary"
                            name="salary"
                            type="text"
                            value="{{$job->salary}}"
                            placeholder="50,000$ per year"
                            class="block w-full rounded-lg border-0 py-2 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm"
                            required
                        />
                    </div>
                    @error('salary')
                    <p class="text-red-500 italic"> {{$message}} </p>
                    @enderror
                </div>
            </div>
        </div>
        <!-- Buttons -->
        <div class="mt-8 flex items-center justify-between gap-x-4">
            <div class="flex items-center border-amber-50">
                <button form="delete_button"  class="border border-red-500 bg-white text-red-500 text-sm font-bold px-4 py-2 rounded-lg shadow-sm hover:bg-red-50 transition-colors">
                    Delete
                </button>
            </div>

            <div class="flex items-center gap-x-6">
                <a href="/jobs/{{$job->id}}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                    Cancel</a>
                {{--  putting the button into a div so the flex box would turn ok --}}
                <div>
                    <x-button> Update </x-button>
                </div>
            </div>

        </div>
    </form>

    <form method="POST" class="hidden" action="/jobs/{{$job->id}}" id="delete_button">
        @csrf
        @method('DELETE')
    </form>
</x-layout>
