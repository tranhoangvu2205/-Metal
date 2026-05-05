<?php
include "config.php";

/* Paginations */
include LIBRARIES . "class/class.PaginationsAjax.php";
$pagingAjax = new PaginationsAjax();
$pagingAjax->perpage = (!empty($_GET['perpage'])) ? htmlspecialchars($_GET['perpage']) : 1;
$eShow = htmlspecialchars($_GET['eShow']);
$idList = (!empty($_GET['idList'])) ? htmlspecialchars($_GET['idList']) : 0;
$idCat = (!empty($_GET['idCat'])) ? htmlspecialchars($_GET['idCat']) : 0;
$p = (!empty($_GET['p'])) ? htmlspecialchars($_GET['p']) : 1;
$start = ($p - 1) * $pagingAjax->perpage;
$pageLink = "api/product.php?perpage=" . $pagingAjax->perpage;
$tempLink = "";
$where = "";
$params = array();

/* Math url */
if ($idList > 0) {
    $tempLink .= "&idList=" . $idList;
    $where .= " and id_list = ?";
    array_push($params, $idList);
}
if ($idCat > 0) {
    $tempLink .= "&idCat=" . $idCat;
    $where .= " and id_cat = ?";
    array_push($params, $idCat);
}
$tempLink .= "&p=";
$pageLink .= $tempLink;

/* Get data */
$sql = "select name$lang, slugvi, slugen, id, photo, regular_price, sale_price, discount, type from #_product where type='san-pham' $where and find_in_set('noibat',status) and find_in_set('hienthi',status) order by numb,id desc";
$sqlCache = $sql . " limit $start, $pagingAjax->perpage";
$items = $cache->get($sqlCache, $params, 'result', 7200);

/* Count all data */
$countItems = count($cache->get($sql, $params, 'result', 7200));

/* Get page result */
$pagingItems = $pagingAjax->getAllPageLinks($countItems, $pageLink, $eShow);
?>
<?php if ($countItems) { ?>
    <div class="owl-page owl-carousel owl-theme" data-aos-delay="100" data-aos="fade" data-aos-duration="800" data-items="screen:280|items:2|margin:0,screen:450|items:2|margin:0,screen:575|items:2|margin:25,screen:767|items:3|margin:25,screen:991|items:4|margin:25,screen:1199|items:5|margin:25" data-rewind="1" data-autoplay="0" data-loop="0" data-lazyload="0" data-mousedrag="1" data-touchdrag="1" data-smartspeed="500" data-autoplayspeed="3500" data-dots="0" data-nav="1" data-navcontainer=".control-product-item">
        <?php foreach ($items as $k => $v) { 
            $comment = new Comments($d, $func, $v['id'], 'san-pham');
        ?>
            <div class="item product-item box-shadow-0 box-shadow-0-hover">
                <div class="product">
                    <a href="<?=$v[$sluglang]?>">
                        <div class="img zoom ">
                            <picture class="scale-img">
                                <img data-src="<?=UPLOAD_PRODUCT_L.$v['photo']?>" alt="<?=$v['name'.$lang]?>" onerror="this.src='assets/images/noimage.png'" class="lazy" />
                            </picture>
                        </div>
                    </a>
                </div>
                <div class="title">
                    <h3 class="heading"><a href="<?=$v[$sluglang]?>" title="<?=$v['name'.$lang]?>"><?=$v['name'.$lang]?></a></h3>
                    <div class="item-pr-price">
                        <span class="product-item-price">Liên hệ</span>
                    </div>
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
                    </div>
                </div>
            </div>

        <?php } ?>
    </div>
    <div class="control-product-item control-owl transition"></div>
    <?php /*<div class="pagination-ajax"><?= $pagingItems ?></div>*/ ?>
    
<?php } ?>
<script type="text/javascript">
    $(document).ready(function() {
        NN_FRAMEWORK.OwlPage();
    });
</script>