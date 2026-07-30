<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/style.css">
    <!-- google fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Kodchasan:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;1,200;1,300;1,400;1,500;1,600;1,700&display=swap"
        rel="stylesheet" />
    <!-- -/ google fonts -->
    <title>NanDhonik</title>
</head>
<body>
    
    <main>
        <div class=" container">
            <div class=" vh-100">
                <h1 class="offline_head text-center">Your Workspace Is Temporarily Offline</h1>
                <div class=" w-100 h-50">
                    <img class=" img-full" src="/img/offline.png" alt="">
                </div>
                <div class=" text-center"><a href="/" class="btn btn-primary kodchasan-regular ">refresh</a></div>
            </div>
        </div>
    </main>
    <script>
        window.addEventListener('online', (e) => {
            console.log('online')
            window.location.href = '/'
            // window.location.reload();
        });
    </script>
    <script src="/js/bootstrap.min.js"></script>
</body>
</html>