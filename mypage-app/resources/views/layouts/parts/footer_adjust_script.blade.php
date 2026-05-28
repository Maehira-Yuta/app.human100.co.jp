<script>
    (function($){
        function applyLayoutOffsets(){
            let $header = $('.content-header');
            let $footer = $('.content-footer');
            let $menu = $('.menu-wrap');
            let $scroll = $('.scroll-wrap');
            let $content = $('.content-main');

            let headerH  = $header.length  ? Math.ceil($header.outerHeight(true))  : 0;
            let menuH    = $menu.length    ? Math.ceil($menu.outerHeight(true))    : 0;
            let footerH    = $footer.length    ? Math.ceil($footer.outerHeight(true))    : 0;

            $scroll.css({
                'min-height':'calc(100vh - '+menuH+'px)',
                'padding-top':headerH +'px',
                'padding-bottom':footerH +'px',
            });
            if(!$content.hasClass('notification')) {
                $content.css({
                    'padding-bottom':menuH+'px',
                });
            } else {
                $content.css({ 'padding-bottom': '' });
            }
            
            $footer.css({
                'bottom':menuH +'px',
            });

            // content-footer 自身の高さを取得（bottom反映後の見え方に合わせたいのでここで測る）
            // var cfooterH = $cfooter.length ? Math.ceil($cfooter.outerHeight(true)) : 0;

            // inner の上下余白
            // 上：header分
            // 下：menu分 + content-footer分（本文が両方に踏まれない）
            // $content.css({
            // 'padding-top': headerH + 'px',
            // //   'margin-bottom': (menuH + cfooterH) + 'px'
            // 'padding-bottom': (menuH + cfooterH) + 'px',
            // 'min-height': 'calc( 100vh - ' + (menuH + cfooterH) + 'px - 4rem )',
            // });
        }

        window.applyLayoutOffsets = applyLayoutOffsets;

        $(applyLayoutOffsets);
        $(window).on('pageshow load', applyLayoutOffsets);

        var t=null;
        $(window).on('resize orientationchange', function(){
            clearTimeout(t);
            t=setTimeout(applyLayoutOffsets, 50);
        });
    })(jQuery);

</script>