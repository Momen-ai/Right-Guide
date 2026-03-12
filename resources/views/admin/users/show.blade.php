{{-- <x-dashboard>

    <div class="row g-0 border rounded overflow-hidden flex-md-row mb-4 shadow-sm h-md-250 position-relative">
        <div class="col p-4 d-flex flex-column position-static">
            <h3 class="d-inline-block mb-2 text-primary-emphasis">{{ $doctor->name }}</h3>

            <p class="text-muted mb-2">
                <strong>Specialty:</strong>
                {{-- {{ $doctor->specialty_id->name }} --}}
                {{-- {{ $doctor->specialty->name }}

            </p>


            <p class="card-text mb-auto">{{ $doctor->bio }}</p> <a href="#"
                class="icon-link gap-1 icon-link-hover stretched-link">
                Continue reading
                <svg class="bi" aria-hidden="true">
                    <use xlink:href="#chevron-right"></use>
                </svg> </a>
        </div>



        <div class="col-auto p-3">

            <div class="row" style="width: 420px">

                @if ($doctor->image)
                    <div class="col-6 mb-3">
                        <img src="{{ asset('image/' . $doctor->image->image_path) }}" alt="">
                    </div>
                @else
                    <div class="col-6 mb-3">
                        <img src="{{ asset('front/images/article-2.png') }}" alt="">
                    </div>
                @endif
            </div>

        </div>

    </div>
    </div>

</x-dashboard>  --}}

<x-dashboard>

    <div class="row g-0 border rounded overflow-hidden flex-md-row mb-4 shadow-sm h-md-250 position-relative">
        <div class="col p-4 d-flex flex-column position-static">
            <h3 class="d-inline-block mb-2 text-primary-emphasis">{{ $user->name }}</h3>

            <p class="text-muted mb-2">
                <strong>Email:</strong> {{ $user->email }}
            </p>

            <p class="text-muted mb-2">
                <strong>Phone:</strong> {{ $user->phone }}
            </p>

            <p class="text-muted mb-2">
                <strong>Role:</strong> {{ $user->role }}
            </p>


            <a href="#" class="icon-link gap-1 icon-link-hover stretched-link">
                Continue reading
                <svg class="bi" aria-hidden="true">
                    <use xlink:href="#chevron-right"></use>
                </svg>
            </a>
        </div>

        <div class="col-auto p-3">
            <div class="row" style="width: 420px">
                @if ($user->image)
                    <div class="col-6 mb-3">
                        <img src="{{ asset('image/' . $user->image->image_path) }}" alt="User Image">
                    </div>
                @else
                    <div class="col-6 mb-3">
                        <img src="{{ asset('front/images/article-2.png') }}" alt="Default User Image">
                    </div>
                @endif
            </div>
        </div>
    </div>

</x-dashboard>

