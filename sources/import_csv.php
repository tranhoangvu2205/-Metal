<?php
define('LIBRARIES', __DIR__ . '/../libraries/');
require_once LIBRARIES . 'config.php';
require_once LIBRARIES . 'autoload.php';
new AutoLoad();
$d = new PDODb($config['database']);

$filePath = __DIR__ . '/excel_insert_data1.csv';

function slugify($str)
{
    $str = mb_strtolower($str, 'UTF-8');
    $map = [
        'á|à|ạ|ả|ã|â|ấ|ầ|ậ|ẩ|ẫ|ă|ắ|ằ|ặ|ẳ|ẵ' => 'a',
        'é|è|ẹ|ẻ|ẽ|ê|ế|ề|ệ|ể|ễ' => 'e',
        'í|ì|ị|ỉ|ĩ' => 'i',
        'ó|ò|ọ|ỏ|õ|ô|ố|ồ|ộ|ổ|ỗ|ơ|ớ|ờ|ợ|ở|ỡ' => 'o',
        'ú|ù|ụ|ủ|ũ|ư|ứ|ừ|ự|ử|ữ' => 'u',
        'ý|ỳ|ỵ|ỷ|ỹ' => 'y',
        'đ' => 'd'
    ];
    foreach ($map as $k => $v) {
        $str = preg_replace("/($k)/u", $v, $str);
    }
    $str = preg_replace('/[^a-z0-9]+/', '-', $str);
    return trim($str, '-');
}
function saveImage($src)
{
    if (!$src) return '';

    $destProduct = rtrim(ROOT, '/') . '/' . UPLOAD_PRODUCT_L;

    if (!is_dir($destProduct)) mkdir($destProduct, 0755, true);

    // tải từ URL
    if (filter_var($src, FILTER_VALIDATE_URL)) {
        $data = @file_get_contents($src);
        if (!$data) return '';
        $ext = pathinfo(parse_url($src, PHP_URL_PATH), PATHINFO_EXTENSION) ?: 'jpg';
        $name = time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        file_put_contents($destProduct . $name, $data);
        return $name;
    }

    // file local
    if (file_exists($src)) {
        $name = basename($src);
        copy($src, $destProduct . $name);
        return $name;
    }

    // đã tồn tại
    if (file_exists($destProduct . $src)) return $src;

    return '';
}


function getCategoryId($d, $name, $type)
{
    $row = $d->rawQueryOne(
        "select id from #_product_list WHERE namevi=? and type=? limit 1",
        [$name, $type]
    );

    if (!empty($row['id'])) return $row['id'];

    return $d->insert('product_list', [
        'namevi' => $name,
        'slugvi' => slugify($name),
        'type' => $type,
        'status' => 'hienthi',
        'numb' => 0,
        'date_created' => time()
    ]);
}

$type = 'san-pham';
$inserted = 0;
$skipped = 0;

$handle = fopen($filePath, 'r');
$headers = array_map('trim', fgetcsv($handle));
$map = array_flip($headers);


while (($row = fgetcsv($handle, 3000, ",")) !== false) {
    $category    = trim($row[$map['Tên danh mục']] ?? '');
    $name        = trim($row[$map['Tên sản phẩm']] ?? '');
    $price       = (int)($row[$map['Giá']] ?? 0);
    $price_sale  = (int)($row[$map['Giá khuyến mãi']] ?? 0);
    $description = trim($row[$map['Miểu tả ngắn']] ?? '');
    $content     = trim($row[$map['Nội dung']] ?? '');
    $images      = trim($row[$map['Ảnh']] ?? '');


    if ($category === '' || $name === '') {
        $skipped++;
        continue;
    }

    $id_list = getCategoryId($d, $category, $type);
    if (!$id_list) {
        $skipped++;
        continue;
    }

    $exists = $d->rawQueryOne(
        "select id from #_product where namevi=? and id_list=? limit 1",
        [$name, $id_list]
    );
    if ($exists) {
        $skipped++;
        continue;
    }

    $image = '';
    if ($images !== '') {
        $parts = array_map('trim', explode(',', $images));
        $image = saveImage($parts[0]);
    }
    $data = [
        'namevi'         => $name,
        'slugvi'         => slugify($name),
        'descvi'         => $description,
        'contentvi'      => $content,
        'id_list'        => $id_list,
        'photo'          => $image,
        'regular_price'  => $price,
        'type'           => $type,
        'status'         => 'hienthi',
        'sale_price' => $price_sale,
        'date_created'   => time()
    ];

    if ($d->insert('product', $data)) {
        $inserted++;
    }
}

fclose($handle);

echo "IMPORT XONG → Thêm: $inserted ";
