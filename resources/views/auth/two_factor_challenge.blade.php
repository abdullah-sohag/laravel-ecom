@extends('master')

@section('title', 'Home' )

@section('content')
<main>
    <form action="{{route('two-factor.login')}}" method="post">
        @csrf
        <div>
            <label for="code">{{__('Code')}}</label> <br><br>
            <input type="text" name="code">
            <br>
            @error('code')
            <b>{{$message}}</b>
            @enderror
        </div>
        <br>
        <button type="submit">{{__('Submit')}}</button>
    </form>
    <form action="{{route('two-factor.login')}}" method="post">
        @csrf
        <div>
            <label for="recovery_code">{{__('Recovery')}}</ label> <br><br>
                <input type="text" name="recovery_code">
                <br>
                @error('recovery_code')
                <b>{{$message}}</b>
                @enderror
        </div>
        <br>
        <button type="submit">{{__('Submit')}}</button>
    </form>
</main>
@endsection