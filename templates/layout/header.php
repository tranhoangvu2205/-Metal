<header>
    <div class="header-wrapper">
        <div class="wrap-content">
            <div id="top-bar" class="top-bar">
                <div class="top-bar-container">
                    <div class="top-bar-left">
                        <marquee scrollamount="5">
                            <span class="hd-tt">VẬT TƯ KIM KHÍ TỔNG HỢP</span>
                        </marquee>
                        <div class="top-bar-info">
                            <a class="store" target="_blank" href="https://maps.google.com/?q=263 đường Lã Xuân Oai" data-title="263 đường Lã Xuân Oai">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>CỬA HÀNG</span>
                            </a>

                            <span class="divider"></span>
                            <span class="store" data-title="07:00 - 18:00 Các ngày trong tuần">
                                <i class="fas fa-clock"></i>
                                07:00 - 18:00
                            </span>
                        </div>
                    </div>
                    <div class="top-bar-center"></div>
                    <div class="top-bar-right">
                        <a href="https://kimkhiviethan.com/ho-tro/" class="btn ">
                            Hỗ trợ khách hàng
                        </a>
                        <span class="divider"></span>
                        <span class="btn-bao-gia" id="openBaoGia">
                            Báo giá công trình
                        </span>
                        <div class="popup-overlay" id="baoGiaPopup">
                            <div class="popup-box">
                                <span class="close-popup" id="closeBaoGia">&times;</span>
                                <h2>YÊU CẦU BÁO GIÁ</h2>
                                <p>Số lượng lớn hoặc nhu cầu riêng</p>

                                <form class="newsletter-form validation-newsletter" novalidate method="post" action="" enctype="multipart/form-data">
                                    <div class="form-row">
                                        <div class="newsletter-input col-sm-12">
                                            <input type="text" class="form-control text-sm" id="fullname-newsletter" name="dataNewsletter[fullname]" placeholder="<?= hoten ?> *" value="<?= $flash->get('fullname') ?>" required />
                                            <div class="invalid-feedback"><?= vuilongnhaphoten ?></div>
                                        </div>
                                        <div class="newsletter-input col-sm-12">
                                            <input type="tel" class="form-control text-sm" id="phone-newsletter" name="dataNewsletter[phone]" placeholder="<?= sodienthoai ?> *" value="<?= $flash->get('phone') ?>" pattern="[0]{1}[0-9]{9}" required />
                                            <div class="invalid-feedback"><?= vuilongnhapsodienthoai ?></div>
                                        </div>
                                        <div class="newsletter-input col-sm-12">
                                            <input type="email" class="form-control text-sm" id="email-newsletter" name="dataNewsletter[email]" placeholder="Email *" value="<?= $flash->get('email') ?>" required />
                                            <div class="invalid-feedback"><?= vuilongnhapdiachiemail ?></div>
                                        </div>
                                        <div class="newsletter-input col-sm-12">
                                            <input class="form-control text-sm" id="content-newsletter" name="dataNewsletter[content]" placeholder="Nội dung" value="<?= $flash->get('content') ?>" />
                                            <div class="invalid-feedback"><?= vuilongnhapnoidung ?></div>
                                        </div>
                                        <div class="newsletter-input col-sm-12">
                                            <input class="form-control text-sm" id="notes-newsletter" name="dataNewsletter[notes]" placeholder="Ghi chú" <?= $flash->get('notes') ?> />
                                            <div class="invalid-feedback"><?= vuilongnhapnoidung ?></div>
                                        </div>
                                        <div class="col-sm-12">
                                            <div class="button">
                                                <button type="submit" class="btn btn-theme btn-effect-default"><?= dangky ?></button>
                                            </div>
                                            <input type="hidden" name="submit-newsletter" value="1">
                                            <input type="hidden" name="recaptcha_response_newsletter" id="recaptchaResponseNewsletter">
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="wrap-content">
        <div id="masthead" class="header-main">
            <div class="header-row">
                <div class="header-col header-left">
                    <a href="" title="<?= $setting['name' . $lang] ?>"> <img onerror="this.src='thumbs/197x54x3/assets/images/noimage.png';" src="<?= THUMBS ?>/260x76x3/<?= UPLOAD_PHOTO_L . $logo['photo'] ?>" alt="<?= $setting['name' . $lang] ?>"> </a>
                </div>
                <div class="header-center">
                    <h2 class="company-name">
                        <span class="company-name-title">C.TY TNHH XÂY DỰNG TM & DV THÁI HOÀNG LONG</span>
                    </h2>
                    <p class="company-address">
                        Đ/C: 263 đường Lã Xuân Oai, Tăng Nhơn Phú A, Tp Thủ Đức
                    </p>
                </div>
                <div class="header-col header-right">
                    <div class="header-contact">
                        <div class="contact-icon">
                            <i class="fas fa-phone-volume"></i>
                        </div>
                        <div class="contact-info">
                            <span class="contact-label">Điện thoại tư vấn</span><br>
                            <span class="contact-hotline">0978 564 100<br>0949 805 863</span>
                        </div>
                    </div>
                    <div class="header-social">
                        <a href="<?=$optsetting['fanpage']?>" class="social-circle facebook">
                            <i class="fab fa-facebook-f"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-nav">
        <?php include TEMPLATE . LAYOUT . "menu.php"; ?>
    </div>

    </div>
</header>