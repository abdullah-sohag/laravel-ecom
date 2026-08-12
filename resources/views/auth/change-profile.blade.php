@extends('master')

@section('title', 'Users' )

@section('content')

<main>
    <section class=" container mt-4 profile_edit">
        <div class=" row">
            <div class=" col">
                <form action="{{route('update.profile')}}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="form-group">
                        <label class=" kodchasan-regular fs-18">Name</label>
                        <input type="text" class="form-control" name="profile_name" value="{{old('profile_name')}}" placeholder="{{auth()->user()->name}}" >
                        @error('profile_name')
                        <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class=" kodchasan-regular fs-18">User Name</label>
                        <input type="text" class="form-control" name="username" value="{{old('username')}}" placeholder="{{auth()->user()->username}}">
                        @error('username')
                        <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class=" kodchasan-regular fs-18">Email</label>
                        <input type="text" class="form-control" name="email" value="{{old('email')}}" placeholder="{{auth()->user()->email}}">
                        @error('email')
                        <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class=" kodchasan-regular fs-18">Phone</label>
                        <input type="text" class="form-control" name="phone"  value="{{old('phone')}}" placeholder="{{auth()->user()->phone}}">
                        @error('phone')
                        <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class=" kodchasan-regular fs-18">Profile image</label>
                        <input type="file" class="form-control" name="profile_img" value="{{old('profile_img')}}" >
                        @error('profile_img')
                        <p class=" text-danger fs-16 kodchasan-bold"> {{$message}} </p>
                        @enderror
                    </div>

                    <br>

                    <div class="form-group">
                        <input type="submit" value="Update">
                    </div>

                </form>
            </div>
        </div>
    </section>
</main>

@endsection