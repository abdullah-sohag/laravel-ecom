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



                <div class=" d-flex justify-content-center align-items-center flex-column gap-4 p-5">

                    <h1 class=" kodchasan-medium fs-20 primary-color">Change password</h1>


                    @if (session('status'))
                    <p class=" text-info kodchasan-bold fs-16">{{session('status')}}</p>
                    @endif

                    <form action="{{route('user-password.update')}}" method="post"
                        class=" d-flex flex-column align-items-center justify-content-center gap-3 w-100">
                        @method('PUT')
                        @csrf
                        <div class="row w-100">
                            <div class="">
                                <div class=" input-group w-100">
                                    <input class=" kodchasan-regular fs-14 py-2 px-3 rounded-pill border-0 w-100"
                                        type="password" placeholder="Old password" name="current_password">

                                    @error('current_password') <p
                                        class="alart alert-danger text-danger kodchasan-medium fs-16">{{$message}}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row w-100">
                            <div class="">
                                <div class=" input-group w-100">
                                    <input class=" kodchasan-regular fs-14 py-2 px-3 rounded-pill border-0 w-100"
                                        type="password" placeholder="new password" name="password">

                                    @error('password') <p class="alart alert-danger text-danger kodchasan-medium fs-16">
                                        {{$message}}</p> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row w-100">
                            <div class="">
                                <div class=" input-group w-100">
                                    <input class=" kodchasan-regular fs-14 py-2 px-3 rounded-pill border-0 w-100"
                                        type="password" name="password_confirmation" placeholder="Confirm password">

                                    @error('password_confirmation') <p
                                        class="alart alert-danger text-danger kodchasan-medium fs-16">{{$message}}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>


                        <div class=" input-group center-flex ">
                            <input class=" fs-14 btn bg-primary kodchasan-medium text-white py-2 px-3 shadow-sm"
                                type="submit" value="Change Password">
                        </div>

                        <hr class=" text-info w-100">

                    </form>





                    <hr class=" text-info w-75">

                    <div>
                        <div class=" text-center"><a href="{{route('password.request')}}" wire:navigate class=" un-link kodchasan-regular fs-14">Forget
                                Password?</a></div>
                        <div class=" text-center"><a href="{{route('register')}}" wire:navigate class=" un-link kodchasan-regular fs-14">Create
                                Acount!</a></div>
                    </div>

                </div>



            </div>

        </div>

    </div>

</main>
@endsection

