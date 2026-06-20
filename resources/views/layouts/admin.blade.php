<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? config('app.name') }}</title>
    <style>
        .d-hide {
            display: none !important;
        }
    </style>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/sweetalert2.min.css" />
    <link rel="stylesheet" href="/css/splide.min.css" />
    <link rel="stylesheet" href="/css/style.css">
    <link rel="stylesheet" href="/css/dashboardStyle.css">
    <link rel="stylesheet" href="/css/quill.snow.css">

    <script src="/js/splide.min.js"></script>
    <script src="/js/typed.umd.js"></script>
    <script src="/js/sweetalert2.all.min.js"></script>
    <script src="/js/quill.js"></script>

    @livewireStyles
</head>

<body class="theme container-fluid">
    <!-- up layer -->
    <livewire:utility.up_layer />
    <!-- -/ up layer -->

    <!-- focus layer -->
    <div id="focusLayer" onclick="uplayerEvent(this)" class="position-absolute pointer d-hide"></div>
    <!-- -/ focus layer -->


    <main class=" row secondary-bg">

        <!-- sidebar -->
        <livewire:section.admin.sidbar />
        <!-- -/ sidebar -->

        <!-- content -->
        <div id="contents" class="col-9 col-md-8 col-lg-9">

            <!-- header -->
            <livewire:section.admin.header /> 
            <!-- -/ header -->

            {{ $slot }}

        </div>
        <!-- -/ content -->

    </main>
    @livewireScripts



    <script src="/js/header.js"></script>
    <script src="/js/bootstrap.min.js"></script>
    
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