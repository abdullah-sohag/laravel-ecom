@extends('master')

@section('title', 'Register' )

@section('content')

<main>
    <div class="container">
    
        <div class="row justify-content-center secondary-bg shadow rounded my-5">
    
            <div class=" d-hide d-lg-block col-lg-6">
                <div class=" w-100 h-100">
                    <img class=" img-full" src="/img/undraw_posting_photo.svg" alt="">
                </div>
            </div>
            <div class="col-11 col-lg-6">
    
    
    
                <div class=" d-flex justify-content-center align-items-center flex-column gap-4 p-5">
    
                    <h1 class=" kodchasan-medium fs-20 primary-color">Create an Account</h1>
    
    
    
                    <form method="POST" action="{{route('register')}}"
                        class=" d-flex flex-column align-items-center justify-content-center gap-3 w-100">
                        @csrf
                        <div class="row w-100">
                            <div class="">
                                <div class=" input-group w-100">
                                    <input class=" kodchasan-regular fs-14 py-2 px-3 rounded-pill border-0 w-100"
                                        type="text" name="name" placeholder="Name">
    
    
                                    @error('name') <p class=" alert-danger textdanger m-2">{{$message}}</p> @enderror
    
                                </div>
                            </div>
                        </div>

                        <div class="row w-100">
                            <div class="">
                                <div class=" input-group w-100">
                                    <input class=" kodchasan-regular fs-14 py-2 px-3 rounded-pill border-0 w-100" type="text" name="username"
                                        placeholder="User Name">
                            
                            
                                    @error('username') <p class=" alert-danger textdanger m-2">{{$message}}</p> @enderror
                            
                                </div>
                            </div>
                        </div>
                        
    
                        <div class="row w-100">
                            <div class="">
                                <div class=" input-group w-100">
                                    <input class=" kodchasan-regular fs-14 py-2 px-3 rounded-pill border-0 w-100"
                                        type="email" name="email" placeholder="Email Name">
                                        @error('email') <p class=" alert-danger textdanger m-2">{{$message}}</p> @enderror
                                </div>
                            </div>
                        </div>
    
                        <div class="row w-100 g-3">
                            <div class=" col-sm-6">
                                <div class=" input-group w-100">
                                    <input class=" kodchasan-regular fs-14 py-2 px-3 rounded-pill border-0 w-100"
                                        type="password" name="password" placeholder="Password">
                                        @error('password') <p class=" alert-danger textdanger m-2">{{$message}}</p> @enderror
                                </div>
                            </div>
    
                            <div class="col-sm-6">
                                <div class=" input-group w-100">
                                    <input class=" kodchasan-regular fs-14 py-2 px-3 rounded-pill border-0 w-100"
                                        type="password" name="password_confirmation" placeholder="Password Confirm">
                                        @error('password_confirmation') <p class=" alert-danger textdanger m-2">{{$message}}</p> @enderror
                                </div>
                            </div>
    
                        </div>
    
    
    
                        <div class=" input-group d-flex justify-content-center align-items-center gap-3 fs-14 kodchasan-medium mt-2">
                                        <input type="checkbox" name="remember" class=" che" >
                                        <label class=" primary-color" for="">Remember me</label>
                                    </div>
    
                        <div class=" input-group center-flex mt-2">
                            <input class=" fs-14 btn bg-primary kodchasan-medium text-white py-2 px-3 shadow-sm"
                                type="submit" value="Register">
                        </div>
    
                        <hr class=" text-info w-100">
    
                    </form>
    
    
    
                    <a href="{{ route('google.redirect') }}" class=" center-flex gap-2 bg-warning px-5 py-2 shadow-sm rounded-pill un-link">
                        <svg style="fill:var(--primary-color);" xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                            viewBox="0 0 488 512">
                            <path
                                d="M488 261.8C488 403.3 391.1 504 248 504 110.8 504 0 393.2 0 256S110.8 8 248 8c66.8 0 123 24.5 166.3 64.9l-67.5 64.9C258.5 52.6 94.3 116.6 94.3 256c0 86.5 69.1 156.6 153.7 156.6 98.2 0 135-70.4 140.8-106.9H248v-85.3h236.1c2.3 12.7 3.9 24.9 3.9 41.4z" />
                        </svg>
    
                        <span class=" fs-14 kodchasan-medium text-white">Log in With Google</span>
                    </a>
    
                    <hr class=" text-info w-75">
    
                    <div>
                        <div class=" text-center"><a href="{{route('password.request')}}" wire:navigate class=" un-link kodchasan-regular fs-14">Forget Password?</a>
                        </div>
                        <div class=" text-center"><a href="{{route('login')}}" wire:navigate class=" un-link kodchasan-regular fs-14">Log in Acount!</a>
                        </div>
                    </div>
    
                </div>
    
    
    
            </div>
    
        </div>
    
    </div>
</main>

@endsection