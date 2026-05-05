<div class="menu-res">
    <div class="menu-bar-res">
        <a id="hamburger" href="#menu" title="Menu"><span></span></a>
        <a class="logo-header" href="">
            <img class="lazy loaded" onerror="this.src='thumbs/200x60x3/assets/images/noimage.png';" data-src="<?=THUMBS?>/200x60x3/<?=UPLOAD_PHOTO_L.$logo['photo']?>" alt="<?=$setting['name'.$lang]?>" src="<?=THUMBS?>/200x60x3/<?=UPLOAD_PHOTO_L.$logo['photo']?>" data-was-processed="true">           
        </a>
        <div class="search-res">
            <p class="icon-search transition"><i class="fa fa-search"></i></p>
            <div class="search-grid w-clear">
                <input type="text" name="keyword-res" id="keyword-res" placeholder="Nhập từ khóa cần tìm..." onkeypress="doEnter(event,'keyword-res');">
                <p onclick="onSearch('keyword-res');"><i class="fa fa-search"></i></p>
            </div>
        </div>
    </div>
    <nav id="menu">
        <ul>
            <li><a class="transition <?php if($com == '' || $com == 'index' ) echo 'active';?>" href="" title="Trang chủ"><span>Trang chủ</span></a></li>
            <li><a class="transition <?php if($com == 'gioi-thieu') echo 'active';?>" href="gioi-thieu" title="Giới thiệu"><span>Giới thiệu</span></a></li>
            <li>
                <a class="transition <?php if($com == 'san-pham') echo 'active';?>" href="san-pham" title="Sản phẩm"><span>Sản phẩm</span></a>
                <?php if($splistmenu){ ?>
                    <ul>
                        <?php foreach ($splistmenu as $key => $value) {
                            $catCatalogy = $cache->get("select name$lang as name, slugvi, slugen, id from #_product_cat where type = ?  and find_in_set('hienthi',status) and id_list = ".$value['id']." order by numb,id desc", array('san-pham'), 'result', 7200);

                        ?>    
                            <li>
                                <a class="<?=($idl==$value['id']) ? 'active':''?>" href="<?=$value[$sluglang]?>" title="<?=$value['name']?>"><?=$value['name']?></a>
                                <?php if($catCatalogy){ ?>
                                    <ul>
                                       <?php foreach ($catCatalogy as $key1 => $value1) {?>
                                           <li> <a href="<?=$value1[$sluglang]?>" title="<?=$value1['name']?>" ><?=$value1['name']?></a> </li>
                                       <?php } ?> 
                                    </ul>
                                <?php }?>
                            </li>
                        <?php } ?>  
                    </ul>
                <?php }?>
            </li>

            <li>
                    <a class="transition <?php if ($com == 'dich-vu') echo 'active'; ?>" href="dich-vu" title="Dịch vụ"><span> Dịch vụ</span></a>
                </li>
                <li>
                    <a class="transition <?php if ($com == 'bang-gia') echo 'active'; ?>" href="bang-gia" title="Bảng giá"><span> Bảng giá</span></a>
                </li>
                 <li>
                    <a class="transition <?php if ($com == 'tin-tuc') echo 'active'; ?>" href="tin-tuc" title="Tin tức"><span>Tin bài</span></a>
                    <?php if ($splistnews) { ?>
                    <ul>
                        <?php foreach ($splistnews as $value) { ?>
                            <li>
                                <a href="<?= $value[$sluglang] ?>"><?= $value['name'] ?></a>
                            </li>
                        <?php } ?>
                    </ul>
                    <?php } ?>
                </li>
                 <li>
                    <a class="transition <?php if ($com == 'lien-he') echo 'active'; ?>" href="lien-he" title="Liên hệ"><span> Liên hệ</span></a>
                </li>
        </ul>
    </nav>
</div>