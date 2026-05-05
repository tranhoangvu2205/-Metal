<div class="menu ">
    <div class="wrap-content">
        <div class="menu_top">
            <div class="icon-menu <?= ($source=='index') ? 'open' : '' ?>">
                <i class="fas fa-bars"></i>
                <span> DANH MỤC SẢN PHẨM</span>
                <i class="fas fa-chevron-down down"></i>
                <?php if ($splistmenu) { ?>
                    <ul>
                        <?php foreach ($splistmenu as $value) { ?>
                            <li>
                                <a href="<?= $value[$sluglang] ?>"><?= $value['name'] ?></a>

                                <?php
                                $catCatalogy = $cache->get("select name$lang as name, slugvi, slugen, id 
                                    from #_product_cat 
                                    where type = ? and find_in_set('hienthi',status) and id_list = ".$value['id']." 
                                    order by numb,id desc",
                                    array('san-pham'), 'result', 7200);
                                ?>

                                <?php if ($catCatalogy) { ?>
                                    <ul>
                                        <?php foreach ($catCatalogy as $value1) { ?>
                                            <li>
                                                <a href="<?= $value1[$sluglang] ?>"><?= $value1['name'] ?></a>

                                                <?php
                                                $itemCatalogy = $cache->get("select name$lang as name, slugvi, slugen, id 
                                                    from #_product_item 
                                                    where type = ? and find_in_set('hienthi',status) and id_cat = ".$value1['id']." 
                                                    order by numb,id desc",
                                                    array('san-pham'), 'result', 7200);
                                                ?>

                                                <?php if ($itemCatalogy) { ?>
                                                    <ul>
                                                        <?php foreach ($itemCatalogy as $value2) { ?>
                                                            <li><a href="<?= $value2[$sluglang] ?>"><?= $value2['name'] ?></a></li>
                                                        <?php } ?>
                                                    </ul>
                                                <?php } ?>

                                            </li>
                                        <?php } ?>
                                    </ul>
                                <?php } ?>

                            </li>
                        <?php } ?>
                    </ul>
                    <?php } ?>
            </div>
            <ul>
                <!-- <li>
                    <a class="transition <?php if ($com == '' || $com == 'index') echo 'active'; ?>" href="" title="Trang chủ"><span> Trang chủ</span></a>
                </li> -->
                <li>
                    <a class="transition <?php if ($com == 'gioi-thieu') echo 'active'; ?>" href="gioi-thieu" title="Giới thiệu"><span> Giới thiệu</span></a>
                </li>
                <li class>
                    <a class="transition <?php if ($com == 'san-pham') echo 'active'; ?>" href="san-pham" title="Sản phẩm"><span> Sản phẩm</span></a>
                </li>
                         <li>
                    <a class="transition <?php if ($com == 'dich-vu') echo 'active'; ?>" href="dich-vu" title="Dịch vụ"><span> Dịch vụ</span></a>
                </li>
                <li>
                    <a class="transition <?php if ($com == 'bang-gia') echo 'active'; ?>" href="bang-gia" title="Bảng giá"><span> Bảng giá</span></a>
                </li>
                 <li>
                    <a class="transition <?php if ($com == 'tin-tuc') echo 'active'; ?>" href="tin-tuc" title="Tin tức"><span class="news-icon-down">Tin bài <i class="down-news fas fa-chevron-down down"></i></span></a>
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
            <div class="col-header">
                <input type="text" id="keyword" placeholder="Nhập từ khóa cần tìm..." onkeypress="doEnter(event,'keyword');" value="" />
                <a onclick="onSearch('keyword');" class="btn-search"><i class="fa-solid fa-magnifying-glass"></i></a>
            </div>
        </div>
    </div>
</div>