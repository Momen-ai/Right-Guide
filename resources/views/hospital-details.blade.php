@extends('main')
@section('content')
    <div class="body-content hospital-details-page">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('home') }}">
                            <span class="px-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20.02" height="19.998"
                                    viewBox="0 0 20.02 19.998">
                                    <g id="vuesax_bulk_home-2" data-name="vuesax/bulk/home-2"
                                        transform="translate(-621.99 -190.002)">
                                        <g id="home-2">
                                            <path id="Vector"
                                                d="M18.05,4.818,12.29.788A4.853,4.853,0,0,0,6.8.918L1.79,4.828A5.153,5.153,0,0,0,0,8.468v6.9A4.631,4.631,0,0,0,4.62,20H15.4a4.622,4.622,0,0,0,4.62-4.62V8.6A5.1,5.1,0,0,0,18.05,4.818Z"
                                                transform="translate(621.99 190.002)" fill="#e2e2e2" />
                                            <path id="Vector-2" data-name="Vector"
                                                d="M.75,4.5A.755.755,0,0,1,0,3.75v-3A.755.755,0,0,1,.75,0,.755.755,0,0,1,1.5.75v3A.755.755,0,0,1,.75,4.5Z"
                                                transform="translate(631.25 202.25)" fill="#05060f" />
                                        </g>
                                    </g>
                                </svg>
                            </span>
                            <span>الرئيسية</span>
                        </a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('hospitals') }}">
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="6.811" height="12.121"
                                    viewBox="0 0 6.811 12.121">
                                    <path id="Arrow_-_Right" data-name="Arrow - Right" d="M10,0,5,5,0,0"
                                        transform="translate(5.75 1.061) rotate(90)" fill="none" stroke="#727a83"
                                        stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" />
                                </svg>
            
                            </span>
                            <span>المستشفيات</span>
                        </a>
                    </li>
                    <span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="6.811" height="12.121" viewBox="0 0 6.811 12.121">
                            <path id="Arrow_-_Right" data-name="Arrow - Right" d="M10,0,5,5,0,0"
                                transform="translate(5.75 1.061) rotate(90)" fill="none" stroke="#727a83"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" />
                        </svg>
    
                    </span>
                    <li class="breadcrumb-item active" aria-current="page">تفاصيل المستشفى</li>
                </ol>
            </nav>
        </div>
        <div class="main-section">
            <div class="container">
                <div class="content">
                    <div class="d-flex align-items-center gap-3">
                        <figure class="mb-0">
                            <img src="{{ asset('image/' . $hospital->image->image_path) }}" alt="" srcset="" style="width: 100px;">
                        </figure>
                        <div>
                            <h2> {{$hospital->name}} </h2>
                            <div class="d-flex ">
                                <div class="rate">
                                    <span>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="21.63" height="20"
                                            viewBox="0 0 21.63 20">
                                            <g id="Star" transform="translate(-3.355 -2.05)">
                                                <path id="Path"
                                                    d="M9.865.622a1.036,1.036,0,0,1,1.9,0L14.02,5.827a1.034,1.034,0,0,0,.87.619l5.783.445a1.029,1.029,0,0,1,.579,1.822L16.9,12.29a1.028,1.028,0,0,0-.346,1.042L17.9,18.719a1.033,1.033,0,0,1-1.529,1.135L11.34,16.907a1.038,1.038,0,0,0-1.05,0L5.263,19.854a1.033,1.033,0,0,1-1.529-1.135l1.339-5.387a1.028,1.028,0,0,0-.346-1.042L.377,8.713A1.029,1.029,0,0,1,.956,6.891L6.74,6.446a1.034,1.034,0,0,0,.87-.619Z"
                                                    transform="translate(3.355 2.05)" fill="#ffc542" />
                                            </g>
                                        </svg>
                                    </span>
                                    5.0
                                    <p class="mb-0">(55) تقييم</p>
                                </div>
                                <div class="address">
                                    <span>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="17.75" height="20.5"
                                            viewBox="0 0 17.75 20.5">
                                            <g id="location" transform="translate(0)">
                                                <path id="Vector"
                                                    d="M17.5,6.7A8.626,8.626,0,0,0,8.88,0H8.87A8.624,8.624,0,0,0,.25,6.69C-.92,11.85,2.24,16.22,5.1,18.97a5.422,5.422,0,0,0,7.55,0C15.51,16.22,18.67,11.86,17.5,6.7Z"
                                                    fill="#d3d3d8" />
                                                <path id="Vector-2" data-name="Vector"
                                                    d="M6.3,3.15A3.15,3.15,0,1,1,3.15,0,3.15,3.15,0,0,1,6.3,3.15Z"
                                                    transform="translate(5.73 5.41)" fill="#868692" />
                                            </g>
                                        </svg>
                                    </span>
                                    {{$hospital->address}}
                                </div>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('consultation') }}" class="btn cs-btn v2 cs-w-h">طلب عرض سعر</a>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row mt-4">
                <div class="col-lg-9">
                    <div id="cs-tabs" class="list-group cs-tabs">
                        <a class="list-group-item list-group-item-action" href="#list-item-1">نبذة عن المستشفى</a>
                        <a class="list-group-item list-group-item-action" href="#list-item-2">الأقسام الطبية</a>
                        <a class="list-group-item list-group-item-action" href="#list-item-3">الخدمات</a>
                        <a class="list-group-item list-group-item-action" href="#list-item-4">أسطول الأطباء</a>
                    </div>
                    <div data-bs-spy="scroll" data-bs-target="#cs-tabs" data-bs-offset="0" class="scrollspy-example"
                        tabindex="0">
                        <div id="list-item-1" class="tab-section">
                            <h4>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24">
                                    <g id="vuesax_bulk_info-circle" data-name="vuesax/bulk/info-circle"
                                        transform="translate(-366 -254)">
                                        <g id="info-circle" transform="translate(366 254)">
                                            <path id="Vector" d="M24,12A12,12,0,1,1,12,0,12,12,0,0,1,24,12Z"
                                                fill="#99ebc2" />
                                            <g id="Group_63665" data-name="Group 63665"
                                                transform="translate(0.399 -0.313)">
                                                <path id="Vector-2" data-name="Vector"
                                                    d="M1,8a.971.971,0,0,0,1-.923V.923A.971.971,0,0,0,1,0,.971.971,0,0,0,0,.923V7.077A.971.971,0,0,0,1,8Z"
                                                    transform="translate(11 6.313)" fill="#00ce68" />
                                                <path id="Vector-3" data-name="Vector"
                                                    d="M2.4.769A1.443,1.443,0,0,0,2.138.356,1.443,1.443,0,0,0,1.725.094a1.25,1.25,0,0,0-.95,0A1.443,1.443,0,0,0,.362.356,1.443,1.443,0,0,0,.1.769a1.244,1.244,0,0,0-.1.475,1.244,1.244,0,0,0,.1.475,1.29,1.29,0,0,0,.263.412,1.443,1.443,0,0,0,.412.263,1.244,1.244,0,0,0,.475.1,1.244,1.244,0,0,0,.475-.1,1.443,1.443,0,0,0,.412-.263A1.29,1.29,0,0,0,2.4,1.719a1.244,1.244,0,0,0,.1-.475A1.244,1.244,0,0,0,2.4.769Z"
                                                    transform="translate(10.6 16)" fill="#00ce68" />
                                            </g>
                                        </g>
                                    </g>
                                </svg>
                                حول المستشفى

                            </h4>
                            <p>
                                {{$hospital->description}}
                            </p>
                        </div>
                        <div id="list-item-2" class="tab-section">
                            <h4>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24">
                                    <path id="Vector" d="M24,12A12,12,0,1,1,12,0,12,12,0,0,1,24,12Z"
                                        fill="#99ebc2" />
                                </svg>
                                الأقسام الطبية

                            </h4>
                            <div class="row mt-3">
                                @foreach($hospital->specialties as $specialty)
                                <div class="col-lg-3 col-md-4 col-6 mb-3">
                                    <div class="major-card">
                                        <figure>
                                            <img src="{{asset('image/' . $specialty->image->image_path)}}" style="width: 50px;">
                                        </figure>
                                        <h6> {{$specialty->name}} </h6>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        <div id="list-item-3" class="tab-section">
                            <h4>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24">
                                    <path id="Vector" d="M24,12A12,12,0,1,1,12,0,12,12,0,0,1,24,12Z"
                                        fill="#99ebc2" />
                                </svg>
                                الخدمات

                            </h4>
                            <div class="row mt-3">
                                @foreach($hospital->services as $service)
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <div class="service-media">
                                        <div class="service-media-body">
                                            <h6> {{$service->name}} </h6>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        <div id="list-item-4" class="tab-section">
                            <h4>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24">
                                    <path id="Vector" d="M24,12A12,12,0,1,1,12,0,12,12,0,0,1,24,12Z"
                                        fill="#99ebc2" />
                                </svg>
                                أسطول الأطباء

                            </h4>
                            <div class="row mt-3">
                                @foreach($hospital->doctors as $doctor)
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <div class="doctor-card">
                                        <figure>
                                            <img src="{{asset('image/' . $doctor->image->image_path)}}" alt="" srcset="" style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover;">
                                        </figure>
                                        <div class="doctor-card-body">
                                            <h5> {{$doctor->name}} </h5>
                                            <p> {{$doctor->specialty->name}} </p>
                                            <a href="{{route('doctor.details', $doctor->id)}}" class="btn cs-btn">عرض التفاصيل</a>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>

                    </div>

                </div>
                <div class="col-lg-3">
                    <div class="form-hospital">
                        <h2>احصل على استشارة مجانية</h2>
                        <form action="{{ route('consultation.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="hospital_id" value="{{ $hospital->id }}">
                            <div class="form-group mb-2">
                                <label for="">الاسم كاملا</label>
                                <input type="text" class="form-control cs-input" name="name" required placeholder="الاسم كاملا">
                            </div>
                            <div class="form-group mb-2">
                                <label for="">البريد الالكتروني</label>
                                <input type="email" class="form-control cs-input" name="email" required placeholder="البريد الالكتروني">
                            </div>
                            <div class="form-group mb-2">
                                <label for="">رقم الجوال</label>
                                <input type="text" class="form-control cs-input" name="phone" required placeholder="رقم الجوال">
                            </div>
                            <div class="form-group mb-2">
                                <label for="">الوصف</label>
                                <textarea name="message" class="form-control cs-input" cols="30" rows="5" placeholder="ادخل وصف مختصر..."></textarea>
                            </div>
                            <button type="submit" class="btn cs-btn v2 w-100 mt-4">أرسل الطلب</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
