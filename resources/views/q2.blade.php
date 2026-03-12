@extends('layouts.wizard')
@section('title', 'الأسئلة - 2')
@section('content')
    <div class="q-body-content">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="cs-progress">
                        <div class="bg-line" style="width: 30%;">
                            <div class="line">7</div>
                        </div>
                    </div>
                    <div class="question">
                        <h2>ماذا تريد أن تفعل في المستقبل القريب؟</h2>
                        <div class="answers">
                            <div class="row justify-content-center mt-4">
                                <div class="col-lg-7">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="btn-group" role="group">
                                                <input type="radio" class="btn-check" name="btnradio" id="btnradio1" autocomplete="off">
                                                <label class="btn cs-checkbox" for="btnradio1">
                                                    <span>1</span>
                                                    القدوم إلى المستشفى للتشخيص
                                                </label>
                                              </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="btn-group" role="group">
                                                <input type="radio" class="btn-check" name="btnradio" id="btnradio2" autocomplete="off">
                                                <label class="btn cs-checkbox" for="btnradio2">
                                                    <span>2</span>
                                                    القدوم إلى المستشفى للاستشارة والعلاج
                                                </label>
                                              </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="btn-group" role="group">
                                                <input type="radio" class="btn-check" name="btnradio" id="btnradio3" autocomplete="off">
                                                <label class="btn cs-checkbox" for="btnradio3">
                                                    <span>3</span>
                                                    أحصل على استشارة الأخصائي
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
                        <a href="{{ route('questions') }}" class="btn cs-btn prev">السابق</a>
                        <a href="{{ route('q3') }}" class="btn cs-btn v2 next">التالي</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection