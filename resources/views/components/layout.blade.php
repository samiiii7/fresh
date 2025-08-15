<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-900 font-sans">

<!-- Page Heading -->
<header class="bg-white shadow">
    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-indigo-600">{{ $heading }}</h1>

        <!-- Navigation -->
        <nav class="flex gap-4">
            <a href="/home"
               class="px-4 py-2 rounded-md bg-indigo-600 text-white font-semibold shadow hover:bg-indigo-500 transition-colors">
                Home
            </a>
            <a href="/jobs"
               class="px-4 py-2 rounded-md bg-indigo-600 text-white font-semibold shadow hover:bg-indigo-500 transition-colors">
                Jobs
            </a>
            <a href="/contact"
               class="px-4 py-2 rounded-md bg-indigo-600 text-white font-semibold shadow hover:bg-indigo-500 transition-colors">
                Contact
            </a>
            <a href="/jobs/create"
               class="px-4 py-2 rounded-md bg-indigo-600 text-white font-semibold shadow hover:bg-indigo-950 transition-colors">
                Create job
            </a>
        </nav>
    </div>
</header>

<!-- Main Content -->
<main class="max-w-7xl mx-auto px-6 py-8">
    {{ $slot }}
</main>

</body>
</html>
