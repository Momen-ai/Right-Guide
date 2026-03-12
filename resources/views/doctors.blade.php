@extends('main')
@section('content')
    <div class="body-content hospitals-page">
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
                    <span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="6.811" height="12.121" viewBox="0 0 6.811 12.121">
                            <path id="Arrow_-_Right" data-name="Arrow - Right" d="M10,0,5,5,0,0"
                                transform="translate(5.75 1.061) rotate(90)" fill="none" stroke="#727a83"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" />
                        </svg>

                    </span>
                    <li class="breadcrumb-item active" aria-current="page">الأخصائيين</li>
                </ol>
            </nav>
            <div class="main-title">
                <h2>  {{__('نخبة من الأخصائيين المتميزين')}}  </h2>
            </div>
        </div>
        <div class="hospitals-filter">
            <div class="container">
                <div class="content">
                    <div class="d-flex justify-content-between">
                        <h3>عوامل الفلترة</h3>
                        <a href="#" class="clear-all">امسح الكل</a>
                    </div>
                    <div class="form">
                        <form action="#" method="get">
                            <div class="row row align-items-end">
                                <div class="col-lg-auto col-md-6">
                                    <div class="form-group">
                                        <label for="">الأخصائي</label>
                                        <div class="cs-search-input mt-1">
                                            <span>
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20.003" height="20"
                                                    viewBox="0 0 20.003 20">
                                                    <g id="search-normal" transform="translate(-430 -190)">
                                                        <path id="Vector"
                                                            d="M19,9.5A9.5,9.5,0,1,1,9.5,0,9.5,9.5,0,0,1,19,9.5Z"
                                                            transform="translate(430 190)" fill="#e2e2e2"></path>
                                                        <path id="Vector-2" data-name="Vector"
                                                            d="M2.552,3.252a.7.7,0,0,1-.49-.2L.2,1.192A.706.706,0,0,1,.2.2a.706.706,0,0,1,.99,0l1.86,1.86a.706.706,0,0,1,0,.99A.738.738,0,0,1,2.552,3.252Z"
                                                            transform="translate(446.747 206.747)" fill="#05060f"></path>
                                                    </g>
                                                </svg>
                                            </span>
                                            <input type="text" class="form-control custom-input"
                                                placeholder="ابحث عن أخصائي">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-auto col-md-6">
                                    <div class="form-group">
                                        <label for="">التخصص</label>
                                        <div class="cs-search-input mt-1">
                                            <span>
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                    viewBox="0 0 20 20">
                                                    <g id="Stethoscope" transform="translate(-2 -2)">
                                                        <path id="Path_808" data-name="Path 808"
                                                            d="M8,12a1,1,0,0,1,1,1v2.495a4.49,4.49,0,1,0,8.981,0V14a1,1,0,1,1,2,0v1.5A6.486,6.486,0,1,1,7,15.493V13A1,1,0,0,1,8,12Z"
                                                            transform="translate(0.032 0.021)" fill="#d3d3d8"
                                                            fill-rule="evenodd" />
                                                        <path id="Path_809" data-name="Path 809"
                                                            d="M4.661,4A.665.665,0,0,0,4,4.661V7.987a3.992,3.992,0,1,0,7.983,0V4.661A.665.665,0,0,0,11.313,4h-.333a1,1,0,1,1,0-2h.333a2.661,2.661,0,0,1,2.661,2.661V7.987A5.987,5.987,0,1,1,2,7.987V4.661A2.661,2.661,0,0,1,4.661,2h.333a1,1,0,0,1,0,2Z"
                                                            transform="translate(0 0)" fill="#868692" fill-rule="evenodd" />
                                                        <path id="Path_810" data-name="Path 810"
                                                            d="M18.994,12.992a1,1,0,1,0-1-1A1,1,0,0,0,18.994,12.992Zm0,2A2.994,2.994,0,1,0,16,11.994,2.994,2.994,0,0,0,18.994,14.987Z"
                                                            transform="translate(0.013 0.006)" fill="#868692"
                                                            fill-rule="evenodd" />
                                                    </g>
                                                </svg>
                                            </span>
                                            <select name="specialty_id" class="form-select custom-input">
                                                <option value="">اختر التخصص</option>
                                                @foreach($specialties as $specialty)
                                                    <option value="{{ $specialty->id }}">{{ $specialty->name }}</option>
                                                @endforeach
                                            </select>

                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-auto col-md-6 me-lg-0 ms-lg-auto mx-auto mt-lg-0 mt-3">
                                    <button type="button" class="btn cs-btn v2">بحث</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="content">
                <div class="row mt-5">
                    @foreach ($doctors as $doctor )

                    <div class="col-lg-3 col-md-6">
                        <div class="general-card specialist-card wow fadeInUp" data-wow-duration="1s"
                            data-wow-delay="0.1s">
                            <figure>
                                <img src="{{ asset('image/' . $doctor->image->image_path) }}" alt="" srcset="">
                            </figure>
                            <div class="general-card-body">
                                <h4> {{$doctor->name}} </h4>
                                <h6> {{$doctor->specialty->name}} </h6>
                                <div class="d-flex align-items-center justify-content-center rate">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20.08" height="18.567"
                                        viewBox="0 0 20.08 18.567">
                                        <g id="Star" transform="translate(-3.355 -2.05)">
                                            <path id="Path"
                                                d="M9.158.578a.962.962,0,0,1,1.764,0L13.016,5.41a.96.96,0,0,0,.808.575l5.369.413a.956.956,0,0,1,.537,1.691l-4.038,3.32a.954.954,0,0,0-.321.967l1.243,5a.959.959,0,0,1-1.419,1.054L10.527,15.7a.964.964,0,0,0-.974,0L4.886,18.432a.959.959,0,0,1-1.419-1.054l1.243-5a.954.954,0,0,0-.321-.967L.35,8.089A.956.956,0,0,1,.888,6.4l5.369-.413a.96.96,0,0,0,.808-.575Z"
                                                transform="translate(3.355 2.05)" fill="#ffc542" />
                                        </g>
                                    </svg>
                                    <span class="ml-1">5.0</span>
                                </div>
                                <p>
                                    {{$doctor->description}}
                                </p>
                                <div class="d-flex flex-wrap gap-2 align-items-center justify-content-center mt-3">
                                    <a href="{{route('doctor.details', $doctor->id)}}" class="btn cs-btn cs-w-h">عرض التفاصيل</a>
                                    <a href="#" class="btn cs-btn v2 cs-w-h">حجز موعد</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
