<x-layout>
    <x-slot:title>
        Creating a Job
    </x-slot:title>

    <x-slot:heading>
        Create Job
    </x-slot:heading>

    <form class="space-y-12" method="POST" action="/jobs">
        @csrf
        <!-- Profile Section -->
        <div class="border-b border-gray-200 pb-10">
            <h2 class="text-lg font-semibold text-gray-900">Create a Job</h2>
            <p class="mt-2 text-sm text-gray-600">
                We just need a few details from you.
            </p>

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
{{--            @if($errors->any() )--}}
{{--                <ul>--}}
{{--                    @foreach($errors->all() as $error)--}}
{{--                        <li class="text-red-500 italic"> {{$error}} </li>--}}
{{--                    @endforeach--}}
{{--                </ul>--}}
{{--            @endif--}}
        </div>



        <!-- Buttons -->
        <div class="mt-8 flex items-center justify-end gap-x-4">
            <x-button> Cancel </x-button>
           <x-button> Save </x-button>
        </div>
    </form>
</x-layout>
