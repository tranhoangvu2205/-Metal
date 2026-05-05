<div class="wrap-detail-course d-flex justify-content-between">
	<div class="menu-course">
		<div class="progress-info">
			<h3> <?=$productList['name'.$lang]?> </h3>
			<div class="status-progress"></div>
		</div>
		<div class="list-course-study">
			<?php foreach ($productCat as $key => $value) {
				$productVideo = $d->rawQuery("select id, name$lang as name, slugvi, slugen, type, photo,status from #_product where id_cat = ? and type = ? ", array($value['id'], $type));
			?>
				<div class="box-course-study <?=$key == 0 ? 'active':''?>">
					<div class="title-study-course">
						<h4> <?=$value['name']?>  <span class=""> <b class="count-study" >0</b> / <b><?=count($productVideo)?></b></span>  </h4>
					</div>
					<div class="list-study-course-video">
						<?php foreach ($productVideo as $key1 => $value1) {
							$exStatus = explode(',', $value1['status']);
						?>						
							<div class="item-video-study">
								<h5> <?=$value1['name']?> </h5>
								<p> <i class="fa-solid fa-video"></i> Thời lượng :  - <span><?=count($exStatus) > 1 ? 'Miễn phí':'' ?></span> </p>
							</div>
						<?php } ?>
					</div>
				</div>
			<?php } ?>
		</div>
	</div>
	<div class="detail-course-video">
		<video controls autoplay >
			<source src="<?=UPLOAD_FILE_L.$productVideoLink['file_attach'] ?>" type="video/mp4">
		</video>
	</div>
</div>