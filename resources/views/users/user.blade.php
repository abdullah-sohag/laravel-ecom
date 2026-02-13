@extends('master')

@section('title', 'Users' )

@section('content')
<main>

    <h1>Users</h1>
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

    
    {{-- email verify --}}
    
        @if (auth()->user() && Auth::user()->email_verified_at == null)
        <a class="nav-link" href="{{route('verification.notice')}}">verify maill</a>
        @endif

        <br>

        <div>
            @auth
            <b>{{ auth()->user()->name }}</b>
                <a class=" text-black" href="{{route('userVE')}}">Mail Page</a>
            @endauth
        </div>
        {{-- -/ email verify --}}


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
                <button type="submit">Enable</button>
            </form>
            @endif
        </div>
        @endif
    {{-- -/two factor --}}
</main>
@endsection