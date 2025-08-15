<x-layout>
    <x-slot:title>
        Jobs
    </x-slot:title>
    <x-slot:heading>
        Jobs
    </x-slot:heading>

    <h1 class="text-2xl font-bold mb-6 text-gray-800">Jobs List</h1>

    <div class="space-y-6">
        @foreach($jobs as $job)
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm hover:shadow-md transition-shadow">
                <div class="px-6 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <div class="text-lg font-semibold text-blue-600">
                            {{ $job->employee->name }}
                        </div>
                        <p class="text-gray-600 mt-1">
                            This job <span class="font-medium text-gray-900">{{ $job['title'] }}</span>
                            pays <span class="font-semibold text-green-600">${{ $job['salary'] }}</span>
                            per year.
                        </p>
                    </div>
                    <div class="mt-4 sm:mt-0">
                        <a href="/jobs/{{ $job['id'] }}"
                           class="inline-block rounded-lg bg-indigo-600 px-5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                            View Details
                        </a>
                    </div>
                </div>
            </div>
        @endforeach

        <div class="pt-4">
            {{ $jobs->links() }}
        </div>
    </div>
</x-layout>
