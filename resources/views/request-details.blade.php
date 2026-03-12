@extends('layouts.wizard')
@section('title', 'تفاصيل الطلب')
@section('content')
    <div class="q-body-content summary-page">
        <div class="container">
            <div class="row">
              <div class="col-lg-4">
                <div class="hospital-card">
                    <figure>
                        <img src="{{ $order->hospital->image ? asset('image/' . $order->hospital->image->image_path) : asset('front/images/hospital-1.png') }}" alt="" srcset="">
                    </figure>
                    <div class="hospital-rate">
                        <div class="d-flex align-items-center gap-1">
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
                        <p>(55) تقييم | {{ $order->hospital->address }}</p>
                    </div>
                    <h4>{{ $order->hospital->name }}</h4>
                </div>
              </div>
              <div class="col-lg-8">
                <div class="summary">
                    <h2>تفاصيل طلب عرض السعر (#{{ $order->id }})</h2>
                    <div class="question-summary">
                       <div>
                            <h3>1. التخصص المطلوب</h3>
                            <h6>{{ $order->specialty->name }}</h6>
                       </div>
                    </div>
                    <div class="question-summary">
                        <div>
                             <h3>2. تاريخ الزيارة المقترح</h3>
                             <h6>{{ $order->visit_date }}</h6>
                        </div>
                     </div>
                     <div class="question-summary">
                        <div>
                             <h3>3. حالة الطلب</h3>
                             <h6>{{ $order->status == 'pending' ? 'بانتظار الرد' : 'تم الرد' }}</h6>
                        </div>
                     </div>
                     @if($order->next_step)
                     <div class="question-summary">
                        <div>
                             <h3>4. الخطوة التالية / الملاحظات</h3>
                             <p>
                                 {{ $order->next_step }}
                             </p>
                        </div>
                     </div>
                     @endif
                     
                     <div class="row justify-content-center pt-4">
                        <div class="col-lg-8 text-center">
                            <a href="{{ route('profile') }}" class="btn cs-btn v2">العودة للطلبات</a>
                        </div>
                     </div>
                </div>
              </div>
            </div>
        </div>
    </div>
@endsection