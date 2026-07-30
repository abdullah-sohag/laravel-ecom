<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="theme-color" content="#06a3da">
    <link rel="manifest" href="{{ asset('manifest.json')}}">
    <link rel="apple-touch-icon" href="{{ asset('img/icon/192.png') }}">

    <title>{{ $title ?? config('app.name') }} @stack('D_title')</title>
    
    
    
    
    <style>
        .d-hide {
            display: none !important;
        }
    </style>
    
    <!-- google fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Kodchasan:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;1,200;1,300;1,400;1,500;1,600;1,700&display=swap"
      rel="stylesheet"
    />
    <!-- -/ google fonts -->

    <link rel="stylesheet" href="/css/swiper-bundle.min.css" />
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/sweetalert2.min.css" />
    {{-- <link rel="stylesheet" href="/css/splide.min.css" /> --}}
    <link rel="stylesheet" href="/css/style.css">
    <script src="/js/swiper-bundle.min.js"></script>
    {{-- <script src="/js/splide.min.js"></script> --}}
    <script src="/js/sweetalert2.all.min.js"></script>
    <script src="/js/typed.umd.js"></script>
    

    <!-- meta tags -->
        @stack('meta_tags')
    <!-- -/ meta tags -->

    <!-- One signal -->
    <script src="https://cdn.onesignal.com/sdks/web/v16/OneSignalSDK.page.js" defer></script>
    <script>
        window.OneSignalDeferred = window.OneSignalDeferred || [];
      OneSignalDeferred.push(async function(OneSignal) {
        await OneSignal.init({
          appId: "{{ env('ONESIGNAL_APP_ID') }}",
          safari_web_id: "{{ env('ONESIGNAL_SAFARI_WEB_ID') }}",
          notifyButton: {
            enable: true,
          },
          allowLocalhostAsSecureOrigin: true,
        });
      });
    </script>
    <!-- -/ One signal -->

    @livewireStyles
</head>

<style>

    .amount::before {
        content: 'TK ';
        color: var(--primary-color)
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




    <script>

        const Pwa = {
            deferredInstall:null,
            init(){
                if('serviceWorker' in navigator){
                        navigator.serviceWorker.register('/sw.js',{
                        updateViaCache: 'none',
                        scope: '/'
                    })
                    .then(e=>{
                        console.log('SW Register')
                        console.log(`event = ${JSON.stringify(e)}`)
                    }).catch(err => {
                        console.log('SW Registation Failed')
                        console.log(`err = ${err}`)
                    })
                
                }
            }
        }
        
        
        
        const pwbtn = document.querySelector('#pwainbtn')
        const installBtn = document.querySelector('#installBtn')
        const pwa_thankyoupage_prompt = document.querySelector('#pwa_prompt_thankyoupage')
        
        window.addEventListener('beforeinstallprompt', (ev)=>{        
            ev.preventDefault()
            Pwa.deferredInstall = ev
            if (pwa_thankyoupage_prompt) {                
                pwa_thankyoupage_prompt.classList.toggle('d-hide')
            }
            if (installBtn) {                
                installBtn.classList.toggle('d-hide')
            }
            if (pwbtn) {                
                pwbtn.classList.toggle('d-hide')
            }
        })
        
        if (pwbtn) {
            
            pwbtn.addEventListener('click',(e)=>{        
                if (Pwa.deferredInstall) {            
                    Pwa.deferredInstall.prompt()            
                }else{
                // console.log(Pwa)
                    alert('PWA is not support in this browser')
                }
            }) 
        }

        installBtn.addEventListener('click',(e)=>{        
            if (Pwa.deferredInstall) {            
                Pwa.deferredInstall.prompt()            
            }else{
            // console.log(Pwa)
                alert('PWA is not support in this browser')
            }
        })       
        
        window.addEventListener('appinstalled', (e)=>{  
            if (pwa_thankyoupage_prompt) {                
                pwa_thankyoupage_prompt.classList.toggle('d-hide')
            }      
            if (installBtn) {                
                installBtn.classList.toggle('d-hide')
            }      
            if (pwbtn) {                
                pwbtn.classList.toggle('d-hide')
            }      
        })       
        
        document.addEventListener('DOMContentLoaded', Pwa.init)




        // const offLIneMsg = document.querySelector('#offLIneMsg')
        window.addEventListener('offline', (e) => {
            
            // window.location.href = '/offline'           
        });
        
        // window.addEventListener('online', (e) => {
        //     offLIneMsg.classList.add('d-hide')
        // });
    </script>
    
    
    <script src="/js/bootstrap.min.js"></script>
    <script src="/js/header.js"></script>
    <script src="/js/main.js"></script>
    <script>
        document.addEventListener('swal.msg', e=>{
            Swal.fire({
                title: e.detail.title,
                text: e.detail.message,
                icon: e.detail.icon
            })
        })
    </script>
    
</body>

</html>