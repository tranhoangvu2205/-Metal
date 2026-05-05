<section class="wrap-newsletter">
    <div class="wrap-content">
        <div class="title">
            <h2>Để lại thông tin để nhận tư vấn từ chúng tôi</h2>
        </div>

        <div class="box-form-newsletter">
            <form class="newsletter-form validation-newsletter" novalidate method="post" action="" enctype="multipart/form-data">
                <div class="form-row">
                    <div class="newsletter-input col-sm-12">
                        <input type="text" class="form-control text-sm" id="fullname-newsletter" name="dataNewsletter[fullname]" placeholder="<?= hoten ?> *" value="<?= $flash->get('fullname') ?>" required />
                        <div class="invalid-feedback"><?= vuilongnhaphoten ?></div>
                    </div>
                    <div class="newsletter-input col-sm-6">
                        <input type="number" class="form-control text-sm" id="phone-newsletter" name="dataNewsletter[phone]" placeholder="<?= sodienthoai ?> *" value="<?= $flash->get('phone') ?>" required />
                        <div class="invalid-feedback"><?= vuilongnhapsodienthoai ?></div>
                    </div>
                    <div class="newsletter-input col-sm-6">
                        <input type="email" class="form-control text-sm" id="email-newsletter" name="dataNewsletter[email]" placeholder="Email *" value="<?= $flash->get('email') ?>" required />
                        <div class="invalid-feedback"><?= vuilongnhapdiachiemail ?></div>
                    </div>
                    <div class="newsletter-input col-sm-12">
                        <input class="form-control text-sm" id="content-newsletter" name="dataNewsletter[content]" placeholder="Nội dung" value="<?= $flash->get('content') ?>" />
                        <div class="invalid-feedback"><?= vuilongnhapnoidung ?></div>
                    </div>
                    <div class="newsletter-input col-sm-6">
                        <input class="form-control text-sm" id="notes-newsletter" name="dataNewsletter[notes]" placeholder="Ghi chú" <?= $flash->get('notes') ?> />
                        <div class="invalid-feedback"><?= vuilongnhapnoidung ?></div>
                    </div>
                    <div class="col-sm-6">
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
</section>