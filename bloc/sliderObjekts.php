<?php
// debug($house_views);
?>

<div data-slider="<?= $house_viewsId ?>" class="objekts-chess_content_imgHome">
    <div class="objekts_sHV_arrow_box">
        <div class="objekts_sHV_arrow_item left"></div>
        <div class="objekts_sHV_arrow_item right"></div>
    </div>
    <?php foreach ($house_views as $key => $value): ?>
        <img class="objekts_sHV <?= $key == 0 ? 'active' : '' ?>" loading="lazy" src="<?= $value ?>" alt="">
    <?php endforeach ?>
</div>