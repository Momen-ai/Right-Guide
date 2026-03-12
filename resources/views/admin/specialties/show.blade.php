<x-dashboard>

    <div class="row g-0 border rounded overflow-hidden flex-md-row mb-4 shadow-sm h-md-250 position-relative">
        <div class="col p-4 d-flex flex-column position-static">
            
            <h3 class="d-inline-block mb-2 text-primary-emphasis">{{ $specialty->name }}</h3>
        </div>

            <div class="col-auto p-3">

            <div class="row" style="width: 420px">
                {{-- @dd($specialty->images) --}}
                @if ($specialty->image)
                    <div class="col-6 mb-3">
                        <img src="{{asset('image/' . $specialty->image->image_path)}}" alt="">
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

