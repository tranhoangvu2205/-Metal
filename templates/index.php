<!DOCTYPE html>
<html lang="<?= $config['website']['lang-doc'] ?>">

<head>
    <?php include TEMPLATE . LAYOUT . "head.php"; ?>
    <?php include TEMPLATE . LAYOUT . "css.php"; ?>
</head>

<body class="<?= ($source != 'index') ? 'wrap-pagein' : '' ?>">

        <?php
        include TEMPLATE . LAYOUT . "seo.php";
        ?>
        <?php
        include TEMPLATE . LAYOUT . "header.php";
        include TEMPLATE . LAYOUT . "mmenu.php";
        if ($source == 'index') include TEMPLATE . LAYOUT . "slide.php";
        else include TEMPLATE . LAYOUT . "breadcrumb.php";
        ?>
        <div class="<?= ($source == 'index') ? 'wrap-home' : 'page_trong' ?>">
            <?php if ($template == 'product/product') { ?>
                <div class="page-product">
                    <div>
                        <div id="info">
                            <?php include TEMPLATE . $template . "_tpl.php"; ?>
                        </div>
                    </div>
                    <?php //include TEMPLATE .LAYOUT . "menu_catalogy.php"; 
                    ?>
                </div>
            <?php } else { ?>
                <div id="info">
                    <?php include TEMPLATE . $template . "_tpl.php"; ?>
                </div>
            <?php } ?>
        </div>
        <?php include TEMPLATE . LAYOUT . "footer.php"; ?>

        <?php
        include TEMPLATE . LAYOUT . "modal.php";
        include TEMPLATE . LAYOUT . "js.php";
        if ($deviceType == 'mobile') include TEMPLATE . LAYOUT . "phone.php";
        ?>
 
</body>

</html>