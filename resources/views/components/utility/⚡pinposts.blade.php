<?php

use Livewire\Component;
use App\Models\post;

new class extends Component
{
    public function pinePosts(){
        return post::where('is_active',true)
        ->where('pin', true)
        ->inRandomOrder()
        ->limit(4)
        ->get();
    }
};
?>

<section class="container pt-2">
    <div class="p-2">
        <span class="kodchasan-medium h3 primary-color">Pine Postss</span>
    </div>
    <div class="row justify-content-center">
        <div id="pinPost" class="splide" role="group" aria-label="Splide Basic HTML Example">
            <div class="splide__track">
                <ul class="splide__list">
                    @foreach ($this->pinePosts() as $item)
                    <li class="splide__slide">
                        <div class="card-body m-auto">
                            <div class="card-img blog_card_img overflow-hidden position-relative">
                                {{-- <img class="img-full" src="{{route('img',$item->photo)}}" alt="" /> --}}
                                <img class=" img-full" src="{{ asset($item->photo)}}" alt="">

                                <div
                                    class="blog_card_meta position-absolute secondary-bg primary-color p-2 kodchasan-regular">
                                    <span class="fw-bold fs-18">{{$item->postcategory?->name}} </span>
                                    <span class="fs-18">{{Carbon\Carbon::parse($item->created_at)->format('d M Y')}}
                                    </span>
                                    <span class="fs-18">BY <b>{{$item->user?->name}}</b></span>
                                </div>
                            </div>

                            <div class="card-body">
                                <a class="d-block un-link primary-color kodchasan-bold h2"
                                    href="{{route('single.post', $item->slug)}}">{{$item->title}}</a>

                                <p class="kodchasan-regular fs-18 primary-color">
                                    {!! Str::limit($item->content, 210, '...') !!}
                                </p>
                            </div>
                        </div>
                    </li>
                    @endforeach

                </ul>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        new Splide("#pinPost", {
                type: "loop",
                perPage: 2,
                perMove: 1,
                drag: "free",
                autoplay: true,
                gap: "1rem",
                breakpoints: {
                  769: {
                    perPage: 1,
                  },
                },
              }).mount();
    </script>
    @endpush
</section>