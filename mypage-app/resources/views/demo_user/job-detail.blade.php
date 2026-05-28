@extends('layouts.demo_user')

@section('title', 'demo index')

@section('content')

        <main class="app-core">
            <section class="content-wrap bg-white job-detail-wrap">
                <div class="scroll-wrap">
                    <div class="content-main">
                        <div class="thumb">
                            <img src="{{ asset('img/job_01.png') }}" alt="">
                            <div class="form-check position-absolute">
                                <input class="favorite-input" name="favorite[]" type="checkbox" value="1" id="favorite">
                                <label class="favorite-label" for="favorite"><i class="hgi hgi-stroke hgi-bookmark-02"></i></label>
                            </div>
                        </div>
                        <div class="inner">
                            <div class="detail">
                                <h2 class="fs-5 my-2 mb-3"><span class="d-block fs-6 mb-2 text-gray">販売/コンビニ・スーパー・ドラッグストア</span>〈未経験OK♪〉スーパーでのお惣菜スタッフ大募集！</h2>
                                <p class="sub-info_01 mb-3">
                                    <span class="time d-flex align-items-center text-gray">
                                        <i class="hgi hgi-stroke hgi-clock-01 me-1"></i>
                                        2026年1月13日(火)12:00~15:00(休憩60分)※残業見込みあり
                                    </span>
                                    <span class="place d-flex align-items-center text-gray">
                                        <i class="hgi hgi-stroke hgi-map-pinpoint-01 me-1"></i>
                                        福岡市
                                        <i class="hgi hgi-stroke hgi-train-01 ms-3"></i>
                                        交通費一律500円
                                    </span>
                                </p>
                                <p class="sub-info_02 d-flex justify-content-start align-items-center pb-3">
                                    <span class="type me-3">派遣</span>
                                    <span class="price">￥1,500</span>
                                    <span class="text-end"><span>募集人数　0/1人</span></span>
                                </p>
                            </div>
                            
                            <div class="conditions">
                                <div class="treatment">
                                    <h3 class="mb-3">待遇</h3>
                                    <ul>
                                        <li class="square gray">
                                            <img src="{{ asset('img/treatment_01.svg') }}" alt="">
                                            <p class="small mt-1">選考なし</p>
                                        </li>
                                        <li class="square gray">
                                            <img src="{{ asset('img/treatment_02.svg') }}" alt="">
                                            <p class="small mt-1">車通勤OK</p>
                                        </li>
                                        <li class="square gray">
                                            <img src="{{ asset('img/treatment_03.svg') }}" alt="">
                                            <p class="small mt-1">すぐフリOK</p>
                                        </li>
                                        <li class="square gray">
                                            <img src="{{ asset('img/treatment_04.svg') }}" alt="">
                                            <p class="small mt-1">未経験歓迎</p>
                                        </li>
                                        <li class="square gray">
                                            <img src="{{ asset('img/treatment_05.svg') }}" alt="">
                                            <p class="small mt-1">髪型・服装自由</p>
                                        </li>
                                    </ul>
                                </div>
    
                                <div class="other_date">
                                    <h3 class="mb-3">他の日時でも募集中</h3>
                                    <ul>
                                        <li>
                                            <p class="square">
                                                <span class="large">2/13</span>
                                                <span class="middle blue mt-1">土</span>
                                            </p>
                                            <p>
                                                <span>
                                                    <i class="hgi hgi-stroke hgi-clock-01 me-1"></i>
                                                    12:00~15:00
                                                </span>
                                                <span>
                                                    ￥6,500
                                                </span>
                                            </p>
                                            <div>
                                                <i class="hgi hgi-stroke hgi-user-03"></i>
                                                <span>0/1</span>
                                            </div>
                                        </li>
                                        <li>
                                            <p class="square">
                                                <span class="large">2/13</span>
                                                <span class="middle blue mt-1">土</span>
                                            </p>
                                            <p>
                                                <span>
                                                    <i class="hgi hgi-stroke hgi-clock-01 me-1"></i>
                                                    12:00~15:00
                                                </span>
                                                <span>
                                                    ￥6,500
                                                </span>
                                            </p>
                                            <div>
                                                <i class="hgi hgi-stroke hgi-user-03"></i>
                                                <span>0/1</span>
                                            </div>
                                        </li>
                                    </ul>
                                    <div>
                                        <a href="">すべてを表示（10件）</a>
                                    </div>
                                </div>
                                <div>
                                    <h3 class="mb-3">服装</h3>
                                    <p>
                                        ・制服貸与（Tシャツ、バンダナ、前掛けをお貸しします） <br>
                                        ・黒色ズボン<br>
                                        ・動きやすい靴<br>
                                        ・ネイル/アクセ類NG、膝のでる短パン、スカートNG
                                    </p>
                                </div>
                                <div>
                                    <h3 class="mb-3">服装</h3>
                                    <p>
                                        ・制服貸与（Tシャツ、バンダナ、前掛けをお貸しします） <br>
                                        ・黒色ズボン<br>
                                        ・動きやすい靴<br>
                                        ・ネイル/アクセ類NG、膝のでる短パン、スカートNG
                                    </p>
                                </div>
                            </div>
                            
                        </div>
                        <footer class="content-footer py-3">
                            <div class="btn-wrap bg-sub d-flex align-items-center">
                                <div class="form-check p-0 mb-0">
                                    <input class="favorite-input" name="favorite_footer[]" type="checkbox" value="1" id="favorite_footer">
                                    <label class="favorite-label me-3" for="favorite_footer"><i class="hgi hgi-stroke hgi-bookmark-02 fs-1"></i></label>
                                </div>
                                <a href="first-entry2.html">応募する</a></div>
                        </footer>
                    </div>
                </div>
                @include('layouts.parts.footer_menu')
            </section>

            @include('layouts.parts.footer_adjust_script')
        </main>

@endsection