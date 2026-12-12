<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('page-title', 'Dashboard') - SIAK Rejoyoso</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gray-100">

<div
    x-data="{
        sidebarOpen:false,
        init(){
            this.sidebarOpen = window.innerWidth >= 1024;
        }
    }"
    class="flex h-screen overflow-hidden"
>

    @include('admin.layouts.sidebar')

    <div
        x-show="sidebarOpen"
        x-cloak
        @click="sidebarOpen=false"
        class="fixed inset-0 bg-black/50 z-20 lg:hidden"
    ></div>

    <div class="flex-1 flex flex-col overflow-hidden">

        @include('admin.layouts.navbar')

        <main class="flex-1 overflow-y-auto p-6">

            @if(session('status'))
                <div class="mb-4 rounded-lg bg-green-50 border border-green-200 p-4">
                    {{ session('status') }}
                </div>
            @endif

            @yield('content')

        </main>

        @include('admin.layouts.footer')

    </div>

</div>

</body>
</html>