<?php
if (!defined('SOURCES')) die("Error");

// $popup = $cache->get("select name$lang, photo, link from #_photo where type = ? and act = ? and find_in_set('hienthi',status) limit 0,1", array('popup', 'photo_static'), 'fetch', 7200);

$social = $cache->get("select name$lang, photo, link from #_photo where type = ? and find_in_set('hienthi',status) order by numb,id desc", array('social'), 'result', 7200);

$about = $cache->get("select name$lang as name,desc$lang as descs,content$lang as content,photo,photo2,urllink from #_static where type = ? limit 0,1", array('gioi-thieu'), 'fetch', 7200);

$contentSocial = $cache->get("select name$lang as name,desc$lang, content$lang,photo from #_static where type = ? limit 0,1", array('content-social'), 'fetch', 7200);

$slogan = $cache->get("select name$lang as name from #_static where type = ? limit 0,1", array('slogan'), 'fetch', 7200);


$slider = $cache->get("select name$lang,desc$lang, photo, link from #_photo where type = ? and find_in_set('hienthi',status) order by numb,id desc", array('slide'), 'result', 7200);

$sliderProduct = $cache->get("select name$lang, photo, link from #_photo where type = ? and find_in_set('hienthi',status) order by numb,id desc", array('slide-product'), 'result', 7200);

$bannerqc2 = $cache->get("select name$lang, photo, link from #_photo where type = ? and find_in_set('hienthi',status) order by numb,id desc", array('banner-qc2'), 'result', 7200);

$slidebrand = $cache->get("select name$lang, photo, link from #_photo where type = ? and find_in_set('hienthi',status) order by numb,id desc", array('slide-brand'), 'result', 7200);

$bannerAdvertisement = $cache->get("select id, photo, options from #_photo where type = ? and act = ? limit 0,1", array('img-qc', 'photo_static'), 'fetch', 7200);

$bannerWhy = $cache->get("select id, photo, options from #_photo where type = ? and act = ? limit 0,1", array('img-why', 'photo_static'), 'fetch', 7200);

$bannerHot = $cache->get("select id, photo, options from #_photo where type = ? and act = ? limit 0,1", array('img-product-hot', 'photo_static'), 'fetch', 7200);

$sql = "
    SELECT l.id, l.name$lang AS name, l.slugvi, l.slugen, l.photo,
           COUNT(p.id) AS count
    FROM #_product_list l
    LEFT JOIN #_product p ON p.id_list = l.id AND FIND_IN_SET('hienthi', p.status)
    WHERE l.type = ? 
      AND FIND_IN_SET('showcata', l.status)
      AND FIND_IN_SET('hienthi', l.status)
    GROUP BY l.id
    ORDER BY l.numb, l.id ASC
";

$listCatalogy = $cache->get($sql, array('san-pham'), 'result', 7200);

//$feeback = $cache->get("select name$lang as name, photo, desc$lang as descs from #_news where type = ? and find_in_set('noibat',status) and find_in_set('hienthi',status) order by numb,id desc", array('cam-nhan-hoc-vien'), 'result', 7200);

$whychoome = $cache->get("select name$lang as name, photo, desc$lang as descs from #_news where type = ? and find_in_set('noibat',status) and find_in_set('hienthi',status) order by numb,id desc", array('vi-sao'), 'result', 7200);

$countNumber = $cache->get("select name$lang as name, photo, desc$lang as descs from #_news where type = ? and find_in_set('noibat',status) and find_in_set('hienthi',status) order by numb,id desc", array('so-dem'), 'result', 7200);

$support = $cache->get("select name$lang as name, photo, desc$lang as descs from #_news where type = ? and find_in_set('noibat',status) and find_in_set('hienthi',status) order by numb,id desc", array('support'), 'result', 7200);

$trendColor = $cache->get("select name$lang as name, photo, desc$lang as descs,content$lang as content from #_news where type = ? and find_in_set('noibat',status) and find_in_set('hienthi',status) order by numb,id desc", array('xu-huong-mau'), 'result', 7200);

// $listCatalogy = $cache->get("select name$lang as name, slugvi, slugen, id,photo,color from #_product_list where type = ? and find_in_set('showcata',status)  and find_in_set('hienthi',status) order by numb,id asc", array('san-pham'), 'result', 7200);

$splistnb = $cache->get("select name$lang as name, slugvi, slugen, id,desc$lang as descs, photo from #_product_list where type = ?  and find_in_set('hienthi',status) and find_in_set('noibat',status) order by numb,id desc", array('san-pham'), 'result', 7200);

$productHot = $cache->get("select name$lang, slugvi, slugen, id,desc$lang,photo,regular_price, sale_price, discount from #_product where type = ?  and find_in_set('hienthi',status) and find_in_set('hot',status) order by numb,id desc", array('san-pham'), 'result', 7200);

$productnb = $cache->get("select name$lang, slugvi, slugen, id,desc$lang,photo,regular_price, sale_price, discount from #_product where type = ?  and find_in_set('hienthi',status) and find_in_set('noibat',status) order by numb,id desc", array('san-pham'), 'result', 7200);

$newsnb = $cache->get("select name$lang as name, slugvi, slugen, id,desc$lang as descs,photo,date_created from #_news where type = ?  and find_in_set('hienthi',status) and find_in_set('noibat',status) order by numb,id desc limit 2", array('tin-tuc'), 'result', 7200);

$newshd = $cache->get("select name$lang, photo, slugvi, desc$lang from #_news where type = ? and id_list = ? and find_in_set('hienthi', status) and find_in_set('noibat', status) order by numb,id desc limit 2", array('dich-vu', 12), 'result', 7200); 

$tieuchi = $cache->get("select name$lang as name, slugvi, slugen, id,desc$lang as descs,photo,date_created from #_news where type = ?  and find_in_set('hienthi',status) and find_in_set('noibat',status) order by numb,id desc", array('tieu-chi'), 'result', 7200);

// $listBoCuc1 = $cache->get("select name$lang as name, slugvi, slugen, id,photo,color from #_product_list where type = ? and find_in_set('bocuc1',status)  and find_in_set('hienthi',status) order by numb,id asc", array('san-pham'), 'result', 7200);

$newsall = $cache->get("select name$lang as name, slugvi, slugen, id,desc$lang as descs,photo,date_created,view from #_news where type = ?  and find_in_set('hienthi',status)  order by numb,id desc", array('tin-tuc'), 'result', 7200);

$project = $cache->get("select name$lang as name, slugvi, slugen, id,desc$lang as descs,photo,date_created,view from #_news where type = ? and find_in_set('noibat',status) and find_in_set('hienthi',status)  order by numb,id desc limit 0,6", array('du-an'), 'result', 7200);

$workflow = $cache->get("select name$lang as name, slugvi, slugen, id,desc$lang as descs,photo,date_created,view, numb from #_news where type = ?  and find_in_set('hienthi',status)  order by numb,id desc", array('quy-trinh'), 'result', 7200);

$customer = $cache->get("select name$lang as name, slugvi, slugen, id,desc$lang as descs,photo,date_created,options from #_news where type = ?  and find_in_set('hienthi',status) and find_in_set('noibat',status) order by numb,id desc", array('khach-hang'), 'result', 7200);

$video_index = $d->rawQuery("select link_video, id, name$lang as name, photo from #_photo where type = ? and act <> ? and find_in_set('noibat',status) and find_in_set('hienthi',status) order by numb, id desc", array('video', 'photo_static'));

//$albumIndex = $cache->get("select photo, name$lang as name, desc$lang, slugvi, slugen, id from #_product where type = ? and find_in_set('noibat',status) and find_in_set('hienthi',status) order by numb,id desc", array('thu-vien-anh'), 'result', 7200);

/* SEO */
$seoDB = $seo->getOnDB(0, 'setting', 'update', 'setting');
if (!empty($seoDB['title' . $seolang])) $seo->set('h1', $seoDB['title' . $seolang]);
if (!empty($seoDB['title' . $seolang])) $seo->set('title', $seoDB['title' . $seolang]);
if (!empty($seoDB['keywords' . $seolang])) $seo->set('keywords', $seoDB['keywords' . $seolang]);
if (!empty($seoDB['description' . $seolang])) $seo->set('description', $seoDB['description' . $seolang]);
$seo->set('url', $func->getPageURL());
$imgJson = (!empty($logo['options'])) ? json_decode($logo['options'], true) : null;
if (empty($imgJson) || ($imgJson['p'] != $logo['photo'])) {
    $imgJson = $func->getImgSize($logo['photo'], UPLOAD_PHOTO_L . $logo['photo']);
    $seo->updateSeoDB(json_encode($imgJson), 'photo', $logo['id']);
}
if (!empty($imgJson)) {
    $seo->set('photo', $configBase . THUMBS . '/' . $imgJson['w'] . 'x' . $imgJson['h'] . 'x2/' . UPLOAD_PHOTO_L . $logo['photo']);
    $seo->set('photo:width', $imgJson['w']);
    $seo->set('photo:height', $imgJson['h']);
    $seo->set('photo:type', $imgJson['m']);
}



