@extends('layouts.wizard')
@section('title', 'الأسئلة - 5')
@section('content')
    <div class="q-body-content">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="cs-progress">
                        <div class="bg-line" style="width: 90%;">
                            <div class="line">1</div>
                        </div>
                    </div>
                    <div class="question">
                        <h2>هل لديك أي ملاحظات أخرى تود إضافتها؟</h2>
                        <div class="answers mt-5">
                            <div class="row justify-content-center">
                                <div class="col-lg-8">
                                    <div class="icon-input">
                                        <span class="icon-i">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                                                <g id="vuesax_bulk_textalign-justifyright" data-name="vuesax/bulk/textalign-justifyright" transform="translate(-300 -188)">
                                                  <g id="textalign-justifyright">
                                                    <path id="Vector" d="M18.75,1.5H.75A.755.755,0,0,1,0,.75.755.755,0,0,1,.75,0h18a.755.755,0,0,1,.75.75A.755.755,0,0,1,18.75,1.5Z" transform="translate(302.25 191.75)" fill="#868692"/>
                                                    <path id="Vector-2" data-name="Vector" d="M10.22,1.5H.75A.755.755,0,0,1,0,.75.755.755,0,0,1,.75,0h9.47a.755.755,0,0,1,.75.75A.755.755,0,0,1,10.22,1.5Z" transform="translate(310.78 196.75)" fill="#d3d3d8"/>
                                                    <path id="Vector-3" data-name="Vector" d="M18.75,1.5H.75A.755.755,0,0,1,0,.75.755.755,0,0,1,.75,0h18a.755.755,0,0,1,.75.75A.755.755,0,0,1,18.75,1.5Z" transform="translate(302.25 201.75)" fill="#868692"/>
                                                    <path id="Vector-4" data-name="Vector" d="M10.22,1.5H.75A.755.755,0,0,1,0,.75.755.755,0,0,1,.75,0h9.47a.755.755,0,0,1,.75.75A.755.755,0,0,1,10.22,1.5Z" transform="translate(310.78 206.75)" fill="#d3d3d8"/>
                                                    <path id="Vector-5" data-name="Vector" d="M0,0H24V24H0Z" transform="translate(300 188)" fill="none" opacity="0"/>
                                                  </g>
                                                </g>
                                              </svg>
                                            </span>
                                            <textarea name="notes" class="form-control cs-input-2" cols="30" rows="10" placeholder="أدخل نص ملاحظاتك هنا"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-q">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="d-flex justify-content-between align-items-end">
                        <a href="{{ route('q4') }}" class="btn cs-btn prev">السابق</a>
                        <a href="#" data-bs-toggle="modal" data-bs-target="#exampleModal" class="btn cs-btn v2 next">التالي</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal custom-modal success fade " id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                  <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                  </button>
                </div>
                <div class="modal-body text-center p-5">
                    <img src="{{ asset('front/images/img-confirm.svg') }}" alt="" class="img-fluid mb-4" style="max-width: 200px;">
                      <h3>تأكيد الطلب</h3>
                      <p>
                        هل انت متأكد أنك تريد إرسال طلب عرض سعر 
                        من مستشفى جامعة ميدبول ميجا؟ 
                      </p>
                      <div class="d-flex justify-content-center gap-3 mt-4">
                        <a href="{{ route('home') }}" class="btn cs-btn cancel">
                            إلغاء
                        </a> 
                        <a href="{{ route('order') }}" class="btn cs-btn v2">
                            موافق
                        </a> 
                      </div>
                </div>
              </div>
        </div>
    </div>
@endsection