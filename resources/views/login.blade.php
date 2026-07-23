<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>login</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'] )
</head>
<body class=" w-full flex h-screen  bg-cover bg-center">

   <div class="w-full  flex items-center justify-center p-2">
        <div class="absolute top-0 left-0 flex items-center gap-2 px-10 py-10 w-full">
            <h1 class="font-bold text-3xl text-primary">Eco<span class="text-black">Pick</span></h1>
        </div>
        <form 
            method="POST"
            action="{{ route('login.submit') }}"
            class="px-6 lg:px-10 flex flex-col rounded-xl gap-2 lg:gap-4 py-10 mt-8 lg:mt-0 lg:py-17 bg-white/50 backdrop-blur-sm my-shadow w-fit"
        >
            @csrf
            <div class=" mb-4 lg:mb-6">
                <h1 class=" font-bold text-4xl lg:text-5xl text-black mb-2 ">Masuk ke Sistem</h1>
                <p class=" text-sm">Masukkan Username dan Password </p>
            </div>
            
            <div class="flex flex-col gap-4 lg:w-100">
                <x-form-item label="Username" name="username" type="text" />
                <x-form-item label="Password" name="password" type="password" />
            </div>
            <button 
                type="submit"
                class="bg-primary text-white font-semibold py-3 rounded-md hover:bg-primary/90 transition-colors cursor-pointer mt-4"
            >
                MASUK
            </button>   
            
        </form>
   </div>

</body>
</html>