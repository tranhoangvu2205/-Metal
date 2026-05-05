<?php if (count($slider)) { ?>
    <?php /*
    data-animations="animate__fadeInDown, animate__backInUp, animate__rollIn, animate__backInRight, animate__zoomInUp, animate__backInLeft, animate__rotateInDownLeft, animate__backInDown, animate__zoomInDown, animate__fadeInUp, animate__zoomIn"
    */ ?>

<?php } ?>

<div class="slideshow">
    <div class="owl-page owl-carousel owl-theme" data-items="screen:0|items:1" data-rewind="1" data-autoplay="1" data-loop="0" data-lazyload="0" data-mousedrag="0" data-touchdrag="0" data-smartspeed="800" data-autoplayspeed="800" data-autoplaytimeout="5000" data-dots="0" data-animations="animate__fadeInDown, animate__backInUp, animate__rollIn, animate__backInRight, animate__zoomInUp, animate__backInLeft, animate__rotateInDownLeft, animate__backInDown, animate__zoomInDown, animate__fadeInUp, animate__zoomIn" data-nav="1" data-navcontainer=".control-slideshow">
        <?php foreach ($slider as $v) { ?>
            <div class="slideshow-item item"><?php /*<div class="slideshow-item item" owl-item-animation>*/ ?>
                <a class="slideshow-image" href="<?= $v['link'] ?>" target="_blank" title="<?= $v['name' . $lang] ?>">
                    <img class="w-100" onerror="this.src='<?= THUMBS ?>/1920x500x1/assets/images/noimage.png';" src="<?= THUMBS ?>/1920x600x1/<?= UPLOAD_PHOTO_L . $v['photo'] ?>" alt="<?= $v['name' . $lang] ?>">
                </a>
                <div class="cover">
                    <div class="container">
                        <div class="header-content">
                            <div class="line"></div>
                            <h2><?=$v['name'.$lang]?></h2>
                            <span>/// <?=$v['desc'.$lang]?></span>
                        </div>
                    </div>
                </div>
           
            </div>
        <?php } ?>
    </div>
    <div class="control-slideshow control-owl transition"></div>
</div>

<?php /*
<div id="rev_slider" class="rev_slider">
    <ul>
        <li data-transition="boxslide" data-slotamount="7" data-masterspeed="700">
            <img src="<?= THUMBS ?>/1920x800x1/<?= UPLOAD_PHOTO_L . $v['photo'] ?>" alt="Slide" />
        </li>
    </ul>
</div>
*/?>