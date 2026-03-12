<!doctype html>
<html lang="en" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Right Guide - @yield('title', 'Wizard')</title>
    <link rel="icon" href="{{ asset('front/images/icon.svg') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="{{ asset('front/plugins/font-awesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('front/plugins/animate/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('front/plugins/owlslider/assets/owl.carousel.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('front/plugins/fancybox/jquery.fancybox.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('front/css/style.css') }}">
    @yield('css')
</head>
<body>
    <section class="pre-loader">
        <div class="loader">
            <span></span><span></span><span></span><span></span>
        </div>
    </section>

    <div class="side-overlay"></div>

    <div class="q-header">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <figure class="mb-0">
                    <a href="{{ route('home') }}">
                        <img src="{{ asset('front/images/logo.svg') }}" alt="" srcset="">
                    </a>
                </figure>
                <a href="{{ route('home') }}" class="btn close-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14.957" height="14.957" viewBox="0 0 14.957 14.957">
                        <path id="Icon_color" data-name="Icon color"
                            d="M14.772,13.014a.623.623,0,0,1,0,.885l-.873.873a.623.623,0,0,1-.885,0L7.478,9.236,1.942,14.772a.623.623,0,0,1-.885,0L.184,13.9a.623.623,0,0,1,0-.885L5.72,7.478.184,1.942a.623.623,0,0,1,0-.885L1.057.184a.623.623,0,0,1,.885,0L7.478,5.72,13.014.184a.623.623,0,0,1,.885,0l.873.873a.623.623,0,0,1,0,.885L9.236,7.478Z"
                            fill="#171725" />
                    </svg>
                </a>
            </div>
        </div>
    </div>

    @yield('content')

    <script src="{{ asset('front/js/jquery.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"></script>
    <script src="{{ asset('front/plugins/owlslider/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('front/plugins/fancybox/jquery.fancybox.min.js') }}"></script>
    <script src="{{ asset('front/plugins/animate/wow.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bodymovin/5.8.1/lottie_svg.min.js"></script>
    <script src="{{ asset('front/js/main.js') }}"></script>
    @yield('scripts')
</body>
</html>
