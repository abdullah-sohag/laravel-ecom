@extends('master')

@section('title', 'Home' )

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



                <div class=" d-flex justify-content-center align-items-center flex-column gap-4 p-5 my-5">

                    <h1 class=" kodchasan-medium fs-20 primary-color">Confirm Your Password?</h1>

                    <form action="{{route('password.confirm')}}" method="post"
                        class=" d-flex flex-column align-items-center justify-content-center gap-3 w-100">
                        @csrf
                        <div class="row w-100">
                            <div class="">
                                <div class=" input-group w-100">
                                    <input class=" kodchasan-regular fs-14 py-2 px-3 rounded-pill border-0 w-100"
                                        type="password" placeholder="Password" name="password">
                                </div>
                                @error('password')
                                <p class=" text-danger kodchasan-regular fs-14">{{$message}}</p>
                                @enderror
                            </div>
                        </div>






                        <div class=" input-group center-flex ">
                            <input class=" fs-14 btn bg-primary kodchasan-medium text-white py-2 px-3 shadow-sm"
                                type="submit" value="Confirm Password">
                        </div>

                        <hr class=" text-info w-100">

                    </form>



                </div>



            </div>

        </div>

    </div>

</main>
@endsection