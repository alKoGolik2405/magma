<link rel="stylesheet" href="css/turnkey.css">
<section class="turnkey turnkey_orenburg">
    <div class="container">
        <h2 class="h2">
            Примеры ремонта квартир "под ключ"
        </h2>
        <div class="turnkey_slider_arrow">
            <button class="turnkey_arrow arrow-left"> &lt; </button>
            <button class="turnkey_arrow arrow-right"> &gt; </button>
        </div>
        <div class="turnkey_content">

            <div data-option="1" class="turnkey_SItem">
                <?php
                $arrImg = [
                    "1",
                    "3",
                    "4",
                    "5",
                    "6",
                    "8",
                    "9",
                    "10",
                ]
                    ?>
                <div class="turnkey_SItem_glav">
                    <?php foreach ($arrImg as $key => $v): ?>
                        <div class="item <?= $v == $arrImg[0] ? "active" : "" ?>">
                            <img data-popupimg='1' src="/img/turnkey/orenburg/bej/<?= $v ?>.webp" alt="">
                        </div>

                    <?php endforeach ?>

                </div>
                <div class="turnkey_SItem_list">

                    <div class="turnkey_SItem_list_text">
                        <p class="t20">
                            1-комн. кв. (бежевый)
                        </p>
                        <div class="turnkey_SItem_list_text_count t20">
                            <span class="-current">

                            </span>
                            /
                            <span class="-all">

                            </span>
                        </div>
                    </div>
                    <div class="turnkey_SItem_list_cheked">
                        <?php foreach ($arrImg as $key): ?>
                            <span class="-item <?= $key == $arrImg[0] ? "active" : "" ?>">

                            </span>
                        <?php endforeach ?>
                    </div>

                </div>
            </div>
            <div data-option="2" class="turnkey_SItem">
                <?php
                $arrImg = [
                    "1",
                    "3",
                    "4",
                    "5",
                    "6",
                    "8",
                    "9",
                    "10",
                ]
                    ?>
                <div class="turnkey_SItem_glav">
                    <?php foreach ($arrImg as $key => $v): ?>
                        <div onclick="Imsstur({img:'/img/turnkey/<?= $v ?>.webp', count:<?= $key ?>})"
                            class="item <?= $v == $arrImg[0] ? "active" : "" ?>">
                            <img data-popupimg='2' src="/img/turnkey/orenburg/ser/<?= $v ?>.webp" alt="">
                        </div>

                    <?php endforeach ?>

                </div>
                <div class="turnkey_SItem_list">

                    <div class="turnkey_SItem_list_text">
                        <p class="t20">
                            1-комн. кв. (серый)
                        </p>
                        <div class="turnkey_SItem_list_text_count t20">
                            <span class="-current">

                            </span>
                            /
                            <span class="-all">

                            </span>
                        </div>
                    </div>
                    <div class="turnkey_SItem_list_cheked">
                        <?php foreach ($arrImg as $key): ?>
                            <span class="-item <?= $key == $arrImg[0] ? "active" : "" ?>">

                            </span>
                        <?php endforeach ?>
                    </div>

                </div>
            </div>
            <div data-option="3" class="turnkey_SItem">
                <?php
                $arrImg = [
                    "2",
                    "1",
                    "3",
                    "4",
                    "5",
                    "6",
                    "7",
                    "8",
                ]
                    ?>
                <div class="turnkey_SItem_glav">
                    <?php foreach ($arrImg as $key => $v): ?>
                        <div class="item <?= $v == $arrImg[0] ? "active" : "" ?>">
                            <img data-popupimg='3' src="/img/turnkey/orenburg/bej2/<?= $v ?>.webp" alt="">
                        </div>

                    <?php endforeach ?>

                </div>
                <div class="turnkey_SItem_list">

                    <div class="turnkey_SItem_list_text">
                        <p class="t20">
                            2-комн. кв. (бежевый)
                        </p>
                        <div class="turnkey_SItem_list_text_count t20">
                            <span class="-current">

                            </span>
                            /
                            <span class="-all">

                            </span>
                        </div>
                    </div>
                    <div class="turnkey_SItem_list_cheked">
                        <?php foreach ($arrImg as $key): ?>
                            <span class="-item <?= $key == $arrImg[0] ? "active" : "" ?>">

                            </span>
                        <?php endforeach ?>
                    </div>

                </div>
            </div>
            <div data-option="4" class="turnkey_SItem">
                <?php
                $arrImg = [
                    "4",
                    "2",
                    "3",
                    "1",
                    "5",
                    "6",
                    "7",
                    "8",
                ]
                    ?>
                <div class="turnkey_SItem_glav">
                    <?php foreach ($arrImg as $key => $v): ?>
                        <div onclick="Imsstur({img:'/img/turnkey/<?= $v ?>.webp', count:<?= $key ?>})"
                            class="item <?= $v == $arrImg[0] ? "active" : "" ?>">
                            <img data-popupimg='4' src="/img/turnkey/orenburg/ser2/<?= $v ?>.webp" alt="">
                        </div>

                    <?php endforeach ?>

                </div>
                <div class="turnkey_SItem_list">

                    <div class="turnkey_SItem_list_text">
                        <p class="t20">
                            2-комн. кв. (серый)
                        </p>
                        <div class="turnkey_SItem_list_text_count t20">
                            <span class="-current">

                            </span>
                            /
                            <span class="-all">

                            </span>
                        </div>
                    </div>
                    <div class="turnkey_SItem_list_cheked">
                        <?php foreach ($arrImg as $key): ?>
                            <span class="-item <?= $key == $arrImg[0] ? "active" : "" ?>">

                            </span>
                        <?php endforeach ?>
                    </div>

                </div>
            </div>
            <div data-option="5" class="turnkey_SItem">
                <?php
                $arrImg = [
                    "1",
                    "2",
                    "3",
                    "4",
                    "5",
                    "6",
                    "7",
                    "8",
                ]
                    ?>
                <div class="turnkey_SItem_glav">
                    <?php foreach ($arrImg as $key => $v): ?>
                        <div class="item <?= $v == $arrImg[0] ? "active" : "" ?>">
                            <img data-popupimg='5' src="/img/turnkey/orenburg/bej3/<?= $v ?>.webp" alt="">
                        </div>

                    <?php endforeach ?>

                </div>
                <div class="turnkey_SItem_list">

                    <div class="turnkey_SItem_list_text">
                        <p class="t20">
                            3-комн. кв. (бежевый)
                        </p>
                        <div class="turnkey_SItem_list_text_count t20">
                            <span class="-current">

                            </span>
                            /
                            <span class="-all">

                            </span>
                        </div>
                    </div>
                    <div class="turnkey_SItem_list_cheked">
                        <?php foreach ($arrImg as $key): ?>
                            <span class="-item <?= $key == $arrImg[0] ? "active" : "" ?>">

                            </span>
                        <?php endforeach ?>
                    </div>

                </div>
            </div>
            <div data-option="6" class="turnkey_SItem">
                <?php
                $arrImg = [
                    "1",
                    "2",
                    "3",
                    "4",
                    "5",
                    "6",
                    "7",
                    "8",
                ]
                    ?>
                <div class="turnkey_SItem_glav">
                    <?php foreach ($arrImg as $key => $v): ?>
                        <div onclick="Imsstur({img:'/img/turnkey/<?= $v ?>.webp', count:<?= $key ?>})"
                            class="item <?= $v == $arrImg[0] ? "active" : "" ?>">
                            <img data-popupimg='6' src="/img/turnkey/orenburg/ser3/<?= $v ?>.webp" alt="">
                        </div>

                    <?php endforeach ?>

                </div>
                <div class="turnkey_SItem_list">

                    <div class="turnkey_SItem_list_text">
                        <p class="t20">
                            3-комн. кв. (серый)
                        </p>
                        <div class="turnkey_SItem_list_text_count t20">
                            <span class="-current">

                            </span>
                            /
                            <span class="-all">

                            </span>
                        </div>
                    </div>
                    <div class="turnkey_SItem_list_cheked">
                        <?php foreach ($arrImg as $key): ?>
                            <span class="-item <?= $key == $arrImg[0] ? "active" : "" ?>">

                            </span>
                        <?php endforeach ?>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>
<?php require_once BLOC . "popImg.php"; ?>
<?php require_once BLOC . "fos_orenburg.php"; ?>
<!-- Слайдер для ремонта -->

<script src="js/turnkey.js"></script>