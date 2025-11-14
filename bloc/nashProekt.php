<?php

require_once CLASSES . "Info.php";

$INF = new Info($DB);
$district = $INF->listDistrict();
// $ALL_LIST = $INF->allGlobList();
?>

<section class="nashProekt">
    <?php if (isset($pagesNavigation)): ?>
        <div class="container breadcrumb flex">
            <a href="/" class="breadcrumb-item t16">
                Главная
            </a>
            <a href="" class="breadcrumb-item active t16">
                Наши объекты
            </a>
        </div>
    <?php endif ?>

    <div class="container">
        <h2 class="" fetchpriority="high">
            Наши <b class="redColor">объекты</b>
        </h2>
        <div class="nashProekt_content">

            <?php foreach ($district as $key): ?>
                <a <?= !empty($key['jk']) ? 'href="/objekts/' . $key["translit"] . '/"' : '' ?> class="nashProekt_item ">
                    <div class="nashProekt_item_text">
                        <h3 class="nashProekt_item_name"><?= $key['name'] ?></h3>
                    </div>
                    <?php if (!empty($key['jk'])): ?>
                        <button class="button nashProekt_item_but">
                            подобрать
                        </button>
                    <?php endif ?>
                    <picture>
                        <!-- WebP изображение -->
                        <source srcset="./img/nashProekt/district/<?= $key['translit'] ?>.webp" type="image/webp"
                            alt="<?= $key['name'] ?>" loading="lazy">
                        <!-- Поддержка для браузеров, которые не поддерживают WebP -->
                        <img src="./img/nashProekt/district/<?= $key['translit'] ?>.jpg" alt="<?= $key['name'] ?>"
                            class="nashProekt_item_img" loading="lazy">
                    </picture>
                    <?php if (empty($key['jk']) or $key['status'] == 0): ?>
                        <div class="nashProekt_item_list">
                            <div class="nashProekt_item_list-i">
                                <p><b>В разработке</b></p>
                            </div>
                        </div>
                    <?php endif ?>
                </a>
            <?php endforeach ?>
        </div>
    </div>
</section>


