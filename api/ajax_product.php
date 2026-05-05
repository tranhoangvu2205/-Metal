<?php

include "config.php";

/* Paginations */
include LIBRARIES . "class/class.PaginationsAjax.php";
$pagingAjax = new PaginationsAjax();
$pagingAjax->perpage = (htmlspecialchars($_GET['perpage']) && $_GET['perpage'] > 0) ? htmlspecialchars($_GET['perpage']) : 1;
$eShow = htmlspecialchars($_GET['eShow']);
$idList = (isset($_GET['idList']) && $_GET['idList'] > 0) ? htmlspecialchars($_GET['idList']) : 0;
$idCat = (isset($_GET['idCat']) && $_GET['idCat'] > 0) ? htmlspecialchars($_GET['idCat']) : 0;
$idType = (isset($_GET['type']) && $_GET['type'] != '') ? htmlspecialchars($_GET['type']) : '';
$p = (isset($_GET['p']) && $_GET['p'] > 0) ? htmlspecialchars($_GET['p']) : 1;
$start = ($p - 1) * $pagingAjax->perpage;
$pageLink = "api/ajax_product.php?perpage=" . $pagingAjax->perpage;
$tempLink = "";
$where = "";
$params = array();

/* Math url */

if ($idList > 0) {
	$tempLink .= "&idList=" . $idList;
	$where .= " and id_list = " . $idList;
	array_push($params, $idList);
}
if ($idCat > 0) {
	$tempLink .= "&idCat=" . $idCat;
	$where .= " and id_cat = " . $idCat;
	array_push($params, $idCat);
}

$tempLink .= "&p=";
$pageLink .= $tempLink;

/* Get data */
$sql = "select name$lang, slugvi, slugen, id, photo, regular_price, sale_price, discount, type, view from #_product where type='san-pham' $where and find_in_set('noibat',status) and find_in_set('hienthi',status) order by numb,id desc";

$sqlCache = $sql . " limit $start, $pagingAjax->perpage";
$items = $cache->get($sqlCache, $params, 'result', 7200);

/* Count all data */
$countItems = count($cache->get($sql, $params, 'result', 7200));

/* Get page result */
$pagingItems = $pagingAjax->getAllPageLinks($countItems, $pageLink, $eShow);



// echo $sqlCache = $sql." limit $start, $pagingAjax->perpage";
//    $items = $cache->getCache($sqlCache,'result',7200);

// /* Count all data */
// $countItems = count($cache->getCache($sql,'result',7200));

// /* Get page result */
// $pagingItems = $pagingAjax->getAllPageLinks($countItems, $pageLink, $eShow);
?>
<?php if ($countItems) { ?>
	<div class="box-product">
		<div class="product-list">
			<?php foreach ($items as $k => $v) {
				$comment = new Comments($d, $func, $v['id'], 'san-pham');
			?>
				<div class="item-product">
					<a class="placeholder img scale-img" href="<?= $v[$sluglang] ?>"><img onerror="this.src='<?= THUMBS ?>/222x222x1/assets/images/noimage.png';" src="<?= WATERMARK ?>/product/222x222x1/<?= UPLOAD_PRODUCT_L . $v['photo'] ?>" alt="<?= $v['name' . $lang] ?>" class="w100"></a>
					<div class="placeholder content-product">
						<h3 class="name text-split text-center"><a href="<?= $v[$sluglang] ?>"><?= $v['name' . $lang] ?></a></h3>
						<div class="price-product text-center">
							<span class="price"> <?= $v['regular_price'] > 0 ? $func->formatMoney($v['regular_price']) : lienhe ?></span>
						</div>
						<div class="info">
							<div class="view">Lượt xem: <?= $v['view'] ?></div>
							<div class="comment-pro-detail">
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
				</div>
			<?php } ?>
		</div>
	</div>
	<?php /* <div class="pagination-ajax"><?= $pagingItems ?></div>	*/ ?>
<?php } ?>