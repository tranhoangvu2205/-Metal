<?= $flash->getMessages("frontend") ?>
<div class="content-main-ct">
  <h2 class="info-title">THÔNG TIN LIÊN HỆ</h2>
  <div class="ct-main">
    <div class="contact-info-section">
      <div class="info-card">
        <?= htmlspecialchars_decode($lienhe['content' . $lang]) ?>
      </div>
    </div>
    <div class="contact-inner">
      <form class="contact-form validation-contact" method="post" action="" enctype="multipart/form-data">

        <div class="form-row">
          <!-- Họ tên -->
          <div class="contact-input col-sm-12">
            <input type="text" class="form-control text-sm" id="fullname-contact" name="dataContact[fullname]" placeholder="<?= hoten ?>" value="<?= $flash->get('fullname') ?>" required oninvalid="this.setCustomValidity('Vui lòng nhập họ tên')" oninput="this.setCustomValidity('')" />
            <div class="invalid-feedback"><?= vuilongnhaphoten ?></div>
          </div>

          <div class="contact-input col-sm-12">
            <input
              type="tel"
              class="form-control text-sm"
              id="phone-contact"
              name="dataContact[phone]"
              placeholder="<?= sodienthoai ?>"
              value="<?= $flash->get('phone') ?>"
              pattern="0[0-9]{9}"
              required
              title="Số điện thoại gồm 10 chữ số, bắt đầu bằng 0"
              oninvalid="this.setCustomValidity(
                        this.value === '' 
                        ? 'Vui lòng nhập số điện thoại' 
                        : 'Số điện thoại không hợp lệ'
                    )"
              oninput="this.setCustomValidity('')" />
            <div class="invalid-feedback"><?= vuilongnhapsodienthoai ?></div>
          </div>
        </div>

        <div class="form-row">
          <!-- Địa chỉ -->
          <div class="contact-input col-sm-12">
            <input
              type="text"
              class="form-control text-sm"
              id="address-contact"
              name="dataContact[address]"
              placeholder="<?= diachi ?>"
              value="<?= $flash->get('address') ?>"
              required
              oninvalid="this.setCustomValidity('Vui lòng nhập địa chỉ')"
              oninput="this.setCustomValidity('')" />
            <div class="invalid-feedback"><?= vuilongnhapdiachi ?></div>
          </div>

                 <div class="contact-input col-sm-12">
            <input
              type="email"
              class="form-control text-sm"
              id="email-contact"
              name="dataContact[email]"
              placeholder="Email"
              value="<?= $flash->get('email') ?>"
              required
              oninvalid="this.setCustomValidity(
                        this.value === ''
                        ? 'Vui lòng nhập email'
                        : 'Email không hợp lệ'
                    )"
              oninput="this.setCustomValidity('')" />
            <div class="invalid-feedback"><?= vuilongnhapdiachiemail ?></div>
          </div>
        </div>

        <div class="contact-input">
          <input
            type="text"
            class="form-control text-sm"
            id="subject-contact"
            name="dataContact[subject]"
            placeholder="<?= chude ?>"
            value="<?= $flash->get('subject') ?>"
            required
            oninvalid="this.setCustomValidity('Vui lòng nhập chủ đề')"
            oninput="this.setCustomValidity('')" />
          <div class="invalid-feedback"><?= vuilongnhapchude ?></div>
        </div>

        <div class="contact-input">
          <textarea
            class="form-control text-sm"
            id="content-contact"
            name="dataContact[content]"
            placeholder="<?= noidung ?>"
            required
            oninvalid="this.setCustomValidity('Vui lòng nhập nội dung')"
            oninput="this.setCustomValidity('')"><?= $flash->get('content') ?></textarea>
          <div class="invalid-feedback"><?= vuilongnhapnoidung ?></div>
        </div>
        <div class="ft-sm" >
        <input type="submit" class="btn btn-primary mr-2" value="<?= gui ?>" > 
        <i class="fa-solid fa-paper-plane ct-icon"></i>
        </div>
        <input type="hidden" name="submit-contact" value="1">
        <input type="hidden" name="recaptcha_response_contact" id="recaptchaResponseContact">
      </form>
    </div>

  </div>
</div>
<div class="map-container">
           <iframe
              src="<?= $optsetting['coords_iframe'] ?>"
              allowfullscreen=""
              loading="lazy">
        </iframe>
        </div>