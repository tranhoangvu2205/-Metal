<div class="wrap-content object-detail">
    <div class="row">
        <div class="col-12 col-lg-9">
            <div class="title-main header"><?= $rowDetail['name' . $lang] ?></div>
            <div class="pull-left d-flex">
                <div class="block"> <span class="post-time"> <i class="far fa-calendar"></i> <?=date('d/m/Y',$rowDetail['date_created'])?> </span> </div>
                <div class="block"> <span class="post-time"> <i class="fas fa-file-alt"></i> <?=$titleMain?> </span> </div>
            </div>

            <?php if (!empty($rowDetail['content' . $lang])) { ?>
                <div class="content-main autoHeight w-clear"><?= $func->decodeHtmlChars($rowDetail['content' . $lang]) ?></div>
            <?php } else { ?>
                <div class="alert alert-warning w-100" role="alert">
                    <strong><?= noidungdangcapnhat ?></strong>
                </div>
            <?php } ?>
        </div>

        <div class="col-12 col-lg-3 sidebar">
            <div class="widget widget_box_post_sidebar">
                <div class="sidebar-title">
                    <div class="header-title"><p class="header">Tin tức liên quan</p></div>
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
    </div>
</div>