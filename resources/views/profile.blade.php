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
                        <svg xmlns="http://www.w3.org/2000/svg" width="6.811" height="12.121"
                            viewBox="0 0 6.811 12.121">
                            <path id="Arrow_-_Right" data-name="Arrow - Right" d="M10,0,5,5,0,0"
                                transform="translate(5.75 1.061) rotate(90)" fill="none" stroke="#727a83"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" />
                        </svg>
                    </span>
                    <li class="breadcrumb-item active" aria-current="page">ملفي الشخصي</li>
                </ol>
            </nav>
        </div>
        <div class="container">
            <div class="content">
                <div class="row">
                    <div class="col-xl-3 col-lg-4">
                        @include('layouts.profile_sidebar')
                    </div>
                    <div class="col-xl-9 col-lg-8">
                        <div class="profile-content">
                            <div class="main-title d-flex justify-content-between align-items-center mb-4">
                                <h2>قائمة الطلبات</h2>
                            </div>

                            @forelse ($orders as $order)
                            <div class="order-card-2 {{ !$loop->first ? 'mt-4' : '' }}">
                                <div class="row align-items-center">
                                    <div class="col-lg-2">
                                        <figure class="mb-lg-0">
                                            <img src="{{ $order->hospital->image ? asset('image/' . $order->hospital->image->image_path) : asset('front/images/hospital-1.png') }}" alt="" srcset="">
                                        </figure>
                                    </div>
                                    <div class="col-lg-4">
                                        <h4>طلب عرض سعر في {{ $order->hospital->name }}</h4>
                                        <h6>تاريخ الطلب : {{ $order->created_at->translatedFormat('d M Y') }}</h6>
                                    </div>
                                    <div class="col-lg-2">
                                        <p class="status {{ $order->status == 'pending' ? 'pending' : 'accepted' }}">
                                            {{ $order->status == 'pending' ? 'بانتظار الرد' : 'تم الرد' }}
                                        </p>
                                    </div>
                                    <div class="col-lg-4 text-lg-end">
                                        <div class="d-flex justify-content-lg-end gap-2">
                                            <a href="{{ route('order.details', $order->id) }}" class="btn cs-btn">تفاصيل الطلب</a>
                                            <a href="#" class="btn cs-btn btn-red" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $order->id }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24">
                                                    <g id="vuesax_bulk_trash" data-name="vuesax/bulk/trash" transform="translate(-428 -188)">
                                                      <g id="trash">
                                                        <path id="Vector" d="M0,0H24V24H0Z" transform="translate(428 188)" fill="none" opacity="0"/>
                                                        <path id="Vector-2" data-name="Vector" d="M16.5,5V15c0,4-1,5-5,5H5c-4,0-5-1-5-5V5C0,1,1,0,5,0h6.5C15.5,0,16.5,1,16.5,5Z" transform="translate(431.75 191)" fill="#d3d3d8"/>
                                                        <path id="Vector-3" data-name="Vector" d="M21,1.5H.75C.34,1.5,0,1.16,0,.75S.34,0,.75,0H21c.41,0,.75.34.75.75S21.41,1.5,21,1.5Z" transform="translate(429.25 194.75)" fill="#868692"/>
                                                        <path id="Vector-4" data-name="Vector" d="M0,.75C0,.34.34,0,.75,0H5.5c.41,0,.75.34.75.75S5.91,1.5,5.5,1.5H.75C.34,1.5,0,1.16,0,.75Z" transform="translate(437 191.5)" fill="#868692"/>
                                                        <g id="Group">
                                                          <path id="Vector-5" data-name="Vector" d="M1,2a1,1,0,0,1-1-1V1A1,1,0,0,1,1,0,1,1,0,0,1,2,1V1A1,1,0,0,1,1,2Z" transform="translate(436.5 201.5)" fill="#868692"/>
                                                        </g>
                                                        <g id="Group-2" data-name="Group">
                                                          <path id="Vector-6" data-name="Vector" d="M1,2a1,1,0,0,1-1-1V1A1,1,0,0,1,1,0,1,1,0,0,1,2,1V1A1,1,0,0,1,1,2Z" transform="translate(439.5 201.5)" fill="#868692"/>
                                                        </g>
                                                        <g id="Group-3" data-name="Group">
                                                          <path id="Vector-7" data-name="Vector" d="M1,2a1,1,0,0,1-1-1V1A1,1,0,0,1,1,0,1,1,0,0,1,2,1V1A1,1,0,0,1,1,2Z" transform="translate(442.5 201.5)" fill="#868692"/>
                                                        </g>
                                                      </g>
                                                    </g>
                                                  </svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Modal -->
                            <div class="modal custom-modal success fade " id="deleteModal{{ $order->id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $order->id }}" aria-hidden="true">
                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                          <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">×</span>
                                          </button>
                                        </div>
                                        <div class="modal-body text-center p-5">                                               
                                              <h3>تأكيد الحذف</h3>
                                              <p>
                                                هل أنت متأكد من انك تريد حذف عرض السعر
                                                من قائمة الطلبات الخاصة بك ؟
                                              </p>
                                              <div class="d-flex justify-content-center gap-3 mt-4">
                                                <button type="button" class="btn cs-btn cancel" data-bs-dismiss="modal">
                                                    إلغاء
                                                </button> 
                                                <form action="{{ route('order.destroy', $order->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn cs-btn v2 cs-btn-red">
                                                        حذف
                                                    </button>
                                                </form>
                                              </div>
                                        </div>
                                      </div>
                                </div>
                            </div>
                            @empty
                            <div class="text-center p-5">
                                <img src="{{ asset('front/images/no-orders.svg') }}" alt="" class="mb-4" style="width: 200px;">
                                <h3>لا يوجد طلبات حالياً</h3>
                                <p>يمكنك تصفح المستشفيات وطلب عروض أسعار</p>
                                <a href="{{ route('hospitals') }}" class="btn cs-btn v2 mt-3">تصفح المستشفيات</a>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal custom-modal success fade " id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                  <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                  </button>
                </div>
                <div class="modal-body text-center p-5">                                               
                      <h3>تأكيد الحذف</h3>
                      <p>
                        هل أنت متأكد من انك تريد حذف عرض السعر
                        من قائمة الطلبات الخاصة بك ؟
                      </p>
                      <div class="d-flex justify-content-center gap-3 mt-4">
                        <a href="#" class="btn cs-btn cancel" data-bs-dismiss="modal">
                            إلغاء
                        </a> 
                        <a href="#" class="btn cs-btn v2 cs-btn-red">
                            حذف
                        </a> 
                      </div>
                </div>
              </div>
        </div>
    </div>
@endsection