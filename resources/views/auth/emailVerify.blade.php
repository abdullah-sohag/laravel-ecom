@extends('master')

@section('title', 'Email Verify' )

@section('content')
<main>
    <form action="{{route('verification.send')}}" method="POST">
        @csrf
        <button type="submit">
            @if (session('status') == 'verification-link-sent')
            resent mail verify
            @else
            sent mail verify
            @endif
        </button>
    </form>
</main>
@endsection