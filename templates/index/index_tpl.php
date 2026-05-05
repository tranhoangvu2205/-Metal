<section class="features">
    <div class="features-row">
        <?php foreach ($workflow as $v) { ?>
            <div class="feature-item">
                <div class="feature-icon">
                    <img class="icon-red" src="<?=THUMBS?>/40x40x1/<?= UPLOAD_NEWS_L . $v['photo'] ?>" alt="<?= $v['name'] ?>">
                </div>
                <h3 class="feature-title"><?= $v['name'] ?></h3>
                <p class="feature-desc"><?= $v['descs'] ?></p>
            </div>
        <?php } ?>
    </div>
</section>
<section class="section-product">
    <div class="wrap-content">
        <div class="product-grid">
            <?php foreach ($productnb as $v) { ?>
                <div class="product-card">
                    <a href="<?= $v[$sluglang] ?>" class="product-thumb">
                        <img src="<?=THUMBS?>/215x180x3/<?= UPLOAD_PRODUCT_L . $v['photo'] ?>" alt="<?= $v['name'] ?>">
                    </a>
                    <a href="<?= $v[$sluglang] ?>">
                        <?= $v['name' . $lang] ?>
                    </a>
                </div>
            <?php } ?>
        </div>
        <div class="banner_qc">
            <a href="cong-cu-vat-tu-phu">
            <img src="<?=THUMBS?>/1200x300x1/<?= UPLOAD_PHOTO_L . $bannerAdvertisement['photo'] ?>" alt="<?= $bannerAdvertisement['name'] ?>">
            </a>
        </div>
    </div>
</section>
<section class="intro-section">
    <div class="intro-container">
        <div class="intro-content">
            <h1 class="intro-title"><?=$about['name']?></h1>
            <p class="intro-text">
                <?= $func->decodeHtmlChars($about['descs']) ?>
            </p>
            <a href="gioi-thieu" class="btn-outline">GIỚI THIỆU</a>
        </div>
        <div class="intro-image"></div>
    </div>
</section>
<section class="product-category-section">
    <div class="wrap-content">
        <button class="podcast-nav podcast-nav-prev"><i class="fa-solid fa-angle-left"></i></button>
        <h2 class="section-title">DANH MỤC SẢN PHẨM</h2>
        <p class="section-subtitle">Trên 5099 Sản phẩm và Thiết bị xuất xứ chính hãng, giá ưu đãi nhất đã có mặt tại cửa hàng</p>
        <div class="product-category-slider">
            <?php foreach ($listCatalogy as $v) { ?>
                <div class="category-item">
                    <div class="category-img">
                        <a href="<?= $v[$sluglang]?>">
                        <img src="<?=THUMBS?>/280x258x2/<?= UPLOAD_PRODUCT_L . $v['photo'] ?>" alt="<?= $v['name'] ?>">
                        </a>
                    </div>
                    <div class="category-info">
                        <h4><?= $v['name' . $lang] ?></h4>
                        <span><?= $v['count'] ?> Sản phẩm</span>
                    </div>
                </div>
            <?php } ?>
        </div>
        <button class="podcast-nav podcast-nav-next"><i class="fa-solid fa-angle-right"></i></button>
    </div>
</section>
<section class="banner_section2">
    <?php foreach ($bannerqc2 as $v) { ?>
        <a href="<?=$v['link']?>">
            <img src="<?=THUMBS?>/585x300x1/<?= UPLOAD_PHOTO_L . $v['photo'] ?>" alt="<?= $v['name'] ?>">
        </a>
    <?php } ?>
</section>
<section class="section-product-best">
    <div class="wrap-content">
        
        <h2 class="section-product-best-title">BÁN CHẠY NHẤT</h2>
        <div class="product-grid">
            <?php foreach ($productHot as $v) { ?>
                <div class="product-card">
                    <a href="<?= $v[$sluglang] ?>" class="product-thumb">
                        <img src="<?=THUMBS?>/215x180x3/<?= UPLOAD_PRODUCT_L . $v['photo'] ?>" alt="<?= $v['name'] ?>">
                    </a>
                    <a href="<?= $v[$sluglang] ?>">
                        <?= $v['name' . $lang] ?>
                    </a>
                </div>
            <?php } ?>
        </div>
    </div>
</section>
<section class="news-section py-5">
    <div class="container">
        <div class="row align-items-start">
            <div class="col-lg-6 col-md-8 col-12 mb-4">
                <h3 class="news-title">
                    Tin bài mới
                </h3>
                <div class="news-content scroll-news">
                    <?php foreach($newsnb as $v){ ?>
                    <div class="news-item">
                        <a href="<?=$v[$sluglang]?>">
                            <img src="<?=THUMBS?>/250x200x3/<?=UPLOAD_NEWS_L.$v['photo']?>" alt="<?=$v['name']?>">
                            <span class="news-info">
                                <p class="news-text"><?=$v['name']?></p>
                                <p class="news-desc"><?=$v['descs']?></p>
                            </span>
                        </a>
                    </div>
                    <?php } ?>
                </div>
                <a href="tin-tuc" class="btn btn-outline-dark mt-5 more-btn">
                    Xem thêm <span class="ms-1">›</span>
                </a>
            </div>
            <div class="col-lg-6 col-md-4 d-none d-md-block">
                <h3 class="news-title">
                    Hướng dẫn sử dụng
                </h3>
               <div class="news-content scroll-news">
                    <?php foreach($newshd as $v){ ?>
                    <div class="news-item">
                        <a href="<?=$v[$sluglang]?>">
                            <img src="<?=THUMBS?>/250x200x3/<?=UPLOAD_NEWS_L.$v['photo']?>" alt="<?=$v['name']?>">
                             <span class="news-info">
                                <p class="news-text"><?=$v['name']?></p>
                                <p class="news-desc"><?=$v['descs']?></p>
                            </span>
                        </a>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</section>