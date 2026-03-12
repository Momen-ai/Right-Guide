@extends('main')
@section('content')
    <div class="body-content">
        <div class="login-page">
            <div class="container">
                <div class="row">
                    <div class="col-lg-5">
                        <div class="content">
                            <div class="login-card">
                                <h1>نسيت كلمة المرور</h1>
                                <h6>أدخل البريد الالكتروني الخاص بك لاستعادة كلمة المرور</h6>
                                <form action="{{ route('password.email') }}" method="post">
                                    @csrf
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="mb-3">
                                                <label for="email" class="col-form-label">البريد الإلكتروني:</label>
                                                <div class="icon-input">
                                                    <span class="icon-i">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                                                            <g id="vuesax_bulk_sms" data-name="vuesax/bulk/sms" transform="translate(-556 -252)">
                                                              <g id="sms">
                                                                <path id="Vector" d="M0,0H24V24H0Z" transform="translate(556 252)" fill="none" opacity="0"/>
                                                                <path id="Vector-2" data-name="Vector" d="M15,17H5c-3,0-5-1.5-5-5V5C0,1.5,2,0,5,0H15c3,0,5,1.5,5,5v7C20,15.5,18,17,15,17Z" transform="translate(558 255.5)" fill="#d3d3d8"/>
                                                                <g id="Group">
                                                                  <path id="Vector-3" data-name="Vector" d="M5.753,4.626a3.717,3.717,0,0,1-2.34-.79l-3.13-2.5a.747.747,0,1,1,.93-1.17l3.13,2.5a2.386,2.386,0,0,0,2.81,0l3.13-2.5a.738.738,0,0,1,1.05.12.738.738,0,0,1-.12,1.05l-3.13,2.5A3.67,3.67,0,0,1,5.753,4.626Z" transform="translate(562.247 260.244)" fill="#868692"/>
                                                                </g>
                                                              </g>
                                                            </g>
                                                          </svg>                                                                                                                  
                                                    </span>
                                                    <input type="email" class="form-control custom-input @error('email') is-invalid @enderror" name="email"
                                                        id="email" value="{{ old('email') }}" required placeholder="أدخل البريد الإلكتروني">
                                                    @error('email')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-12 mt-32">
                                            <button type="submit" class="mx-auto w-100 btn cs-btn v2">
                                                إرسال
                                            </button>
                                        </div>
                                        <div class="col-lg-12 text-center mt-4">
                                            <a href="{{ route('login') }}" class="forget_password">العودة لتسجيل الدخول</a>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5  offset-2">
                        <div class="content d-lg-block d-none">
                            <div class="owl-carousel login-slider owl-slider">
                                <div class="login-card-slider">
                                    <figure>
                                        <img src="{{ asset('front/images/login-img-slider.svg') }}" alt="" srcset="">
                                    </figure>
                                    <h2>أفضل المستشفيات</h2>
                                    <p> نحرص على اختيار أفضل المستشفيات في تركيا، الحاصلة على شهادات
                                        .الجودة بالمعايير العالية للخدمات الطبية</p>
                                </div>
                                <div class="login-card-slider">
                                    <figure>
                                        <img src="{{ asset('front/images/login-img-slider.svg') }}" alt="" srcset="">
                                    </figure>
                                    <h2>أفضل المستشفيات</h2>
                                    <p> نحرص على اختيار أفضل المستشفيات في تركيا، الحاصلة على شهادات
                                        .الجودة بالمعايير العالية للخدمات الطبية</p>
                                </div>
                                <div class="login-card-slider">
                                    <figure>
                                        <img src="{{ asset('front/images/login-img-slider.svg') }}" alt="" srcset="">
                                    </figure>
                                    <h2>أفضل المستشفيات</h2>
                                    <p> نحرص على اختيار أفضل المستشفيات في تركيا، الحاصلة على شهادات
                                        .الجودة بالمعايير العالية للخدمات الطبية</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection