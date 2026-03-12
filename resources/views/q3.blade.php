@extends('layouts.wizard')
@section('title', 'الأسئلة - 3')
@section('content')
    <div class="q-body-content">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="cs-progress">
                        <div class="bg-line" style="width: 50%;">
                            <div class="line">5</div>
                        </div>
                    </div>
                    <div class="question">
                        <h2>متى قمت باجراء الفحوصات؟</h2>
                        <div class="answers">
                            <div class="row justify-content-center mt-4">
                                <div class="col-lg-7">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="btn-group" role="group">
                                                <input type="radio" class="btn-check" name="btnradio" id="btnradio1" autocomplete="off" checked>
                                                <label class="btn cs-checkbox" for="btnradio1">
                                                    <span>1</span>
                                                    الأسبوع الماضي
                                                </label>
                                              </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="btn-group" role="group">
                                                <input type="radio" class="btn-check" name="btnradio" id="btnradio2" autocomplete="off">
                                                <label class="btn cs-checkbox" for="btnradio2">
                                                    <span>2</span>
                                                    الشهر الماضي
                                                </label>
                                              </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="btn-group" role="group">
                                                <input type="radio" class="btn-check" name="btnradio" id="btnradio3" autocomplete="off">
                                                <label class="btn cs-checkbox" for="btnradio3">
                                                    <span>3</span>
                                                    في العامين الماضيين
                                                </label>
                                              </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="btn-group" role="group">
                                                <input type="radio" class="btn-check" name="btnradio" id="btnradio4" autocomplete="off">
                                                <label class="btn cs-checkbox" for="btnradio4">
                                                    <span>4</span>
                                                    لم يتم إجراء أي فحوصات
                                                </label>
                                              </div>
                                        </div>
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
                        <a href="{{ route('q2') }}" class="btn cs-btn prev">السابق</a>
                        <a href="{{ route('q4') }}" class="btn cs-btn v2 next">التالي</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection