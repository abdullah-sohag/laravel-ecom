@extends('master')

@section('title', 'Home' )
    
@section('content')
    <main>
        @guest
        <div>
            <a href="{{route('login')}}" wire:navigate>login</a>
            <a href="{{route('register')}}" wire:navigate>Register</a>
        </div>
        @else
        <form action="{{route('logout')}}" method="POST">
            @csrf
            <button type="submit">Logout</button>
        </form>
        @endguest
    </main>
@endsection