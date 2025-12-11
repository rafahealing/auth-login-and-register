<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100">

    <div class="flex flex-col items-center justify-center min-h-screen px-4">

        <h1 class="text-4xl font-bold mb-4 text-gray-800">
            Selamat Datang 👋
        </h1>

        <p class="text-gray-600 text-center max-w-md mb-6">
            Ini adalah halaman welcome simple untuk project Laravel kamu.
            Silakan login atau register untuk melanjutkan.
        </p>

        <div class="flex space-x-4">
            <a href="{{ route('login') }}"
               class="px-6 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700">
                Login
            </a>

            <a href="{{ route('register') }}"
               class="px-6 py-2 bg-gray-200 text-gray-800 rounded-lg shadow hover:bg-gray-300">
                Register
            </a>
        </div>

    </div>

</body>
</html>
