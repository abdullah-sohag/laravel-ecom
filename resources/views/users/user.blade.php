@extends('master')

@section('title', 'Users' )

@section('content')
<main>

   

    
    {{-- email verify --}}
    
        {{-- @if (auth()->user() && Auth::user()->email_verified_at == null)
        <a class="nav-link" href="{{route('verification.notice')}}">verify maill</a>
        @endif

        <br>

        <div>
            @auth
            <b>{{ auth()->user()->name }}</b>
                <a class=" text-black" href="{{route('userVE')}}">Mail Page</a>
            @endauth
        </div> --}}
        {{-- -/ email verify --}}


        


    <section class=" container">
        <div class=" row">
            <div class=" col">
                <div class=" kodchasan-bold fs-head text-center">Profile</div>
            </div>
        </div>

        <div class=" row">
            <div class=" col">
                
                @auth
                <div class=" card-body">
                    <div class=" center-flex flex-column">
                        <div class=" card-img w-25 h-25">
                            @if (auth()->user()->image)
                                <img class="img-full rounded-circle" src="{{asset('storage/'.auth()->user()->image)}}" alt="">
                            @else
                                <img class="img-full rounded-circle" src="/img/undraw_profile.svg" alt="">
                            @endif
                        </div>

                        <div class=" d-flex flex-column gap-2">

                            <div class=" kodchasan-regular fs-18">
                                <b>Name : </b> <samp>{{auth()->user()->name}}</samp>
                            </div>
                            <div class=" kodchasan-regular fs-18">
                                <b>User Name : </b> <samp>{{auth()->user()->username}}</samp>
                            </div>
                            <div class=" kodchasan-regular fs-18">
                                <b>User Email : </b> <samp>{{auth()->user()->email}}</samp>

                                @if (auth()->user() && Auth::user()->email_verified_at == null)
                                    <a class=" d-inline-block text-decoration-none" href="{{route('verification.notice')}}">verify maill</a>
                                @else
                                    <span>veryfied</span>
                                @endif

                            </div>
                            <div class=" kodchasan-regular fs-18">
                                <b>User Phone : </b> <samp>{{auth()->user()->phone}}</samp>
                            </div>
                            <div class=" kodchasan-regular fs-18">
                                <b>Role : </b> 
                                @if (auth()->user()->role === 'u')                                    
                                    <samp>User</samp>
                                @elseif(auth()->user()->role === 'a')
                                    <samp>Admin</samp>
                                @elseif(auth()->user()->role === 'e')
                                    <samp>editor</samp>
                                @elseif(auth()->user()->role === 's')
                                    <samp>superadmin</samp>
                                @endif
                            </div>

                            <div>
                                <a href="{{route('change.password')}}">Change Password</a>
                            </div>

                            <div>
                                <a href="{{route('change.profile')}}">Edit profile</a>
                            </div>

                            <div>
                                {{-- two factor --}}
                                @if (auth()->user())
                                <div>
                                
                                    @if (auth()->user()->two_factor_confirmed_at)
                                    <h5>two factor authentication is enable</h5>
                                    @foreach (auth()->user()->recoveryCodes() as $item)
                                    <h6>{{$item}}</h6>
                                    @endforeach
                                    <br><br>
                                    <form action="{{route('two-factor.enable')}}" method="post">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit">Disabled</button>
                                    </form>
                                    @elseif (auth()->user()->two_factor_secret)
                                    <b>confirm</b>
                                    <div>
                                        {!! auth()->user()->twoFactorQrCodeSvg() !!}
                                    </div>
                                    <br><br>
                                    <br><br>
                                    <form action="{{route('two-factor.confirm')}}" method="post">
                                        @csrf
                                        <div>
                                            <label for="code">code</label>
                                            <input type="text" name="code" required>
                                            @error('code') <p class=" alert-danger textdanger m-2">{{$message}}</p> @enderror
                                        </div>
                                        <button type="submit">Confirmed</button>
                                    </form>
                                    <br><br>
                                    @else
                                    <form action="{{route('two-factor.enable')}}" method="post">
                                        @csrf
                                        <h5>two factor authentication is Disabled</h5>
                                        <button type="submit">Enable two factor</button>
                                    </form>
                                    @endif
                                </div>
                                @endif
                                {{-- -/two factor --}}
                            </div>

                        </div>
                    </div>
                </div>
                @endauth

                <div class=" card-footer center-flex">
                    @guest
                    <div>
                        <a href="{{route('login')}}">login</a>
                        <a href="{{route('register')}}">Register</a>
                    </div>
                    @else
                    <form action="{{route('logout')}}" method="POST">
                        @csrf
                        <button type="submit">Logout</button>
                    </form>
                    @endguest
                </div>
            </div>
        </div>
    </section>
</main>
@endsection