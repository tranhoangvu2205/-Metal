<?php

if (!defined('SOURCES')) die("Error");

/* Query allpage */

$favicon = $cache->get("select photo from #_photo where type = ? and act = ? and find_in_set('hienthi',status) limit 0,1", array('favicon', 'photo_static'), 'fetch', 7200);

$logo = $cache->get("select id, photo, options from #_photo where type = ? and act = ? limit 0,1", array('logo', 'photo_static'), 'fetch', 7200);

//$logoFooter = $cache->get("select id, photo, options from #_photo where type = ? and act = ? limit 0,1", array('logo-footer', 'photo_static'), 'fetch', 7200);
$slogan1 = $cache->get("select name$lang as name from #_static where type = ? limit 0,1", array('slogan1'), 'fetch', 7200);
$social = $cache->get("select name$lang, photo, link from #_photo where type = ? and find_in_set('hienthi',status) order by numb,id desc", array('social'), 'result', 7200);

$social2 = $cache->get("select name$lang, photo, link from #_photo where type = ? and find_in_set('hienthi',status) order by numb,id desc", array('social2'), 'result', 7200);

$splistmenu = $cache->get("select name$lang as name, slugvi, slugen, id from #_product_list where type = ? and find_in_set('hienthi',status) order by numb,id desc", array('san-pham'), 'result', 7200);

$splistnews = $cache->get("select name$lang as name, slugvi, slugen, id from #_news_list where type = ? and find_in_set('hienthi',status) order by numb,id desc", array('tin-tuc'), 'result', 7200);

//$splistmenuCheck = $cache->get("select name$lang as name, slugvi, slugen, id from #_product_list where type = ? and find_in_set('menu',status) and find_in_set('hienthi',status) order by numb,id desc", array('san-pham'), 'result', 7200);

$cataProList = $cache->get("select name$lang as name, slugvi, slugen, id,photo from #_product_list where type = ? and find_in_set('hienthi',status) order by numb,id desc", array('san-pham'), 'result', 7200);
$slidebrand = $cache->get("select name$lang, photo, link from #_photo where type = ? and find_in_set('hienthi',status) order by numb,id desc", array('slide-brand'), 'result', 7200);

// $ttlist = $cache->get("select name$lang, slugvi, slugen, id from #_news_list where type = ? and find_in_set('hienthi',status) order by numb,id desc", array('tin-tuc'), 'result', 7200);

//$splistInPage = $cache->get("select name$lang as name, slugvi, slugen, id,desc$lang as descs from #_product_list where type = ?  and find_in_set('hienthi',status)  order by numb,id desc", array('san-pham'), 'result', 7200);

$footer = $cache->get("select name$lang, content$lang from #_static where type = ? limit 0,1", array('footer'), 'fetch', 7200);

$doanhnghiep = $cache->get("select name$lang, content$lang from #_static where type = ? limit 0,1", array('doanh-nghiep'), 'fetch', 7200);

$splist = $cache->get("select name$lang as name, slugvi, slugen, id,desc$lang as descs from #_product_list where type = ?  and find_in_set('hienthi',status)  order by numb,id desc", array('san-pham'), 'result', 7200);

// $tagsProduct = $cache->get("select name$lang, slugvi, slugen, id from #_tags where type = ? and find_in_set('noibat',status) and find_in_set('hienthi',status) order by numb,id desc", array('san-pham'), 'result', 7200);

// $tagsNews = $cache->get("select name$lang, slugvi, slugen, id from #_tags where type = ? and find_in_set('noibat',status) and find_in_set('hienthi',status) order by numb,id desc", array('tin-tuc'), 'result', 7200);

$khachhangvuamua = $cache->get("select name$lang as name, slugvi, slugen, id, photo,desc$lang as descs from #_news where type = ? and find_in_set('noibat',status) and find_in_set('hienthi',status) order by numb,id desc", array('khach-vua-mua'), 'result', 7200);

$camket = $cache->get("select name$lang as name, slugvi, slugen, id, photo,desc$lang as descs from #_news where type = ? and find_in_set('noibat',status) and find_in_set('hienthi',status) order by numb,id desc", array('cam-ket'), 'result', 7200);

$policy = $cache->get("select name$lang as name, slugvi, slugen, id, photo from #_news where type = ? and find_in_set('hienthi',status) order by numb,id desc", array('chinh-sach'), 'result', 7200);

$imgFooter = $cache->get("select name$lang, photo, link from #_photo where type = ? and find_in_set('noibat',status) and find_in_set('hienthi',status) order by numb,id desc limit 0,4", array('img-footer'), 'result', 7200);

$partner = $cache->get("select name$lang, link, photo from #_photo where type = ? and find_in_set('hienthi',status) order by numb, id desc", array('doitac'), 'result', 7200);

$catCatalogy = $cache->get("select name$lang as name, slugvi, slugen, id from #_product_cat where type = ?  and find_in_set('hienthi',status) order by numb,id desc", array('san-pham'), 'result', 7200);
/* Get statistic */
$counter = $statistic->getCounter();
$online = $statistic->getOnline();

/* Check Key Load */
if (!empty($_POST['keypost'])) {
    if($_POST['keypost'] != $config['pass']){
        $func->transfer("Xin lỗi key bạn vừa nhập không đúng. Vui lòng thử lại sau.", $configBase, false);
    }else{
        $_SESSION[$config['source']] = $_POST['keypost'];
    }
}

/* Newsletter */
if (!empty($_POST['dataNewsletter'])) {
    $responseCaptcha = $_POST['recaptcha_response_newsletter'];
    $resultCaptcha = $func->checkRecaptcha($responseCaptcha);
    $scoreCaptcha = (!empty($resultCaptcha['score'])) ? $resultCaptcha['score'] : 0;
    $actionCaptcha = (!empty($resultCaptcha['action'])) ? $resultCaptcha['action'] : '';
    $testCaptcha = (!empty($resultCaptcha['test'])) ? $resultCaptcha['test'] : false;
    $dataNewsletter = (!empty($_POST['dataNewsletter'])) ? $_POST['dataNewsletter'] : null;

    /* Valid data */
    if (empty($dataNewsletter['email'])) {
        $flash->set('error', 'Email không được trống');
    }

    if (!empty($dataNewsletter['email']) && !$func->isEmail($dataNewsletter['email'])) {
        $flash->set('error', 'Email không hợp lệ');
    }

    if (empty($dataNewsletter['phone'])) {
        $flash->set('error', 'phone không được trống');
    }
    if (!empty($dataNewsletter['phone']) && $func->isPhone($dataNewsletter['phone'])) {
        $response['messages'][] = 'Số điện thoại không hợp lệ';
    }

    $error = $flash->get('error');

    if (!empty($error)) {
        $func->transfer($error, $configBase, false);
    }

    /* Save data */
    if (($scoreCaptcha >= 0.5 && $actionCaptcha == 'Newsletter') || $testCaptcha == true) {
        $data = array();
        $data['email'] = htmlspecialchars($dataNewsletter['email']);
        $data['phone'] = htmlspecialchars($dataNewsletter['phone']);
        $data['content'] = htmlspecialchars($dataNewsletter['content']);
        $data['notes'] = htmlspecialchars($dataNewsletter['notes']);
        $data['date_created'] = time();
        $data['type'] = 'dangkytuvan';
        if ($d->insert('newsletter', $data)) {
            $func->transfer("Đăng ký nhận tin thành công. Chúng tôi sẽ liên hệ với bạn sớm.", $configBase);
        } else {
            $func->transfer("Đăng ký nhận tin thất bại. Vui lòng thử lại sau.", $configBase, false);
        }
    } else {
        $func->transfer("Đăng ký nhận tin thất bại. Vui lòng thử lại sau.", $configBase, false);
    }
}

/* Newsletter */
if (!empty($_POST['dataNewsletter1'])) {
    $responseCaptcha = $_POST['recaptcha_response_newsletter'];
    $resultCaptcha = $func->checkRecaptcha($responseCaptcha);
    $scoreCaptcha = (!empty($resultCaptcha['score'])) ? $resultCaptcha['score'] : 0;
    $actionCaptcha = (!empty($resultCaptcha['action'])) ? $resultCaptcha['action'] : '';
    $testCaptcha = (!empty($resultCaptcha['test'])) ? $resultCaptcha['test'] : false;
    $dataNewsletter1 = (!empty($_POST['dataNewsletter1'])) ? $_POST['dataNewsletter1'] : null;

    /* Valid data */
    if (empty($dataNewsletter1['email'])) {
        $flash->set('error', 'Email không được trống');
    }

    if (!empty($dataNewsletter1['email']) && !$func->isEmail($dataNewsletter1['email'])) {
        $flash->set('error', 'Email không hợp lệ');
    }

    $error = $flash->get('error');

    if (!empty($error)) {
        $func->transfer($error, $configBase, false);
    }

    /* Save data */
    if (($scoreCaptcha >= 0.5 && $actionCaptcha == 'Newsletter') || $testCaptcha == true) {
        $data = array();
        $data['email'] = htmlspecialchars($dataNewsletter1['email']);
        // $data['phone'] = htmlspecialchars($dataNewsletter['phone']);
        $data['date_created'] = time();
        $data['type'] = 'dangkynhantin';
        if ($d->insert('newsletter', $data)) {
            $func->transfer("Đăng ký tư vấn thành công. Chúng tôi sẽ liên hệ với bạn sớm.", $configBase);
        } else {
            $func->transfer("Đăng ký tư vấn thất bại. Vui lòng thử lại sau.", $configBase, false);
        }
    } else {
        $func->transfer("Đăng ký tư vấn thất bại. Vui lòng thử lại sau.", $configBase, false);
    }
}

