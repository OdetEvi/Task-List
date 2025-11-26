<!DOCTYPE html>
<html lang="en">
    
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="//unpkg.com/alpinejs" defer></script>
    <style type="text/tailwindcss">
        .btn {
          @apply rounded-md px-2 py-1 text-center font-medium text-slate-700 shadow-sm ring-1 ring-slate-700/10 hover:bg-slate-50
        }
    
        .link {
          @apply font-medium text-gray-700 underline decoration-pink-500
        }
        label {
          @apply block uppercase text-slate-700 mb-2
        }
        input , textarea {
            @apply border border-slate-300 rounded-md block w-full appearance-none 
            shadow-sm py-2 px-3 text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent
         }
         .error {
            @apply text-red-500 text-sm
         }
          </style>
    <title>Laravel 10 Tasks List app</title>
    @yield('styles')
</head>

<body class="container mx-auto mt-10 mb-10 max-w-lg">

    <h1 class="text-2xl font-bold mb-4">@yield('title')</h1>
    <div x-data="{ flash: true }">
      @if (session('success'))
          
        <div x-show="flash"
        class="relative mb-19 rounded border border-green-400 bg-green-100
         text-green-700 txt-lg p-4" role="alert">
         <strong class="font-bold">Success!</strong>
         <div>{{ session('success') }}</div> 

         <span class="absolute top-0 bottom-0 right-0 px-4 py-3">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
            stroke-width="1.5" @click="flash= false" x-transition
            stroke="currentColor" class="h-6 w-6 cursor-pointer">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
          </svg>
          </span>
         </div> 
         @endif 
        @yield('content') 
      </div>
</body>
</html>
