


<?php /*
<div class="support-online">
    <div class="support-content" style="display: block;">
        <a target="_blank" href="tel:<?= $func->parsePhone($optsetting['hotline']) ?>" class="not-loading call-now" rel="nofollow">
            <i class="fab fa-whatsapp"></i>
            <div class="animated infinite zoomIn kenit-alo-circle"></div>
            <div class="animated infinite pulse kenit-alo-circle-fill"></div>
            <span>Hotline: <?= $func->parsePhone($optsetting['hotline']) ?></span>
        </a>
        <a class="mes not-loading" target="_blank" href="lien-he">
            <i class="fa fa-map-marker"></i>
            <span>Chỉ đường</span>
        </a>
        <a class="mes not-loading" target="_blank" href="//zalo.me/<?= $func->parsePhone($optsetting['zalo']) ?>">
            <?= $func->getImage(['class' => 'lazy w-100', 'size-error' => '30x30x2', 'upload' => 'assets/images/', 'image' => 'zalo-combo.png', 'alt' => 'Zalo']) ?><br>
            <span>Zalo</span>
        </a>
        <a class="sms not-loading" target="_blank" href="sms:<?= $func->parsePhone($optsetting['hotline']) ?>">
            <i class="fab fa-weixin"></i>
            <span>SMS: <?= $func->parsePhone($optsetting['hotline']) ?></span>
        </a>
    </div>
    <a class="btn-support not-loading">
        <div class="animated infinite zoomIn kenit-alo-circle"></div>
        <div class="animated infinite pulse kenit-alo-circle-fill"></div>
        <i class="fa fa-user-circle"></i>
    </a>
</div>


<script type="text/javascript" src="assets/js/jQuery.WCircleMenu-min.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        $('#my-phone-circle').WCircleMenu({
            angle_start: -Math.PI,
            delay: 50,
            distance: 70,
            angle_interval: Math.PI / 4,
            easingFuncShow: "easeOutBack",
            easingFuncHide: "easeInBack",
            step: 5,
            openCallback: false,
            closeCallback: false,
        });
        $('.support-content').hide();
        $('a.btn-support').click(function(e) {
            e.stopPropagation();
            $('.support-content').slideToggle();
        });
        $('.support-content').click(function(e) {
            e.stopPropagation();
        });
        $(document).click(function() {
            $('.support-content').slideUp();
        });
    })
</script>
*/ ?>