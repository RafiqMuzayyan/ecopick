<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Home</title>
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/selected-map.js', 'resources/js/preview-foto.js'] )
</head>
<body class=" min-h-screen">
    <x-sweet-alert />
    <div class="px-6 pb-6 max-w-350 mx-auto">
        <x-landing-page.topbar/>
        <main class="">
           <x-landing-page.hero/>
           <x-landing-page.adukan/>
           <x-landing-page.contact/> 
        </main>
    </div>
    <x-landing-page.footer/>
</body>
</html>