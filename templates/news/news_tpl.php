<?php /*<div class="title-main"><span><?= (!empty($titleCate)) ? $titleCate : @$titleMain ?></span></div>*/ ?>
<div class="content-main">
    <div class="css_flex_baiviet">
    <?php if (!empty($news)) { 

        //css_baiviet_ngang: thể hiện 4 bài viết 1 hàng  
        // Đóng dấu:   WATERMARK.'/news/355x266x1/'
        //echo $func->lay_baiviet($news,'news',THUMBS.'/400x300x1/');
        ?>
        <div class="col-12 col-lg-9">
            <div class="post post-index">
                <div class="post-container post-container-vertical" style="--item-post-column:2;--item-post-column-xs:2;--item-post-column-sm:2">
                    <?php foreach ($news as $key => $value) {?>
                        <div class="item vertical">
                            <div class="img" data-aos="fade-right" data-aos-duration="500">
                                <a href="<?=$value[$sluglang]?>" class="effect-hover-zoom">
                                    <img src="<?=THUMBS?>/473x473x1/<?=UPLOAD_NEWS_L.$value['photo']?>" alt="<?=$value['name'.$lang]?>" title="<?=$value['name'.$lang]?>" loading="lazy" style="" />
                                    <div class="date-box" data-aos="fade-right" data-aos-duration="600">
                                        <span><?=date('d',$value['date_created'])?></span>
                                        <br />
                                        Tháng <?=date('m',$value['date_created'])?>
                                    </div>
                                </a>
                            </div>
                            <div class="title" data-aos="fade-up" data-aos-duration="800">
                                <a href="<?=$value[$sluglang]?>">
                                    <h3 class="header"><?=$value['name'.$lang]?></h3>
                                    <div class="post-info"> <?=date('d/m/Y',$value['date_created'])?> | <i class="fal fa-user-edit"></i> Đăng bởi admin</div>
                                    <div class="description"><?=$value['desc'.$lang]?></div>
                                </a>
                            </div>
                        </div>

                    <?php } ?>
                </div>
            </div> 
        </div>
        <div class="col-12 col-lg-3 sidebar">
            <div class="widget widget_box_post_sidebar">
                <div class="sidebar-title">
                    <div class="header-title"><p class="header">Tin tức mới</p></div>
                </div>
                <div class="sidebar-content">
                    <?php foreach ($news as $key => $value) {?>
                        <div class="item">
                            <div class="item_content">
                                <div class="img">
                                    <a href="<?=$value[$sluglang]?>" title="<?=$value['name'.$lang]?>">
                                        <img src="<?=THUMBS?>/80x80x1/<?=UPLOAD_NEWS_L.$value['photo']?>" alt="<?=$value['name'.$lang]?>" title="<?=$value['name'.$lang]?>" loading="lazy" style="" />
                                    </a>
                                </div>
                                <div class="title">
                                    <h3>
                                        <a href="<?=$value[$sluglang]?>" title="<?=$value['name'.$lang]?>"> <?=$value['name'.$lang]?> </a>
                                    </h3>
                                    <div class="time"><?=date('D m, Y',$value['date_created'])?></div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    <?php } else { ?>
        <div class="col-12 col-lg-9">
            <div class="alert alert-warning w-100" role="alert">
                <strong><?= khongtimthayketqua ?></strong>
            </div>
        </div>
    <?php } ?>
    </div>
    <div class="clear"></div>
    <div class="col-12">
        <div class="pagination-home w-100"><?= (!empty($paging)) ? $paging : '' ?></div>
    </div>
</div>
<?php /*if($com=='the-bao-hanh'){ 
    $about = $d->rawQueryOne("select noidung$lang from #_static where type = ? limit 0,1",array('nd-'.$type));
    ?>   
    <div class="thebaohanh">
        <div class="gioithieu-l">  
            <div class="flex-ht">
                <div class="input-ht">
                    <input type="text" name="idthe" id="idthe" placeholder="ID - Mã Số Thẻ">
                </div>
                <div class="input-ht">
                    <input type="text" name="tenkh" id="tenkh" placeholder="Tên Khách Hàng">
                </div>
                <div class="button-ht"><a class="submit-timhethong">TRUY XUẤT</a></div>
            </div>
        </div>
    </div>
    <div class="content-main w-clear" id="toc-content"><?=htmlspecialchars_decode($about['noidung'.$lang])?></div>
    <?php if($_GET['idthe']!=''||$_GET['ten']!=''){
        $opt = (isset($thebaohanh[0]['options2']) && $thebaohanh[0]['options2'] != '') ? json_decode($thebaohanh[0]['options2'],true) : null;
        ?>
        <h3 class="title-news">Thông tin thẻ: <?=$thebaohanh[0]['ten'.$lang]?></h3>
        <table style="width:100%" class="table_the">
              <tbody><tr>
                <th>Tên khách hàng</th>
                <th><?=$thebaohanh[0]['ten'.$lang]?></th>
            </tr>
            <tr>
                <td>Mã thẻ</td>
                <td><?=$thebaohanh[0]['mathe']?></td>
            </tr>
            <tr>
                <td>Loại thẻ</td>
                <td><?=$opt['loaithe']?></td>
            </tr>
            <tr>
                <td>Ngày kích hoạt</td>
                <td><?=$opt['ngaykichhoat']?></td>
            </tr>
            <tr>
                <td>Hạn bảo hành</td>
                <td><?=$opt['hanbaohanh']?></td>
            </tr>
            <tr>
                <td>Điện thoại</td>
                <td><?=$opt['dienthoai']?></td>
            </tr>
            <tr>
                <td>Bác sĩ </td>
                <td><?=$opt['bacsi']?></td>
            </tr>
            <tr>
                <td>Nha khoa </td>
                <td><?=$opt['nhakhoa']?></td>
            </tr>
            <tr>
                <td>Labo </td>
                <td><?=$opt['labo']?></td>
            </tr>
            <tr>
                <td>Số lượng răng </td>
                <td><?=$opt['soluong']?></td>
            </tr>
        </tbody></table>
    <?php } ?>
<?php }*/ ?>
<?php /*  css thebaohanh?>
.flex-ht{margin-top: 20px;}
.flex-ht .input-ht{margin-bottom: 20px;width: 100%;}
.flex-ht .input-ht input{width:100%;border: 1px solid #c8dcee;background: #ebf2f8;height: 50px;padding: 0 10px;}
.flex-ht .button-ht a{border: none;width: 140px;background: #0c4ca3;color: #ffffff;opacity: 1;display: block;text-align: center;line-height: 50px;cursor: pointer;}
.flex-ht .button-ht a:hover{color: #ffc000;}
.thebaohanh{max-width: 800px;margin:auto;}
.thebaohanh .gioithieu-l{width: 100%;float: none;}
.thebaohanh .flex-ht{
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
}
.thebaohanh .flex-ht .button-ht{
    width: 20%;
}
.thebaohanh .flex-ht .input-ht{
    width: 39%;
}
.title-news{text-align: center;font-family: 'svn-ps';}
.table_the{width:100%;border-collapse:collapse;max-width:600px;margin:auto;}
.table_the tr:nth-child(2n){background:#f1f1f1;}
.table_the th,.table_the td{border:1px solid #d2d2d2;padding:10px 2%;width:50%;}
<?php */ ?>