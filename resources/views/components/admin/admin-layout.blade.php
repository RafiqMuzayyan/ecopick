<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Dashboard</title>
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/logout-confirm-modal.js'] )
    @stack('styles')
</head>
<body class="flex">
    <x-sweet-alert />
    <x-admin.sidebar />
    <main class="max-w-350 mx-auto flex-1 flex flex-col gap-4 w-full h-fit p-2">
        @if (isset($header))
            <div class="py-7.5 ">
                {{ $header }}
            </div>
        @endif
        {{ $slot }}
    </main>
@stack('scripts')    
</body>
</html>