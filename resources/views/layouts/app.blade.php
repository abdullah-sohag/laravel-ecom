<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? config('app.name') }} @stack('D_title')</title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/sweetalert2.min.css" />
    <link rel="stylesheet" href="/css/splide.min.css" />
    <link rel="stylesheet" href="/css/style.css">
    <script src="/js/splide.min.js"></script>
    <script src="/js/sweetalert2.all.min.js"></script>
    <script src="/js/typed.umd.js"></script>
    <script src="/js/static.js"></script>

    <!-- meta tags -->
        @stack('meta_tags')
    <!-- -/ meta tags -->

    @livewireStyles
</head>

<style>
    .amount::before {
        content: 'TK ';
    }
</style>

<body class="theme position-relative">
   
    <!-- up layer -->
    <livewire:utility.up_layer />
    <!-- -/ up layer -->

    <!-- focus layer -->
    <div id="focusLayer" onclick="uplayerEvent(this)" class="position-absolute pointer d-hide"></div>
    <!-- -/ focus layer -->

    <!-- header -->
    
    <livewire:section.header />
    
    <!-- -/header -->
    
    
        {{ $slot }}
    

    <!-- footer -->
    <livewire:section.footer />
    <!-- -/ footer -->

    @livewireScripts

    
    @stack('scripts')
    <script src="/js/bootstrap.min.js"></script>
    <script src="/js/header.js"></script>
    <script src="/js/main.js"></script>
    <script>
        document.addEventListener('swal.alete', e=>{
            Swal.fire({
                title: e.detail.title,
                text: e.detail.message,
                icon: e.detail.icon
            })
        })
    </script>
    
</body>

</html>