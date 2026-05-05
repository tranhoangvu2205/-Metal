<div class="grid-pro-detail w-clear">
    <div class="full-content-detail-product row">
        <div class="left-product col-12 col-xs-12 col-md-9">
            <div class="row">
                <div class="left-pro-detail col-12 col-lg-6">
                    <a id="Zoom-1" class="MagicZoom productTop1_fotorama" data-options="zoomMode: off; hint: off; rightClick: true; selectorTrigger: hover; expandCaption: false; history: false;" href="<?= ASSET . THUMBS ?>/540x540x1/<?= UPLOAD_PRODUCT_L . $rowDetail['photo'] ?>" title="<?= $rowDetail['name' . $lang] ?>">
                        <?= $func->getImage(['isLazy' => false, 'sizes' => '540x540x1', 'isWatermark' => false, 'prefix' => 'product', 'upload' => UPLOAD_PRODUCT_L, 'image' => $rowDetail['photo'], 'alt' => $rowDetail['name' . $lang]]) ?>
                    </a>
                    <?php if ($rowDetailPhoto) {
                        if (count($rowDetailPhoto) > 0) { ?>
                            <div class="gallery-thumb-pro">
                                <div class="owl-page owl-carousel owl-theme owl-pro-detail" data-items="screen:0|items:5|margin:10" data-nav="1" data-navcontainer=".control-pro-detail">
                                    <div>
                                        <a class="thumb-pro-detail" data-zoom-id="Zoom-1" href="<?= ASSET . THUMBS ?>/540x540x2/<?= UPLOAD_PRODUCT_L . $rowDetail['photo'] ?>" title="<?= $rowDetail['name' . $lang] ?>">
                                            <?= $func->getImage(['isLazy' => false, 'sizes' => '540x540x2', 'isWatermark' => false, 'prefix' => 'product', 'upload' => UPLOAD_PRODUCT_L, 'image' => $rowDetail['photo'], 'alt' => $rowDetail['name' . $lang]]) ?>
                                        </a>
                                    </div>
                                    <?php foreach ($rowDetailPhoto as $v) { ?>
                                        <div>
                                            <a class="thumb-pro-detail" data-zoom-id="Zoom-1" href="<?= ASSET . THUMBS ?>/540x540x2/<?= UPLOAD_PRODUCT_L . $v['photo'] ?>" title="<?= $rowDetail['name' . $lang] ?>">
                                                <?= $func->getImage(['isLazy' => false, 'sizes' => '540x540x2', 'isWatermark' => false, 'prefix' => 'product', 'upload' => UPLOAD_PRODUCT_L, 'image' => $v['photo'], 'alt' => $rowDetail['name' . $lang]]) ?>
                                            </a>
                                        </div>
                                    <?php } ?>
                                </div>
                                <div class="control-pro-detail control-owl transition"></div>
                            </div>
                    <?php } } ?>
                </div>
                <div class="right-pro-detail col-12 col-md-12 col-lg-6 mt-3">
                    <div class="fixed-detail">
                        <p class="title-pro-detail mb-2"><?= $rowDetail['name' . $lang] ?></p>
                        
                        <div class="comment-pro-detail mb-3">
                            <div class="comment-star mb-0 mr-2">
                                <i class="far fa-star"></i>
                                <i class="far fa-star"></i>
                                <i class="far fa-star"></i>
                                <i class="far fa-star"></i>
                                <i class="far fa-star"></i>
                                <span style="width: <?= $comment->avgStar() ?>%">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </span>
                            </div>
                            <div class="comment-count"><a>(<?= $comment->total ?> nhận xét)</a></div>
                        </div>
                    

                        <div class="social-plugin social-plugin-pro-detail w-clear">
                            <?php
                            $params = array();
                            $params['oaid'] = $optsetting['oaidzalo'];
                            echo $func->markdown('social/share', $params);
                            ?>
                        </div>
                        <div class="desc-pro-detail"><?= nl2br($func->decodeHtmlChars($rowDetail['desc' . $lang])) ?></div>
                        <ul class="attr-pro-detail">
                            <?php if (!empty($rowDetail['code'])) { ?>
                                <li class="w-clear">
                                    <label class="attr-label-pro-detail"><?= masp ?>:</label>
                                    <div class="attr-content-pro-detail"><span class="change-code" ></span><?= $rowDetail['code'] ?></div>
                                </li>
                            <?php } ?>
                            <?php if (!empty($productBrand['id'])) { ?>
                                <li class="w-clear">
                                    <label class="attr-label-pro-detail"><?= thuonghieu ?>:</label>
                                    <div class="attr-content-pro-detail"><a class="text-decoration-none" href="<?= $productBrand[$sluglang] ?>" title="<?= $productBrand['name' . $lang] ?>"><?= $productBrand['name' . $lang] ?></a></div>
                                </li>
                            <?php } ?>
                            
                            <li class="w-clear">
                                <label class="attr-label-pro-detail"><?= gia ?>:</label>
                                <div class="attr-content-pro-detail">
                                    <?php if ($rowDetail['sale_price']) { ?>
                                        <span class="price-new-pro-detail"><?= $func->formatMoney($rowDetail['sale_price']) ?></span>
                                        <span class="price-old-pro-detail"><?= $func->formatMoney($rowDetail['regular_price']) ?></span>
                                        <span class="price-discount-pro-detail">-<?=$rowDetail['discount']?>%</span>
                                    <?php } else { ?>
                                        <span class="price-new-pro-detail"><?= ($rowDetail['regular_price']) ? $func->formatMoney($rowDetail['regular_price']) : lienhe ?></span>
                                    <?php } ?>
                                </div>
                            </li>
                            
                            <?php if($config['order']['advance'] == true){ ?>
                                <?php if(!empty($rowSize)) { ?>
                                    <p class="pro_guarantee__label proprice_item_label f-title mb-0">Size: </p>
                                    <div class="proprice_group">
                                        <?php foreach ($rowSize as $k => $v) {
                                            $productSize = $d->rawQuery("select id_parent, size, price_new,macode from table_variants1 where id_parent = ? and size = ? order by price_new asc, price_old asc", array($rowDetail['id'], $v['id']));
                                            $gia_min = 0;
                                            foreach ($productSize as $key => $value) {
                                                if($value['price_new'] > 0) {
                                                    $gia_min = $value['price_new'];
                                                    break;
                                                }
                                                else {
                                                    $gia_min = 0;
                                                }
                                            }
                                        ?>
                                        <div class="proprice_item proprice_item_size" data-id="<?=$v['id']?>" data-code="<?=$value['macode']?>" data-tab="<?=$k?>" data-min_price="<?=($gia_min>0) ? number_format($gia_min) : 0?>">
                                            <a class="transition proprice_action">
                                                <span><?=$v['name'.$lang]?></span>
                                            </a>
                                        </div>
                                        <?php } ?>
                                    </div>
                                    <p class="pro_guarantee__label proprice_item_label f-title mb-0">Màu sắc:</p>
                                    <div class="prod_details_color">
                                        <?php foreach ($rowColor as $k => $v) {
                                            $productColor = $d->rawQuery("select id_parent, color, photo,macode from table_variants where id_parent = ? and color = ?", array($rowDetail['id'], $v['id']));
                                        ?>
                                            <div class="align-items-center">
                                                <?php foreach ($productColor as $key2 => $value2) {
                                                    $color_name = $d->rawQueryOne("select namevi, id, color from table_color where id = ?", array($value2['color']));
                                                    // $variants_check = $d->rawQueryOne("select id from table_product_sale where id_parent = ? and id_color = ? limit 1",array($rowDetail['id'],$value2['color']));
                                                    // if(!$variants_check['id'] or $variants_check['id']=='' or $variants_check['id']==0) continue;
                                                ?>
                                                <div class="proprice_item_color proprice_item1" 
                                                    data-photo="<?=$value2['photo']?>" 
                                                    data-img="<?=THUMBS?>/740x740x1/<?=UPLOAD_PRODUCT_L.$value2['photo']?>" 
                                                    data-id="<?=$value2['color']?>" data-id_prod="<?=$rowDetail['id']?>" data-code="<?=$value2['macode']?>">
                                                    <span class="sty_color  d-block" style="background: #<?=preg_replace('/\s+/', '', $color_name['color'])?>;"></span>
                                                </div>
                                                <?php } ?>
                                            </div>
                                        <?php } ?>
                                    </div>
                                <?php } ?>
                            <?php } ?>

                            <?php if(CARTSITE == true) { ?>
                                <li class="w-clear">
                                    <div class="content-cart-quantity-button d-flex justify-content-between" >
                                        <div class="attr-content-pro-detail d-block">
                                            <div class="quantity-pro-detail">
                                                <span class="quantity-minus-pro-detail">-</span>
                                                <input type="number" class="qty-pro" min="1" value="1" readonly />
                                                <span class="quantity-plus-pro-detail">+</span>
                                            </div>
                                        </div>


                                        <div class="cart-pro-detail">
                                            <div class="addtocart_button">
                                                <button class="btn btn-effect-default addcart btn-red button_cart product_add_to_cart" data-id="<?= $rowDetail['id'] ?>" data-action="addnow">
                                                    <span class="button_cart__heading">Thêm vào giỏ</span>
                                                    <span class="button_cart__desc">và mua sản phẩm khác</span>
                                                </button>
                                                <button class="btn btn-effect-default addcart btn-green button_cart_now product_add_to_cart_now" data-id="<?= $rowDetail['id'] ?>" data-action="buynow">
                                                    <span class="button_cart__heading">Mua Ngay</span>
                                                    <span class="button_cart__desc">Thanh toán ngay</span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                   

                                </li>
                            <?php } ?>

                            <?php /* Dành cho giỏ hàng size - color không đổi giá ?>
                                <li class="color-block-pro-detail w-clear">
                                    <label class="attr-label-pro-detail d-block"><?= mausac ?>:</label>
                                    <div class="attr-content-pro-detail d-block">
                                        <?php foreach ($rowColor as $k => $v) { ?>
                                            <?php if ($v['type_show'] == 1) { ?>
                                                <label for="color-pro-detail-<?= $v['id'] ?>" class="color-pro-detail text-decoration-none" data-idproduct="<?= $rowDetail['id'] ?>" style="background-image: url(<?= UPLOAD_COLOR_L . $v['photo'] ?>)">
                                                    <input type="radio" value="<?= $v['id'] ?>" id="color-pro-detail-<?= $v['id'] ?>" name="color-pro-detail">
                                                </label>
                                            <?php } else { ?>
                                                <label for="color-pro-detail-<?= $v['id'] ?>" class="color-pro-detail text-decoration-none" data-idproduct="<?= $rowDetail['id'] ?>" style="background-color: #<?= $v['color'] ?>">
                                                    <input type="radio" value="<?= $v['id'] ?>" id="color-pro-detail-<?= $v['id'] ?>" name="color-pro-detail">
                                                </label>
                                            <?php } ?>
                                        <?php } ?>
                                    </div>
                                </li>
                                <li class="size-block-pro-detail w-clear">
                                    <label class="attr-label-pro-detail d-block"><?= kichthuoc ?>:</label>
                                    <div class="attr-content-pro-detail d-block">
                                        <?php foreach ($rowSize as $k => $v) { ?>
                                            <label for="size-pro-detail-<?= $v['id'] ?>" class="size-pro-detail text-decoration-none">
                                                <input type="radio" value="<?= $v['id'] ?>" id="size-pro-detail-<?= $v['id'] ?>" name="size-pro-detail">
                                                <?= $v['name' . $lang] ?>
                                            </label>
                                        <?php } ?>
                                    </div>
                                </li>
                            <li class="w-clear">
                                <label class="attr-label-pro-detail d-block"><?= soluong ?>:</label>
                                <div class="attr-content-pro-detail d-block">
                                    <div class="quantity-pro-detail">
                                        <span class="quantity-minus-pro-detail">-</span>
                                        <input type="number" class="qty-pro" min="1" value="1" readonly />
                                        <span class="quantity-plus-pro-detail">+</span>
                                    </div>
                                </div>
                            </li>
                            <?php */ ?>
                            <li class="w-clear">
                                <label class="attr-label-pro-detail"><?= luotxem ?>:</label>
                                <div class="attr-content-pro-detail"><?= $rowDetail['view'] ?></div>
                            </li>
                        </ul>

                        <div class="box-tv">
                            <h5>NHẬP THÔNG TIN ĐỂ ĐƯỢC TƯ VẤN</h5>
                            <form id="FormNewsletter" class="form-newsletter validation-newsletter" novalidate="" method="post" action="" enctype="multipart/form-data">
                                <div class="newsletter-input">
                                    <input type="phone" class="form-control" id="email" name="dataNewsletter1[phone]" placeholder="Số điện thoại" required="">
                                </div>
                                <div class="newsletter-button">
                                    <input type="submit" name="submit-newsletter" value="" disabled>
                                    <input type="hidden" name="recaptcha_response_newsletter" id="recaptchaResponseNewsletter">
                                </div>
                            </form>   
                        </div>


                            <div class="pr-element-button-contact">
                                <p class="heading">Liên hệ đặt hàng nhanh chóng qua</p>
                                <div class="buttons-contact">
                                    <a href="https://zalo.me/<?= preg_replace('/[^0-9]/', '', $optsetting['zalo']); ?>" target="_blank">
                                        <img data-src="assets/images/zalo.png" alt="<?=$rowDetail['name'.$lang]?>" title="<?=$rowDetail['name'.$lang]?>" onerror="this.src='assets/images/noimage.png'" class="lazy" />
                                    </a>
                                    <a href="<?=$optsetting['messenger']?>" target="_blank">
                                        <img
                                            data-src="assets/images/messenger.jpg"
                                            alt="<?=$rowDetail['name'.$lang]?>"
                                            title="<?=$rowDetail['name'.$lang]?>"
                                            onerror="this.src='assets/images/noimage.png'"
                                            class="lazy"
                                        />
                                    </a>
                                </div>
                            </div>

                    </div>
                </div>


                <div class="tabs-pro-detail">
                    <ul class="nav nav-tabs" id="tabsProDetail" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="info-pro-detail-tab" data-toggle="tab" href="#info-pro-detail" role="tab"><?= thongtinsanpham ?></a>
                        </li>
                        <?php /*
                        <li class="nav-item">
                            <a class="nav-link" id="commentfb-pro-detail-tab" data-toggle="tab" href="#commentfb-pro-detail" role="tab"><?= binhluan ?></a>
                        </li>
                        */ ?>
                    </ul>
                    <div class="tab-content pt-4 pb-4" id="tabsProDetailContent">
                        <div class="tab-pane fade show autoHeight active" id="info-pro-detail" role="tabpanel">
                            <?= $func->decodeHtmlChars($rowDetail['content' . $lang]) ?>
                        </div>
                        <?php /*
                        <div class="tab-pane fade" id="commentfb-pro-detail" role="tabpanel">
                            <div class="fb-comments" data-href="<?= $func->getCurrentPageURL() ?>" data-numposts="3" data-colorscheme="light" data-width="100%"></div>
                        </div>
                        */ ?>
                    </div>
                </div>

            </div>
        </div>
        <div class="right-product col-12 col-xs-12 col-md-3 sidebar">
            <div class="box-sidebar sidebar-border-radius">
                <div class="title-sidebar">
                    <h6> Khách hàng vừa đặt </h6>   
                </div>
                <div class="content-sidebar">
                    <div class="slick-sidebar sidebar-item-list">
                        <?php foreach ($khachhangvuamua as $key => $value) {?>
                            <div>
                                <div class="item">
                                    <p class="line-clamp-2 mb-0">
                                        <span class="customer-name"><?=$value['name']?></span>
                                        đã mua sản phẩm
                                        <span class="customer-product-name"><?=$value['descs']?></span>
                                        <span class="date"><?=date('d/m/Y',time())?></span>
                                    </p>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>      
            </div>

            <div class="box-sidebar sidebar-border-radius">
                <div class="title-sidebar">
                    <h6> Cam kết </h6>   
                </div>
                <div class="content-sidebar">
                    <div class="sidebar-item-list">
                        <?php foreach ($camket as $key => $value) {?>
                            <div class="item item<?=$key?>" data-aos-delay="0" data-aos=" " data-aos-duration="500">
                                <div class="img">
                                    <a href="" title="<?=$value['name']?>">
                                        <img data-src="<?=UPLOAD_NEWS_L.$value['photo']?>" alt="<?=$value['name']?>" title="<?=$value['name']?>" onerror="this.src='assets/images/noimage.png'" class="lazy" />
                                    </a>
                                </div>
                                <div class="title">
                                    <p class="heading"><a href="" title="<?=$value['name']?>"><?=$value['name']?></a></p>
                                    <p class="des"><a href="" title="<?=$value['name']?>"><?=$value['descs']?></a></p>
                                </div>
                            </div>

                        <?php } ?>
                    </div>
                </div>      
            </div>
        </div>
    </div>
    <div class="w-clear"></div>

    <?php /*
    <div class="tags-pro-detail w-clear">
        <?php if (!empty($rowTags)) {
            foreach ($rowTags as $v) { ?>
                <a class="btn btn-sm btn-danger rounded" href="<?= $v[$sluglang] ?>" title="<?= $v['name' . $lang] ?>"><i class="fas fa-tags"></i><?= $v['name' . $lang] ?></a>
        <?php }
        } ?>
    </div>
    */ ?>

    <?php include TEMPLATE . "product/comment.php"; ?>

</div>

<div class="title-main"><span>Sản phẩm liên quan</span></div>
<div class="content-main w-clear">
        <?php if (!empty($product)) {
            echo $func->GetProducts($product, 'row');
        ?>  
 
    <?php } else { ?>
        <div class="col-12">
            <div class="alert alert-warning w-100" role="alert">
                <strong><?= khongtimthayketqua ?></strong>
            </div>
        </div>
    <?php } ?>
    <?php /*
    <div class="clear"></div>
    <div class="col-12">
        <div class="pagination-home w-100"><?= (!empty($paging)) ? $paging : '' ?></div>
    </div>
    */ ?>
</div>
<?php if($recently_viewed) { ?>
    <div class="mt-4">
        <div class="title-main"><span><?= sanphamdaxem ?></span></div>
        <div class="content-main w-clear">
            <?php if (!empty($product)) {
                echo $func->GetProducts($recently_viewed, 'row');
            } else { ?>
                <div class="col-12">
                    <div class="alert alert-warning w-100" role="alert">
                        <strong><?= khongtimthayketqua ?></strong>
                    </div>
                </div>
            <?php } ?>
            <div class="clear"></div>
        </div>
    </div>

<?php } ?>