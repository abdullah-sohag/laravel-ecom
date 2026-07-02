<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/style.css">
    <title>Document</title>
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