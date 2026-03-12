@extends('layouts.wizard')
@section('title', 'الأسئلة - 1')
@section('content')
    <div class="q-body-content">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="cs-progress">
                        <div class="bg-line" style="width: 10%;">
                            <div class="line">1</div>
                        </div>
                    </div>
                    <div class="question">
                        <h2>من فضلك، اختر أحد التخصصات التالية.</h2>
                        <div class="answers">
                            <div class="row justify-content-center mt-4">
                                <div class="col-lg-7">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="btn-group" role="group">
                                                <input type="radio" class="btn-check" name="btnradio" id="btnradio1" autocomplete="off" checked>
                                                <label class="btn cs-checkbox" for="btnradio1">
                                                    <span>1</span>
                                                    طب وجراحة العيون
                                                </label>
                                              </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="btn-group" role="group">
                                                <input type="radio" class="btn-check" name="btnradio" id="btnradio2" autocomplete="off">
                                                <label class="btn cs-checkbox" for="btnradio2">
                                                    <span>2</span>
                                                    طب وجراحة الأعصاب
                                                </label>
                                              </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="btn-group" role="group">
                                                <input type="radio" class="btn-check" name="btnradio" id="btnradio3" autocomplete="off">
                                                <label class="btn cs-checkbox" for="btnradio3">
                                                    <span>3</span>
                                                    طب وجراحة العظام
                                                </label>
                                              </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="btn-group" role="group">
                                                <input type="radio" class="btn-check" name="btnradio" id="btnradio4" autocomplete="off">
                                                <label class="btn cs-checkbox" for="btnradio4">
                                                    <span>4</span>
                                                    طب وجراحة القلب
                                                </label>
                                              </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="actions d-flex justify-content-center gap-3">
                            <a href="{{ route('hospitals') }}" class="btn cs-btn cancel">رجوع</a>
                            <a href="{{ route('q2') }}" class="btn cs-btn v2">التالي</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection