<x-dashboard>

    <div class="row g-0 border rounded overflow-hidden flex-md-row mb-4 shadow-sm h-md-250 position-relative">
        <div class="col p-4 d-flex flex-column position-static"> <h3
                class="d-inline-block mb-2 text-primary-emphasis">{{ $hospital->name }}</h3>
            <h6 class="mb-0">{{ $hospital->address }}</h6>
            <h6 class="mb-0">{{ $hospital->beds }}</h6>
            <div class="mb-1 text-body-secondary">{{ $hospital->builder_year }}</div>
            <p class="card-text mb-auto">{{ $hospital->bio }}</p> <a href="#" class="icon-link gap-1 icon-link-hover stretched-link">
                Continue reading
                <svg class="bi" aria-hidden="true">
                    <use xlink:href="#chevron-right"></use>
                </svg> </a>
        </div>

            <div class="col-auto p-3">

            <div class="row" style="width: 420px">
                {{-- @dd($hospital->images) --}}
                @if ($hospital->image)
                    <div class="col-6 mb-3">
                        <img src="{{asset('image/' . $hospital->image->image_path)}}" alt="">
                    </div>
                @else
                    <div class="col-6 mb-3">
                        <img src="{{asset('front/images/article-2.png')}}" alt="">
                    </div>
                @endif
            </div>

        </div>

    </div>
</div>

</x-dashboard>

