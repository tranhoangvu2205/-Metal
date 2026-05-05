<footer>
    <div class="bg-slider-footer">
        <div class="section-slide-brand">
             <button class="podcast-nav podcast-arrow-prev"><i class="fa-solid fa-angle-left"></i></button>
            <div class="brand-slider">    
            <?php foreach ($slidebrand as $v) { ?>
                <div><img src="<?= THUMBS ?>/137x137x1/<?= UPLOAD_PHOTO_L . $v['photo'] ?>" alt="<?= $v['name'] ?>"></div>
            <?php } ?>
            </div>
             <button class="podcast-nav podcast-arrow-next"><i class="fa-solid fa-angle-right"></i></button>
        </div>
    </div>
    <div class="footer-area">
        <div class="footer-bg-overlay"></div>
        <div class="container">
            <div class="row py-4">
                <div class="col-lg-4 col-md-6 mb-3">
                    <div class="logo-footer">
                        <a href="" title="<?= $setting['name' . $lang] ?>"> <img onerror="this.src='thumbs/200x54x3/assets/images/noimage.png';" src="<?= THUMBS ?>/200x54x3/<?= UPLOAD_PHOTO_L . $logo['photo'] ?>" alt="<?= $setting['name' . $lang] ?>"> </a>                    
                    </div>
                    <?= htmlspecialchars_decode(str_replace( 'http://localhost',$http . $_SERVER['HTTP_HOST'],$footer['content' . $lang]))?>
                    <div class="footer-social">
                        <a href="<?=$optsetting['fanpage']?>"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-tiktok"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-3">
                    <div class="row">
                        <div class="col-6">
                            <h5>Thông tin</h5>
                            <ul>
                                    <li><a href="<?= $config_base ?>gioi-thieu">Giới thiệu</a></li>
                                  <li><a href="<?= $config_base ?>san-pham">Sản phẩm</a></li>
                                  <li><a href="<?= $config_base ?>dich-vu">Dịch vụ</a></li>
                                  <li><a href="<?= $config_base ?>tin-tuc">Tin tức</a></li>
                                  <li><a href="<?= $config_base ?>lien-he">Liên hệ</a></li>
                            </ul>
                        </div>
                        <div class="col-6">
                            <h5>Hỗ trợ</h5>
                            <ul>
                                <li><a href="#">Thanh toán</a></li>
                                <li><a href="#">Vận chuyển</a></li>
                                <li><a href="#">Bảo hành</a></li>
                                <li><a href="#">Quy định</a></li>
                                <li><a href="#">Điều khoản</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-3">
                    <h5>Doanh nghiệp</h5>
                    <?= htmlspecialchars_decode(str_replace( 'http://localhost',$http . $_SERVER['HTTP_HOST'],$doanhnghiep['content' . $lang]))?>
                    <img src="./assets/images/tb-bct.png.webp" alt="Thương hiệu đã đăng ký Bộ Công Thương" class="mt-2 img-bct">
                </div>
            </div>
        </div>

        <div class="footer-copyright pb-4 pt-3 ">
            Copyright © 2026 C.ty TNHH Thái Hoàng Long
        </div>
    </div>
</footer>