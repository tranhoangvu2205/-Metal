<div class="left-menu-catalogy">
    <div>
        <h2><i class="fa-solid fa-list"></i> Danh mục</h2>
        <ul>
            <?php foreach ($splistmenu as $key => $value) {
                $spcatmenu = $cache->get("select name$lang as name, slugvi, slugen, id,desc$lang as descs from #_product_cat where type = ?  and find_in_set('hienthi',status) and id_list = ".$value['id']."  order by numb,id desc", array('san-pham'), 'result', 7200);
            ?>
                <li class="<?=$idl == $value['id'] ? 'active':''?>"> 
                    <a href="<?=$value[$sluglang]?>" title="<?=$value['name']?>" ><?=$value['name']?></a> 
                    <?php if($catCatalogy){ ?>
                        <ul>
                            <?php foreach ($spcatmenu as $key1 => $value1) {?>
                                <li> <a href="<?=$value1[$sluglang]?>" title="<?=$value1['name']?>" ><?=$value1['name']?></a>  </li>
                            <?php }?>
                        </ul>
                    <?php }?>
                </li>
            <?php } ?>
        </ul>
    </div>
</div>