<div class="mypage-jobsearch-header">
    <div class="area">
        <div>
            <input type="text" class="form-control">
            <i class="hgi hgi-stroke hgi-rounded hgi-search-01"></i>
        </div>
    </div>
    <div class="date">
        <div class="date-wrap">
            <div class="form-check pickup">
                <input class="form-check-input" name="jobdate[]" type="checkbox" value="ピックアップ" id="jobdate1" checked>
                <label class="form-check-label" for="jobdate1">
                    ピック<br>アップ
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" name="jobdate[]" type="checkbox" value="all" id="jobdate0" checked>
                <label class="form-check-label" for="jobdate0">
                    全日程<br>表示
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" name="jobdate[]" type="checkbox" value="2026-02-11" id="jobdate2" checked>
                <label class="form-check-label" for="jobdate2">
                    今日<br><small>木</small>
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" name="jobdate[]" type="checkbox" value="2026-02-12" id="jobdate3">
                <label class="form-check-label" for="jobdate3">
                    12<br><small>金</small>
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" name="jobdate[]" type="checkbox" value="2026-02-13" id="jobdate4">
                <label class="form-check-label" for="jobdate4">
                    13<br><small class="sat">土</small>
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" name="jobdate[]" type="checkbox" value="2026-02-14" id="jobdate5">
                <label class="form-check-label" for="jobdate5">
                    14<br><small class="sun">日</small>
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" name="jobdate[]" type="checkbox" value="2026-02-15" id="jobdate6">
                <label class="form-check-label" for="jobdate6">
                    15<br><small class="hol">月</small>
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" name="jobdate[]" type="checkbox" value="2026-02-16" id="jobdate7">
                <label class="form-check-label" for="jobdate7">
                    16<br><small>火</small>
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" name="jobdate[]" type="checkbox" value="2026-02-17" id="jobdate8">
                <label class="form-check-label" for="jobdate8">
                    17<br><small>水</small>
                </label>
            </div>
        </div>
    </div>
    <div class="sub-btn">
        <button class="item js-filter-open">絞り込み</button>
        <button class="item">並び替え</button>
        <a class="item d-flex justify-content-center align-items-center" href="">閲覧履歴</a>
    </div>


    <!-- モーダル -->
    <div class="filter-modal-overlay"></div>
    <div class="filter-modal">
        <div class="filter-modal-header">
            <button class="close js-filter-close">×</button>
            <h2>絞り込み</h2>
            <button class="reset">リセット</button>
        </div>

        <div class="filter-modal-body">

            <div class="filter-group">
                <label>職種</label>
                <select>
                    <option>選択してください</option>
                </select>
            </div>

            <div class="filter-group">
                <label>報酬</label>
                <select>
                    <option>選択してください</option>
                </select>
            </div>

            <div class="filter-group">
                <label>時間帯</label>
                <select>
                    <option>選択してください</option>
                </select>
            </div>

            <div class="filter-group">
                <label>待遇</label>
                <select>
                    <option>選択してください</option>
                </select>
            </div>

        </div>

        <div class="filter-modal-footer">
            <button class="submit-btn">
                絞り込み結果を表示
            </button>
        </div>
    </div>
</div>
<script>
    $(function(){
        // let len = $('.mypage-jobsearch-header .date .form-check ').length;
        function jobsearchWadjust(){
            let datewrapW = 0;
            $('.mypage-jobsearch-header .date .date-wrap .form-check ').each(function(index,elm){
                // console.log($(elm).css('margin-right'));
                datewrapW += Math.floor($(elm).outerWidth()+parseInt($(elm).css('margin-right')));
                // console.log(datewrapH);
            });
            $('.mypage-jobsearch-header .date .date-wrap').css({'width':datewrapW+15+'px'});
        }

        $(jobsearchWadjust);
        $(window).on('pageshow load', jobsearchWadjust);
        var t=null;
        $(window).on('resize orientationchange', function(){
            clearTimeout(t);
            t=setTimeout(jobsearchWadjust, 50);
        });

        $('.js-filter-open').on('click', function(){
            $('.filter-modal').addClass('show');
            $('.filter-modal-overlay').addClass('show');
            $('body').css('overflow', 'hidden');
        });

        $('.js-filter-close, .filter-modal-overlay').on('click', function(){
            $('.filter-modal').removeClass('show');
            $('.filter-modal-overlay').removeClass('show');
            $('body').css('overflow', '');
        });
    });
</script>