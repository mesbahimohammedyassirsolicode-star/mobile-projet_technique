<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculator — Result</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 dark:bg-gray-900 text-slate-900 dark:text-white min-h-screen antialiased flex items-center justify-center p-6">
    <main class="w-full max-w-md">
        <div class="bg-white dark:bg-gray-800 border border-slate-200 dark:border-gray-700 rounded-2xl shadow-sm p-8 text-center space-y-4">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-gray-400">
                Calculator
            </p>

            <p class="text-lg text-slate-600 dark:text-gray-300">
                {{ $x }} + {{ $y }}
            </p>

            <p class="text-5xl font-bold text-indigo-600 dark:text-indigo-400">
                = {{ $result }}
            </p>

            <p class="text-sm text-slate-500 dark:text-gray-400">
                The result of {{ $x }} + {{ $y }} is {{ $result }}.
            </p>
        </div>
    </main>
</body>
</html>
