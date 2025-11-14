<link rel="stylesheet" href="css/turnkey.css">
<section class="turnkey">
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
                    "1 (4)",
                    "1 (3)",
                    "1 (1)",
                    "1 (2)",
                    "1 (5)",
                ]
                    ?>
                <div class="turnkey_SItem_glav">
                    <?php foreach ($arrImg as $key => $v): ?>
                    <div class="item <?= $v == $arrImg[0] ? "active" : "" ?>">
                        <img data-popupimg='1' src="/img/turnkey/<?= $v ?>.webp" alt="">
                    </div>

                    <?php endforeach ?>

                </div>
                <div class="turnkey_SItem_list">

                    <div class="turnkey_SItem_list_text">
                        <p class="t20">
                            Вариант 1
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
                    "2 (3)",
                    "2 (5)",
                    "2 (1)",
                    "2 (2)",
                    "2 (4)",
                ]
                    ?>
                <div class="turnkey_SItem_glav">
                    <?php foreach ($arrImg as $key => $v): ?>
                    <div onclick="Imsstur({img:'/img/turnkey/<?= $v ?>.webp', count:<?= $key ?>})"
                        class="item <?= $v == $arrImg[0] ? "active" : "" ?>">
                        <img data-popupimg='2' src="/img/turnkey/<?= $v ?>.webp" alt="">
                    </div>

                    <?php endforeach ?>

                </div>
                <div class="turnkey_SItem_list">

                    <div class="turnkey_SItem_list_text">
                        <p class="t20">
                            Вариант 2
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
            <!-- <div data-option="3" class="turnkey_SItem">
                <?php
                $arrImg = [
                    "3 (1)",
                    "3 (2)",
                    "3 (3)",
                    "3 (4)",
                    "3 (5)",
                ]
                    ?>
                <div class="turnkey_SItem_glav">
                    <?php foreach ($arrImg as $key => $v): ?>
                    <div onclick="Imsstur({img:'/img/turnkey/<?= $v ?>.webp', count:<?= $key ?>})"
                        class="item <?= $v == $arrImg[0] ? "active" : "" ?>">
                        <img data-popupimg='3' src="/img/turnkey/<?= $v ?>.webp" alt="">
                    </div>

                    <?php endforeach ?>

                </div>
                <div class="turnkey_SItem_list">

                    <div class="turnkey_SItem_list_text">
                        <p class="t20">
                            Вариант 3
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
            </div> -->

            <div data-option="3" class="turnkey_SItem">
                <?php
                $arrImg = [
                    "4 (2)",
                    "4 (1)",
                    "4 (3)",
                    "4 (4)",
                    "4 (5)",
                ]
                    ?>
                <div class="turnkey_SItem_glav">
                    <?php foreach ($arrImg as $key => $v): ?>
                    <div onclick="Imsstur({img:'/img/turnkey/<?= $v ?>.webp', count:<?= $key ?>})"
                        class="item <?= $v == $arrImg[0] ? "active" : "" ?>">
                        <img data-popupimg='3' src="/img/turnkey/<?= $v ?>.webp" alt="">
                    </div>

                    <?php endforeach ?>

                </div>
                <div class="turnkey_SItem_list">

                    <div class="turnkey_SItem_list_text">
                        <p class="t20">
                            Вариант 3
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
            <!-- <div data-option="5" class="turnkey_SItem">
                <?php
                $arrImg = [
                    "5 (3)",
                    "5 (1)",
                    "5 (2)",
                    "5 (4)",
                    "5 (5)",
                ]
                    ?>
                <div class="turnkey_SItem_glav">
                    <?php foreach ($arrImg as $key => $v): ?>
                        <div onclick="Imsstur({img:'/img/turnkey/<?= $v ?>.webp', count:<?= $key ?>})"
                            class="item <?= $v == $arrImg[0] ? "active" : "" ?>">
                            <img data-popupimg = '5' src="/img/turnkey/<?= $v ?>.webp" alt="">
                        </div>

                    <?php endforeach ?>

                </div>
                <div class="turnkey_SItem_list">

                    <div class="turnkey_SItem_list_text">
                        <p class="t20">
                            Вариант 5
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
                    "6 (1)",
                    "6 (2)",
                    "6 (3)",
                    "6 (4)",
                    "6 (5)",
                ]
                    ?>
                <div class="turnkey_SItem_glav">
                    <?php foreach ($arrImg as $key => $v): ?>
                        <div onclick="Imsstur({img:'/img/turnkey/<?= $v ?>.webp', count:<?= $key ?>})"
                            class="item <?= $v == $arrImg[0] ? "active" : "" ?>">
                            <img data-popupimg = '6' src="/img/turnkey/<?= $v ?>.webp" alt="">
                        </div>

                    <?php endforeach ?>

                </div>
                <div class="turnkey_SItem_list">

                    <div class="turnkey_SItem_list_text">
                        <p class="t20">
                            Вариант 6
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
            </div> -->
            <div data-option="4" class="turnkey_SItem">
                <?php
                $arrImg = [
                    "7 (5)",
                    "7 (1)",
                    "7 (2)",
                    "7 (3)",
                    "7 (4)",
                ]
                    ?>
                <div class="turnkey_SItem_glav">
                    <?php foreach ($arrImg as $key => $v): ?>
                    <div onclick="Imsstur({img:'/img/turnkey/<?= $v ?>.webp', count:<?= $key ?>})"
                        class="item <?= $v == $arrImg[0] ? "active" : "" ?>">
                        <img data-popupimg='4' src="/img/turnkey/<?= $v ?>.webp" alt="">
                    </div>

                    <?php endforeach ?>

                </div>
                <div class="turnkey_SItem_list">

                    <div class="turnkey_SItem_list_text">
                        <p class="t20">
                            Вариант 4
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
<?php require_once BLOC."popImg.php"; ?>
<!-- Слайдер для ремонта -->

<script src="js/turnkey.js"></script>