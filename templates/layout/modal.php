<?php /*
<?php if (!empty($popup)) { ?>
    <!-- Modal popup -->
    <div class="modal fade" id="popup" tabindex="-1" role="dialog" aria-labelledby="popupModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="popupModalLabel"><?= $popup['name' . $lang] ?></h6>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <a href="<?= $popup['link'] ?>">
                        <?= $func->getImage(['sizes' => '800x530x1', 'upload' => UPLOAD_PHOTO_L, 'image' => $popup['photo'], 'alt' => 'Popup']) ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
<?php } ?>
*/ ?>

<?php /*
*/ ?>
<!-- Modal cart -->
<div class="modal fade" id="popup-cart" tabindex="-1" role="dialog" aria-labelledby="popup-cart-label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-top modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="popup-cart-label"><?= giohangcuaban ?></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body"></div>
        </div>
    </div>
</div>

<div class="modal fade exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="exampleModalLabel">Liên hệ đặt bàn</h3>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form class="validation-newsletter" method="post" action="" enctype="multipart/form-data">
                    <div class="newsletter-input">
                        <input type="text" class="form-control text-sm" id="fullname-newsletter" name="dataNewsletter[fullname]" placeholder="Họ và tên" required="">
                    </div>
                    <div class="newsletter-input">
                        <input type="phone" class="form-control text-sm" id="phone-newsletter" name="dataNewsletter[phone]"  placeholder="Số điện thoại" required="">
                    </div>

                    <div class="newsletter-input">
                        <input type="date" class="form-control text-sm" id="date-newsletter" name="dataNewsletter[date_booking]" min="<?=date('Y-m-d',time())?>" placeholder="Chọn ngày" >
                    </div>

                    <div class="newsletter-input">
                        <input type="time" class="form-control text-sm" id="time-newsletter" name="dataNewsletter[time_booking]" placeholder="Chọn giờ" >
                    </div>

                    <div class="newsletter-input">
                        <select name="dataNewsletter[menu_booking][]" class="form-control  select multiselect" multiple="multiple" >
                            <?php foreach($menuMon as $key => $value){ ?>
                                <option value="<?=$value['id']?>"><?=$value['name']?></option>
                            <?php }?>
                        </select>
                    </div>

                    <div class="newsletter-input">
                        <input type="number" class="form-control text-sm" id="customer-newsletter" name="dataNewsletter[customer]" placeholder="Số lượng khách" >
                    </div>

                    <div class="newsletter-button">
                        <input type="submit" class="btn btn-sm" name="submit-newsletter" value="Đăng ký">
                        <input type="hidden" class="btn btn-sm" name="recaptcha_response_newsletter" id="recaptchaResponseNewsletter" value="">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <?php /*<button type="button" class="btn btn-primary">Save changes</button>*/ ?>
            </div>
        </div>
    </div>
</div>

<div class="modal fade instructions exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="exampleModalLabel">Hướng dẫn chọn kích thước</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="modal-img-kt">
                    <img src="" alt="Hướng dẫn chọn kích thước">
                </div>
            </div>
            <?php /*
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Save changes</button>
            </div>
            */ ?>
        </div>
    </div>
</div>

<?php /*
<!-- Modal prototype -->
<button type="button" class="btn btn-primary" data-toggle="modal" data-target=".exampleModal">
	Open Modal
</button>
<div class="modal fade exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title" id="exampleModalLabel">Modal title</h6>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				...
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
				<button type="button" class="btn btn-primary">Save changes</button>
			</div>
		</div>
	</div>
</div>
*/ ?>