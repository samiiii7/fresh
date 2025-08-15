

<x-layout>
    <x-slot:title>
        Job
    </x-slot:title>
    <x-slot:heading>
        Job
    </x-slot:heading>
    <h2> {{$job->title}}:</h2>
    <p> This job pays {{$job->salary}}</p>
    <div class="mt-2">
        <a href="/jobs/{{$job->id}}/edit" class="rounded-lg mt-2 bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
            Edit Job
        </a>
    </div>

</x-layout>
