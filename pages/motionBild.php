<?php
$pagesNavigation = explode("/", $_SERVER['REQUEST_URI']);
// debug($pagesNavigation);
?>

<section class="motionBild">
    <div class="container breadcrumb flex">
        <a href="/" class="breadcrumb-item t16">
            Главная
        </a>
        <a href="/objekts/" class="breadcrumb-item active t16">
            Ход строительства
        </a>

    </div>
    <div class="container">
        <h1>Ход строительства</h1>
        <div class="motionBild_menu">

            <a href="/motionBild/JKsovremen"
                class="objekts_content-list_item tab_jk <?= $pagesNavigation[2] == "JKsovremen" ? 'active' : '' ?>">
                <div class="tab_jk_local-boxI">
                    <img class="tab_jk_local-boxI_feise"
                        src="img/objects/<?= "JKsovremen" == $pagesNavigation[2] ? "zhk_sovremennik" : "zhk_sovremennik" . '-bw' ?>.png"
                        alt="">
                    <img class="tab_jk_local-boxI_bw"
                        src="img/objects/<?= "JKsovremen" != $pagesNavigation[2] ? "zhk_sovremennik" : "zhk_sovremennik" . '-bw' ?>.png"
                        alt="">
                </div>
                <div class="tab_jk_content">
                    <b class="tab_jk_name">ЖК Современник</b>
                    <p class="tab_jk_local">
                        <img class="tab_jk_local-img" src="img/nashProekt/local.png" alt="">
                        пр-т. Гая 33, 35, 35 Б
                    </p>
                </div>

            </a>
            <a href="/motionBild/JKpolbina"
                class="objekts_content-list_item tab_jk <?= $pagesNavigation[2] == "JKpolbina" ? 'active' : '' ?>">
                <div class="tab_jk_local-boxI">
                    <img class="tab_jk_local-boxI_feise"
                        src="img/objects/<?= "JKpolbina" == $pagesNavigation[2] ? "zhk_na_polbina" : "zhk_na_polbina" . '-bw' ?>.png"
                        alt="">
                    <img class="tab_jk_local-boxI_bw"
                        src="img/objects/<?= "JKpolbina" != $pagesNavigation[2] ? "zhk_na_polbina" : "zhk_na_polbina" . '-bw' ?>.png"
                        alt="">
                </div>
                <div class="tab_jk_content">
                    <b class="tab_jk_name">ЖК На Полбина</b>
                    <p class="tab_jk_local">
                        <img class="tab_jk_local-img" src="img/nashProekt/local.png" alt="">
                        ул. Полбина, 21 А
                    </p>
                </div>

            </a>

            <a href="/motionBild/JKgorkogo"
                class="objekts_content-list_item tab_jk <?= $pagesNavigation[2] == "JKgorkogo" ? 'active' : '' ?>">
                <div class="tab_jk_local-boxI">
                    <img class="tab_jk_local-boxI_feise"
                        src="img/objects/<?= "JKgorkogo" == $pagesNavigation[2] ? "zhk_na_gorkogo" : "zhk_na_gorkogo" . '-bw' ?>.png"
                        alt="">
                    <img class="tab_jk_local-boxI_bw"
                        src="img/objects/<?= "JKgorkogo" != $pagesNavigation[2] ? "zhk_na_gorkogo" : "zhk_na_gorkogo" . '-bw' ?>.png"
                        alt="">
                </div>
                <div class="tab_jk_content">
                    <b class="tab_jk_name">ЖК На Горького</b>
                    <p class="tab_jk_local">
                        <img class="tab_jk_local-img" src="img/nashProekt/local.png" alt="">
                        ул. Горького, 9
                    </p>
                </div>

            </a>
            <a href="/motionBild/JKlokomotiv"
                class="objekts_content-list_item tab_jk <?= $pagesNavigation[2] == "JKlokomotiv" ? 'active' : '' ?>">
                <div class="tab_jk_local-boxI">
                    <img class="tab_jk_local-boxI_feise"
                        src="img/objects/<?= "JKlokomotiv" == $pagesNavigation[2] ? "zhk_na_lokomotivnoy" : "zhk_na_lokomotivnoy" . '-bw' ?>.png"
                        alt="">
                    <img class="tab_jk_local-boxI_bw"
                        src="img/objects/<?= "JKlokomotiv" != $pagesNavigation[2] ? "zhk_na_lokomotivnoy" : "zhk_na_lokomotivnoy" . '-bw' ?>.png"
                        alt="">
                </div>
                <div class="tab_jk_content">
                    <b class="tab_jk_name">ЖК На Локомотивной</b>
                    <p class="tab_jk_local">
                        <img class="tab_jk_local-img" src="img/nashProekt/local.png" alt="">
                        Улица Локомотивная, 83
                    </p>
                </div>

            </a>

            <a href="/motionBild/JKorenburg"
                class="objekts_content-list_item tab_jk <?= $pagesNavigation[2] == "JKorenburg" ? 'active' : '' ?>">
                <div class="tab_jk_local-boxI">
                    <img class="tab_jk_local-boxI_feise"
                        src="img/objects/<?= "JKorenburg" == $pagesNavigation[2] ? "zhk_na_orenburgskoy" : "zhk_na_orenburgskoy" . '-bw' ?>.png"
                        alt="">
                    <img class="tab_jk_local-boxI_bw"
                        src="img/objects/<?= "JKorenburg" != $pagesNavigation[2] ? "zhk_na_orenburgskoy" : "zhk_na_orenburgskoy" . '-bw' ?>.png"
                        alt="">
                </div>
                <div class="tab_jk_content">
                    <b class="tab_jk_name">ЖК На Оренбургской</b>
                    <p class="tab_jk_local">
                        <img class="tab_jk_local-img" src="img/nashProekt/local.png" alt="">
                        ул.Оренбургская 35 (д.1)
                    </p>
                </div>

            </a>
            <a href="/motionBild/zhk_burevestnik"
                class="objekts_content-list_item tab_jk <?= $pagesNavigation[2] == "zhk_burevestnik" ? 'active' : '' ?>">
                <div class="tab_jk_local-boxI">
                    <img class="tab_jk_local-boxI_feise"
                        src="img/objects/<?= "zhk_burevestnik" == $pagesNavigation[2] ? "zhk_burevestnik" : "zhk_burevestnik" . '-bw' ?>.png"
                        alt="">
                    <img class="tab_jk_local-boxI_bw"
                        src="img/objects/<?= "zhk_burevestnik" != $pagesNavigation[2] ? "zhk_burevestnik" : "zhk_burevestnik" . '-bw' ?>.png"
                        alt="">
                </div>
                <div class="tab_jk_content">
                    <b class="tab_jk_name">ЖК Буревестник</b>
                    <p class="tab_jk_local">
                        <img class="tab_jk_local-img" src="img/nashProekt/local.png" alt="">
                        Площадь Горького , 13
                    </p>
                </div>

            </a>

        </div>

    </div>
</section>
<?php if ($pagesNavigation[2] == "JKsovremen"): ?>
    <?php
    $title = 'ЖК Современник - <span style="all: revert; color:#ff0000;">дом сдан!</span>';



    ?>
    <section class="jk">
        <div class="container">
            <h2>
                <?= $title ?>
            </h2>
            <div class="jk_body">
                <div class="jk_age">
                    <p class="jk_item age t14 active">
                        2024
                    </p>
                    <p class="jk_item age t14">
                        2023
                    </p>

                </div>
                <div class="jk_age_box active">
                    <div class="jk_month">
                        <p class="jk_item month t14 active">
                            Октябрь
                        </p>
                        <p class="jk_item month t14 ">
                            Апрель
                        </p>

                    </div>
                    <?php
                    $mass = [
                        'img/jk/sovremen/2110/1 (1).webp',
                        'img/jk/sovremen/2110/1 (2).webp',
                        'img/jk/sovremen/2110/1 (3).webp',
                        'img/jk/sovremen/2110/1 (4).webp',
                        'img/jk/sovremen/2110/1 (5).webp',
                        'img/jk/sovremen/2110/1 (6).webp',
                        'img/jk/sovremen/2110/1 (7).webp',
                        'img/jk/sovremen/2110/1 (8).webp',
                    ];
                    ?>
                    <div class="jk_gallari active">
                        <?php
                        foreach ($mass as $i => $key) {
                            echo '<img onclick="Im({img:`' . $key . '`,count:' . $i . '})" class="jk_img" src="' . $key . '" alt="gorkogo-1">';
                        }
                        ;
                        ?>
                    </div>
                    <?php
                    $mass = [
                        'img/jk/sovremen/12.04.24/1 (1).jpeg',
                        'img/jk/sovremen/12.04.24/1 (2).jpeg',
                        'img/jk/sovremen/12.04.24/1 (3).jpeg',
                        'img/jk/sovremen/12.04.24/1 (4).jpeg',
                        'img/jk/sovremen/12.04.24/1 (5).jpeg',
                        'img/jk/sovremen/12.04.24/1 (6).jpeg',
                        'img/jk/sovremen/12.04.24/1 (7).jpeg',
                        'img/jk/sovremen/12.04.24/1 (8).jpeg',
                        'img/jk/sovremen/12.04.24/1 (9).jpeg',
                        'img/jk/sovremen/12.04.24/1 (10).jpeg',
                        'img/jk/sovremen/12.04.24/1 (11).jpeg',
                        'img/jk/sovremen/12.04.24/1 (12).jpeg',
                        'img/jk/sovremen/12.04.24/1 (13).jpeg',
                        'img/jk/sovremen/12.04.24/1 (14).jpeg',
                        'img/jk/sovremen/12.04.24/1 (15).jpeg',
                        'img/jk/sovremen/12.04.24/1 (16).jpeg',
                        'img/jk/sovremen/12.04.24/1 (17).jpeg',
                        'img/jk/sovremen/12.04.24/1 (18).jpeg',
                        'img/jk/sovremen/12.04.24/1 (19).jpeg',
                        'img/jk/sovremen/12.04.24/1 (20).jpeg',
                        'img/jk/sovremen/12.04.24/1 (21).jpeg',
                        'img/jk/sovremen/12.04.24/1 (22).jpeg',
                        'img/jk/sovremen/12.04.24/1 (23).jpeg',
                        'img/jk/sovremen/12.04.24/1 (24).jpeg',
                        'img/jk/sovremen/12.04.24/1 (25).jpeg',
                        'img/jk/sovremen/12.04.24/1 (26).jpeg',
                        'img/jk/sovremen/12.04.24/1 (27).jpeg',
                        'img/jk/sovremen/12.04.24/1 (28).jpeg',
                    ];

                    ?>
                    <div class="jk_gallari ">
                        <?php
                        foreach ($mass as $i => $key) {
                            echo '<img onclick="Im({img:`' . $key . '`,count:' . $i . '})" loading="lazy"  class="jk_img" src="' . $key . '" >';
                        }
                        ;
                        ?>
                    </div>
                </div>
                <div class="jk_age_box ">
                    <div class="jk_month">

                        <p class="jk_item month t14">
                            Ноябрь
                        </p>
                        <p class="jk_item month t14 ">
                            Сентябрь
                        </p>
                    </div>

                    <div class="jk_gallari ">
                        <?php
                        $mass = [
                            'img/jk/sovremen/11.23/1.jpeg',
                            'img/jk/sovremen/11.23/2.jpeg',
                            'img/jk/sovremen/11.23/3.jpeg',
                            'img/jk/sovremen/11.23/4.jpeg',
                            'img/jk/sovremen/11.23/5.jpeg',
                            'img/jk/sovremen/11.23/6.jpeg',
                            'img/jk/sovremen/11.23/7.jpeg',
                            'img/jk/sovremen/11.23/8.jpeg',
                            'img/jk/sovremen/11.23/9.jpeg',
                            'img/jk/sovremen/11.23/10.jpeg',
                            'img/jk/sovremen/11.23/11.jpeg',
                            'img/jk/sovremen/11.23/12.jpeg',
                            'img/jk/sovremen/11.23/13.jpeg',

                            'img/jk/sovremen/11.23h35/1.jpeg',
                            'img/jk/sovremen/11.23h35/2.jpeg',
                            'img/jk/sovremen/11.23h35/3.jpeg',
                            'img/jk/sovremen/11.23h35/4.jpeg',
                            'img/jk/sovremen/11.23h35/10.jpeg',

                            'img/jk/sovremen/11.23h35/5.jpeg',
                            'img/jk/sovremen/11.23h35/6.jpeg',
                            'img/jk/sovremen/11.23h35/7.jpeg',
                            'img/jk/sovremen/11.23h35/8.jpeg',
                            'img/jk/sovremen/11.23h35/9.jpeg',
                        ];
                        foreach ($mass as $i => $key) {
                            echo '<img onclick="Im({img:`' . $key . '`,count:' . $i . '})" class="jk_img" src=' . $key . '>';
                        }
                        ;
                        ?>


                    </div>
                    <?php
                    $mass = [
                        'img/jk/sovremen/1.jpg',
                        'img/jk/sovremen/2.jpg',
                        'img/jk/sovremen/3.jpg',
                        'img/jk/sovremen/4.jpg',
                        'img/jk/sovremen/5.jpg',
                        'img/jk/sovremen/6.jpg',
                    ];

                    ?>
                    <div class="jk_gallari ">
                        <?php
                        foreach ($mass as $i => $key) {
                            echo '<img onclick="Im({img:`' . $key . '`,count:' . $i . '})" class="jk_img" src=' . $key . ' >';
                        }
                        ;
                        ?>


                    </div>
                </div>

            </div>
        </div>
    </section>
<?php endif ?>
<?php if ($pagesNavigation[2] == "JKpolbina"): ?>

    <?php
    $title = 'ЖК На Полбина - <span style="all: revert; color:#ff0000;">дом сдан!</span>';


    ?>
    <section class="jk">
        <div class="container">
            <h2>
                <?= $title ?>
            </h2>
            <div class="jk_body">
                <div class="jk_age">
                    <p class="jk_item age t14 active">
                        2024
                    </p>
                    <p class="jk_item age t14 ">
                        2023
                    </p>

                </div>
                <div class="jk_age_box active">
                    <div class="jk_month">
                        <p class="jk_item month t14 active">
                            Октябрь
                        </p>
                        <p class="jk_item month t14 ">
                            Сентябрь
                        </p>
                        <p class="jk_item month t14 ">
                            Апрель
                        </p>
                        <p class="jk_item month t14 ">
                            Июль
                        </p>
                        <p class="jk_item month t14 ">
                            Август
                        </p>
                    </div>
                    <?php
                    $mass = [
                        'img/jk/polbina/2110/1 (1).webp',
                        'img/jk/polbina/2110/1 (2).webp',
                        'img/jk/polbina/2110/1 (3).webp',
                        'img/jk/polbina/2110/1 (4).webp',
                        'img/jk/polbina/2110/1 (5).webp',
                        'img/jk/polbina/2110/1 (6).webp',
                        'img/jk/polbina/2110/1 (7).webp',
                        'img/jk/polbina/2110/1 (8).webp',
                        'img/jk/polbina/2110/1 (9).webp',
                        'img/jk/polbina/2110/1 (10).webp',
                        'img/jk/polbina/2110/1 (11).webp',
                        'img/jk/polbina/2110/1 (12).webp',
                        'img/jk/polbina/2110/1 (13).webp',
                        'img/jk/polbina/2110/1 (14).webp',
                    ];
                    ?>
                    <div class="jk_gallari active">
                        <?php
                        foreach ($mass as $i => $key) {
                            echo '<img onclick="Im({img:`' . $key . '`,count:' . $i . '})" class="jk_img" src="' . $key . '" alt="gorkogo-1">';
                        }
                        ;
                        ?>
                    </div>
                    <?php
                    $mass = [
                        'img/jk/polbina/270924/1.jpeg',
                        'img/jk/polbina/270924/2.jpeg',
                        'img/jk/polbina/270924/3.jpeg',
                        'img/jk/polbina/270924/4.jpeg',
                        'img/jk/polbina/270924/5.jpeg',
                        'img/jk/polbina/270924/6.jpeg',
                        'img/jk/polbina/270924/7.jpeg',
                        'img/jk/polbina/270924/8.jpeg',
                        'img/jk/polbina/270924/9.jpeg',
                        'img/jk/polbina/270924/10.jpeg',
                        'img/jk/polbina/270924/12.jpeg',
                        'img/jk/polbina/270924/13.jpeg',
                        'img/jk/polbina/270924/14.jpeg',
                        'img/jk/polbina/270924/15.jpeg',
                    ];

                    ?>
                    <div class="jk_gallari">
                        <?php
                        foreach ($mass as $i => $key) {
                            echo '<img onclick="Im({img:`' . $key . '`,count:' . $i . '})" class="jk_img" src="' . $key . '" alt="gorkogo-2">';
                        }
                        ;
                        ?>
                    </div>
                    <?php
                    $mass = [
                        'img/jk/polbina/270424/1 (1).jpeg',
                        'img/jk/polbina/270424/1 (2).jpeg',
                        'img/jk/polbina/270424/1 (3).jpeg',
                        'img/jk/polbina/270424/1 (4).jpeg',
                        'img/jk/polbina/270424/1 (5).jpeg',
                        'img/jk/polbina/270424/1 (6).jpeg',
                        'img/jk/polbina/270424/1 (7).jpeg',
                        'img/jk/polbina/270424/1 (8).jpeg',
                        'img/jk/polbina/270424/1 (9).jpeg',
                        'img/jk/polbina/270424/1 (10).jpeg',
                        'img/jk/polbina/270424/1 (12).jpeg',
                        'img/jk/polbina/270424/1 (13).jpeg',
                        'img/jk/polbina/270424/1 (14).jpeg',
                        'img/jk/polbina/270424/1 (15).jpeg',
                        'img/jk/polbina/270424/1 (16).jpeg',
                        'img/jk/polbina/270424/1 (17).jpeg',
                        'img/jk/polbina/270424/1 (18).jpeg',
                        'img/jk/polbina/270424/1 (19).jpeg',
                        'img/jk/polbina/270424/1 (20).jpeg',
                        'img/jk/polbina/270424/1 (21).jpeg',

                    ];

                    ?>
                    <div class="jk_gallari">
                        <?php
                        foreach ($mass as $i => $key) {
                            echo '<img onclick="Im({img:`' . $key . '`,count:' . $i . '})" class="jk_img" src="' . $key . '" alt="gorkogo-2">';
                        }
                        ;
                        ?>
                    </div>

                    <?php

                    $mass = [
                        'img/jk/polbina/140824/01.png',
                        'img/jk/polbina/140824/02.png',
                        'img/jk/polbina/140824/03.png',
                        'img/jk/polbina/140824/04.png',
                        'img/jk/polbina/140824/05.png',
                        'img/jk/polbina/140824/06.png',
                        'img/jk/polbina/140824/07.png',
                        'img/jk/polbina/140824/08.jpeg',
                        'img/jk/polbina/140824/09.png',
                        'img/jk/polbina/140824/10.png',
                        'img/jk/polbina/140824/11.png',
                        'img/jk/polbina/140824/12.png',
                        'img/jk/polbina/140824/13.png',
                        'img/jk/polbina/140824/14.png',
                        'img/jk/polbina/140824/15.png',
                    ];

                    ?>
                    <div class="jk_gallari">
                        <?php
                        foreach ($mass as $i => $key) {
                            echo '<img onclick="Im({img:`' . $key . '`,count:' . $i . '})" class="jk_img" src=' . $key . ' alt="gorkogo-2">';
                        }
                        ;
                        ?>
                    </div>

                    <?php

                    $mass = [
                        'img/jk/polbina/220824/1.png',
                        'img/jk/polbina/220824/2.png',
                        'img/jk/polbina/220824/3.png',
                        'img/jk/polbina/220824/4.png',
                        'img/jk/polbina/220824/5.png',
                        'img/jk/polbina/220824/6.png',
                        'img/jk/polbina/220824/7.png',
                        'img/jk/polbina/220824/8.png',
                        'img/jk/polbina/220824/9.png',
                        'img/jk/polbina/220824/10.png',
                        'img/jk/polbina/220824/11.png',
                        'img/jk/polbina/220824/12.png',
                        'img/jk/polbina/220824/13.png',
                        'img/jk/polbina/220824/14.png',
                        'img/jk/polbina/220824/15.png',
                        'img/jk/polbina/220824/16.png',
                    ];

                    ?>
                    <div class="jk_gallari">
                        <?php
                        foreach ($mass as $i => $key) {
                            echo '<img onclick="Im({img:`' . $key . '`,count:' . $i . '})" class="jk_img" src=' . $key . ' alt="gorkogo-2">';
                        }
                        ;
                        ?>
                    </div>
                </div>
                <div class="jk_age_box ">
                    <div class="jk_month">
                        <p class="jk_item month t14 active">
                            Январь
                        </p>
                        <p class="jk_item month t14 ">
                            Декабрь
                        </p>
                        <p class="jk_item month t14 ">
                            Ноябрь
                        </p>


                    </div>

                    <?php

                    $mass = [
                        'img/jk/polbina/16.02.24/1.jpeg',
                        'img/jk/polbina/16.02.24/2.jpeg',
                        'img/jk/polbina/16.02.24/3.jpeg',
                        'img/jk/polbina/16.02.24/4.jpeg',
                        'img/jk/polbina/16.02.24/5.jpeg',
                        'img/jk/polbina/16.02.24/6.jpeg',
                        'img/jk/polbina/16.02.24/7.jpeg',

                    ];

                    ?>
                    <div class="jk_gallari active">
                        <?php
                        foreach ($mass as $i => $key) {
                            echo '<img onclick="Im({img:`' . $key . '`,count:' . $i . '})" class="jk_img" src=' . $key . ' alt="gorkogo-2">';
                        }
                        ;
                        ?>
                    </div>

                    <?php

                    $mass = [
                        'img/jk/polbina/29.01/1.jpeg',
                        'img/jk/polbina/29.01/2.jpeg',
                        'img/jk/polbina/29.01/3.jpeg',
                        'img/jk/polbina/29.01/4.jpeg',
                        'img/jk/polbina/29.01/5.jpeg',
                        'img/jk/polbina/29.01/6.jpeg',
                        'img/jk/polbina/29.01/7.jpeg',

                    ];

                    ?>
                    <div class="jk_gallari">
                        <?php
                        foreach ($mass as $i => $key) {
                            echo '<img onclick="Im({img:`' . $key . '`,count:' . $i . '})" class="jk_img" src=' . $key . ' alt="gorkogo-2">';
                        }
                        ;
                        ?>
                    </div>
                    <?php

                    $mass = [
                        'img/jk/polbina/1.jpeg',
                        'img/jk/polbina/2.jpeg',
                        'img/jk/polbina/3.jpeg',
                        'img/jk/polbina/4.jpeg',
                        'img/jk/polbina/5.jpeg',
                        'img/jk/polbina/6.jpeg',
                        'img/jk/polbina/7.jpeg',
                        'img/jk/polbina/8.jpeg',

                    ];

                    ?>
                    <div class="jk_gallari">
                        <?php
                        foreach ($mass as $i => $key) {
                            echo '<img onclick="Im({img:`' . $key . '`,count:' . $i . '})" class="jk_img" src=' . $key . ' alt="gorkogo-2">';
                        }
                        ;
                        ?>
                    </div>
                </div>
            </div>

        </div>
        </div>
    </section>
<?php endif ?>

<?php if ($pagesNavigation[2] == "JKgorkogo"): ?>
    <?php


    $title = 'ЖК На Горького - <span style="all: revert; color:#ff0000;">дом сдан!</span>';
    ?>
    <section class="jk">
        <div class="container">
            <h2>
                <?= $title ?>
            </h2>
            <div class="jk_body">
                <div class="jk_age">
                    <p class="jk_item age t14 ">
                        2024
                    </p>
                    <p class="jk_item age t14">
                        2023
                    </p>
                </div>

                <div class="jk_age_box active">
                    <div class="jk_month">

                        <p class="jk_item month t14">
                            Октябрь
                        </p>
                        <p class="jk_item month t14">
                            Сентябрь
                        </p>
                        <p class="jk_item month t14 ">
                            Август
                        </p>
                        <p class="jk_item month t14">
                            Апрель
                        </p>
                        <p class="jk_item month t14 ">
                            Март
                        </p>
                        <p class="jk_item month t14 ">
                            Январь
                        </p>
                    </div>
                    <?php
                    $mass = [
                        'img/jk/gorkogo/170225/1 (1).webp',
                        'img/jk/gorkogo/170225/1 (2).webp',
                        'img/jk/gorkogo/170225/1 (3).webp',
                        'img/jk/gorkogo/170225/1 (4).webp',
                        'img/jk/gorkogo/170225/1 (5).webp',
                        'img/jk/gorkogo/170225/1 (6).webp',
                        'img/jk/gorkogo/170225/1 (7).webp',
                        'img/jk/gorkogo/170225/1 (8).webp',
                        'img/jk/gorkogo/2110/1 (1).webp',
                        'img/jk/gorkogo/2110/1 (2).webp',
                        'img/jk/gorkogo/2110/1 (3).webp',
                        'img/jk/gorkogo/2110/1 (4).webp',
                        'img/jk/gorkogo/2110/1 (5).webp',
                        'img/jk/gorkogo/2110/1 (6).webp',
                        'img/jk/gorkogo/2110/1 (7).webp',
                        'img/jk/gorkogo/2110/1 (8).webp',
                    ];
                    ?>
                    <div class="jk_gallari active">
                        <?php
                        foreach ($mass as $i => $key) {
                            echo '<img onclick="Im({img:`' . $key . '`,count:' . $i . '})" class="jk_img" src="' . $key . '" alt="gorkogo-1">';
                        }
                        ;
                        ?>
                    </div>
                    <?php
                    $mass = [
                        'img/jk/gorkogo/270924/1.jpeg',
                        'img/jk/gorkogo/270924/2.jpeg',
                        'img/jk/gorkogo/270924/3.jpeg',
                        'img/jk/gorkogo/270924/4.jpeg',
                        'img/jk/gorkogo/270924/5.jpeg',
                        'img/jk/gorkogo/270924/6.jpeg',
                        'img/jk/gorkogo/270924/7.jpeg',
                        'img/jk/gorkogo/270924/8.jpeg',
                        'img/jk/gorkogo/270924/9.jpeg',
                        'img/jk/gorkogo/270924/10.jpeg',
                        'img/jk/gorkogo/270924/11.jpeg',
                        'img/jk/gorkogo/270924/12.jpeg',
                        'img/jk/gorkogo/270924/13.jpeg',
                        'img/jk/gorkogo/270924/14.jpeg',
                        'img/jk/gorkogo/270924/15.jpeg',
                        'img/jk/gorkogo/270924/16.jpeg',
                        'img/jk/gorkogo/270924/17.jpeg',
                        'img/jk/gorkogo/270924/18.jpeg',
                        'img/jk/gorkogo/270924/19.jpeg',
                        'img/jk/gorkogo/270924/20.jpeg',
                        'img/jk/gorkogo/270924/21.jpeg',
                        'img/jk/gorkogo/270924/22.jpeg',
                        'img/jk/gorkogo/270924/23.jpeg',
                        'img/jk/gorkogo/270924/24.jpeg',
                        'img/jk/gorkogo/270924/25.jpeg',
                    ];
                    ?>
                    <div class="jk_gallari ">
                        <?php
                        foreach ($mass as $i => $key) {
                            echo '<img onclick="Im({img:`' . $key . '`,count:' . $i . '})" class="jk_img" src=' . $key . ' alt="gorkogo-1">';
                        }
                        ;
                        ?>
                    </div>
                    <?php
                    $mass = [
                        'img/jk/gorkogo/220824/1.png',
                        'img/jk/gorkogo/220824/2.png',
                        'img/jk/gorkogo/220824/3.png',
                        'img/jk/gorkogo/220824/4.png',
                        'img/jk/gorkogo/220824/5.png',
                        'img/jk/gorkogo/220824/6.png',
                        'img/jk/gorkogo/220824/7.png',
                        'img/jk/gorkogo/220824/8.png',
                        'img/jk/gorkogo/220824/9.png',
                        'img/jk/gorkogo/220824/10.png',
                        'img/jk/gorkogo/220824/11.png',
                        'img/jk/gorkogo/220824/12.png',
                        'img/jk/gorkogo/220824/13.png',
                        'img/jk/gorkogo/220824/14.png',
                        'img/jk/gorkogo/220824/15.png',
                        'img/jk/gorkogo/220824/16.png',
                        'img/jk/gorkogo/220824/17.png',
                        'img/jk/gorkogo/220824/18.png',
                        'img/jk/gorkogo/220824/19.png',
                        'img/jk/gorkogo/220824/20.png',
                        'img/jk/gorkogo/220824/21.png',
                        'img/jk/gorkogo/220824/22.png',
                        'img/jk/gorkogo/220824/23.png',
                        'img/jk/gorkogo/220824/24.png',
                        'img/jk/gorkogo/220824/25.png',
                        'img/jk/gorkogo/220824/26.png',
                    ];
                    ?>
                    <div class="jk_gallari ">
                        <?php
                        foreach ($mass as $i => $key) {
                            echo '<img onclick="Im({img:`' . $key . '`,count:' . $i . '})" class="jk_img" src=' . $key . ' alt="gorkogo-1">';
                        }
                        ;
                        ?>
                    </div>
                    <?php
                    $mass = [
                        'img/jk/gorkogo/27.04.24/1 (1).jpeg',
                        'img/jk/gorkogo/27.04.24/1 (2).jpeg',
                        'img/jk/gorkogo/27.04.24/1 (3).jpeg',
                        'img/jk/gorkogo/27.04.24/1 (4).jpeg',
                        'img/jk/gorkogo/27.04.24/1 (5).jpeg',
                        'img/jk/gorkogo/27.04.24/1 (6).jpeg',
                        'img/jk/gorkogo/27.04.24/1 (7).jpeg',
                        'img/jk/gorkogo/27.04.24/1 (8).jpeg',
                        'img/jk/gorkogo/27.04.24/1 (9).jpeg',
                        'img/jk/gorkogo/27.04.24/1 (10).jpeg',
                        'img/jk/gorkogo/27.04.24/1 (11).jpeg',
                        'img/jk/gorkogo/27.04.24/1 (12).jpeg',
                        'img/jk/gorkogo/27.04.24/1 (13).jpeg',
                        'img/jk/gorkogo/27.04.24/1 (14).jpeg',
                        'img/jk/gorkogo/27.04.24/1 (15).jpeg',
                        'img/jk/gorkogo/27.04.24/1 (16).jpeg',
                    ];
                    ?>
                    <div class="jk_gallari ">
                        <?php
                        foreach ($mass as $i => $key) {
                            echo '<img onclick="Im({img:`' . $key . '`,count:' . $i . '})" class="jk_img" src="' . $key . '" alt="gorkogo-1">';
                        }
                        ;
                        ?>
                    </div>
                    <?php
                    $mass = [
                        'img/jk/gorkogo/03.24/1.jpeg',
                        'img/jk/gorkogo/03.24/2.jpeg',
                        'img/jk/gorkogo/03.24/3.jpeg',
                        'img/jk/gorkogo/03.24/4.jpeg',
                        'img/jk/gorkogo/03.24/5.jpeg',
                        'img/jk/gorkogo/03.24/6.jpeg',
                    ];
                    ?>
                    <div class="jk_gallari ">
                        <?php
                        foreach ($mass as $i => $key) {
                            echo '<img onclick="Im({img:`' . $key . '`,count:' . $i . '})" class="jk_img" src=' . $key . ' alt="gorkogo-1">';
                        }
                        ;
                        ?>
                    </div>
                    <?php
                    $mass = [
                        'img/jk/gorkogo/16.02.24/1.jpeg',
                        'img/jk/gorkogo/16.02.24/2.jpeg',
                        'img/jk/gorkogo/16.02.24/3.jpeg',
                        'img/jk/gorkogo/16.02.24/4.jpeg',
                        'img/jk/gorkogo/16.02.24/5.jpeg',
                        'img/jk/gorkogo/16.02.24/6.jpeg',
                        'img/jk/gorkogo/16.02.24/7.jpeg',
                        'img/jk/gorkogo/16.02.24/8.jpeg',
                        'img/jk/gorkogo/16.02.24/9.jpeg',
                        'img/jk/gorkogo/16.02.24/10.jpeg',
                        'img/jk/gorkogo/16.02.24/11.jpeg',
                        'img/jk/gorkogo/16.02.24/12.jpeg',
                        'img/jk/gorkogo/16.02.24/13.jpeg',
                        'img/jk/gorkogo/16.02.24/14.jpeg',
                        'img/jk/gorkogo/16.02.24/15.jpeg',
                        'img/jk/gorkogo/16.02.24/16.jpeg',
                    ];
                    ?>
                    <div class="jk_gallari ">
                        <?php
                        foreach ($mass as $i => $key) {
                            echo '<img onclick="Im({img:`' . $key . '`,count:' . $i . '})" class="jk_img" src=' . $key . ' alt="gorkogo-1">';
                        }
                        ;
                        ?>
                    </div>
                </div>
                <div class="jk_age_box ">
                    <div class="jk_month">

                        <p class="jk_item month t14 active">
                            Декабрь
                        </p>
                        <p class="jk_item month t14">
                            Ноябрь
                        </p>
                        <p class="jk_item month t14 ">
                            Сентябрь
                        </p>


                    </div>

                    <?php
                    $mass = [
                        'img/jk/gorkogo/29.01/1.jpeg',
                        'img/jk/gorkogo/29.01/2.jpeg',
                        'img/jk/gorkogo/29.01/3.jpeg',
                        'img/jk/gorkogo/29.01/4.jpeg',
                        'img/jk/gorkogo/29.01/5.jpeg',
                        'img/jk/gorkogo/29.01/6.jpeg',
                        'img/jk/gorkogo/29.01/7.jpeg',
                        'img/jk/gorkogo/29.01/8.jpeg',
                        'img/jk/gorkogo/29.01/9.jpeg',
                        'img/jk/gorkogo/29.01/10.jpeg',
                        'img/jk/gorkogo/29.01/11.jpeg',
                        'img/jk/gorkogo/29.01/12.jpeg',
                        'img/jk/gorkogo/29.01/13.jpeg',
                        'img/jk/gorkogo/29.01/14.jpeg',
                        'img/jk/gorkogo/29.01/15.jpeg',
                        'img/jk/gorkogo/29.01/16.jpeg',
                    ];
                    ?>
                    <div class="jk_gallari active">
                        <?php
                        foreach ($mass as $i => $key) {
                            echo '<img onclick="Im({img:`' . $key . '`,count:' . $i . '})" class="jk_img" src=' . $key . ' alt="gorkogo-1">';
                        }
                        ;
                        ?>
                    </div>

                    <?php

                    $mass = [
                        'img/jk/gorkogo/11.23/1.jpeg',
                        'img/jk/gorkogo/11.23/2.jpeg',
                        'img/jk/gorkogo/11.23/3.jpeg',
                        'img/jk/gorkogo/11.23/4.jpeg',
                        'img/jk/gorkogo/11.23/5.jpeg',
                        'img/jk/gorkogo/11.23/6.jpeg',
                        'img/jk/gorkogo/11.23/7.jpeg',
                        'img/jk/gorkogo/11.23/8.jpeg',
                        'img/jk/gorkogo/11.23/9.jpeg',
                        'img/jk/gorkogo/11.23/10.jpeg',
                        'img/jk/gorkogo/11.23/11.jpeg',
                        'img/jk/gorkogo/11.23/12.jpeg',
                        'img/jk/gorkogo/11.23/13.jpeg',
                        'img/jk/gorkogo/11.23/14.jpeg',
                        'img/jk/gorkogo/11.23/15.jpeg',
                        'img/jk/gorkogo/11.23/16.jpeg',
                        'img/jk/gorkogo/11.23/17.jpeg',
                        'img/jk/gorkogo/11.23/19.jpeg',
                        'img/jk/gorkogo/11.23/20.jpeg',
                        'img/jk/gorkogo/11.23/21.jpeg',

                    ];
                    ?>
                    <div class="jk_gallari ">
                        <?php
                        foreach ($mass as $i => $key) {
                            echo '<img onclick="Im({img:`' . $key . '`,count:' . $i . '})" class="jk_img" src=' . $key . ' alt="gorkogo-2">';
                        }
                        ;
                        ?>
                    </div>


                    <?php
                    $mass = [
                        'img/jk/gorkogo/gorkogo-1.jpg',
                        'img/jk/gorkogo/gorkogo-2.jpg',
                        'img/jk/gorkogo/gorkogo-3.jpg',
                        'img/jk/gorkogo/gorkogo-4.jpg',
                        'img/jk/gorkogo/gorkogo-5.jpg',
                        'img/jk/gorkogo/gorkogo-6.jpg',
                    ];


                    ?>
                    <div class="jk_gallari ">
                        <?php
                        foreach ($mass as $i => $key) {
                            echo '<img onclick="Im({img:`' . $key . '`,count:' . $i . '})" class="jk_img" src=' . $key . ' alt="gorkogo-3">';
                        }
                        ;
                        ?>


                    </div>
                </div>


            </div>
        </div>
    </section>

<?php endif ?>
<?php if ($pagesNavigation[2] == "JKlokomotiv"): ?>

    <?php
    $title = 'ЖК На Локомотивной - <span style="all: revert; color:#ff0000;">дом сдан!</span>';


    ?>
    <section class="jk">
        <div class="container">
            <h2>
                <?= $title ?>
            </h2>
            <div class="jk_body">
                <div class="jk_age">
                    <p class="jk_item age t14 active">
                        2024
                    </p>
                </div>
                <div class="jk_age_box active">
                    <div class="jk_month">
                        <p class="jk_item month t14 active">
                            Октябрь
                        </p>

                    </div>
                    <?php
                    $mass = [
                        'img/jk/lokomotiv/2110/1 (1).webp',
                        'img/jk/lokomotiv/2110/1 (2).webp',
                        'img/jk/lokomotiv/2110/1 (3).webp',
                        'img/jk/lokomotiv/2110/1 (4).webp',
                        'img/jk/lokomotiv/2110/1 (5).webp',
                        'img/jk/lokomotiv/2110/1 (6).webp',
                        'img/jk/lokomotiv/2110/1 (7).webp',
                    ];
                    ?>
                    <div class="jk_gallari active">
                        <?php
                        foreach ($mass as $i => $key) {
                            echo '<img onclick="Im({img:`' . $key . '`,count:' . $i . '})" class="jk_img" src="' . $key . '" alt="gorkogo-1">';
                        }
                        ;
                        ?>
                    </div>




                </div>

            </div>

        </div>
        </div>
    </section>
<?php endif ?>
<?php if ($pagesNavigation[2] == "JKorenburg"): ?>

    <?php
    $title = 'ЖК На Оренбургской';


    ?>
    <section class="jk">
        <div class="container">
            <h2>
                <?= $title ?>
            </h2>
            <div class="jk_body">
                <div class="jk_age">
                    <p class="jk_item age t14 active">
                        2025
                    </p>
                    <p class="jk_item age t14">
                        2024
                    </p>
                </div>
                <div class="jk_age_box active">
                    <div class="jk_month">
                        <p class="jk_item month t14 active">
                            Август
                        </p>
                        <p class="jk_item month t14">
                            Июль
                        </p>
                        <p class="jk_item month t14">
                            Июнь
                        </p>
                        <p class="jk_item month t14">
                            Май
                        </p>
                        <p class="jk_item month t14">
                            Апрель
                        </p>
                        <p class="jk_item month t14">
                            Март
                        </p>
                        <p class="jk_item month t14">
                            Февраль
                        </p>
                        <p class="jk_item month t14 ">
                            Январь
                        </p>
                    </div>
                    <?php
                    $mass = [
                        'img/jk/orenburg/180825/1.jpg',
                        'img/jk/orenburg/180825/2.jpg',
                        'img/jk/orenburg/180825/3.jpg',
                        'img/jk/orenburg/180825/4.jpg',
                        'img/jk/orenburg/180825/5.jpg',
                        'img/jk/orenburg/180825/6.jpg'
                    ];
                    ?>
                    <div class="jk_gallari active">
                        <?php
                        foreach ($mass as $i => $key) {
                            echo '<img onclick="Im({img:`' . $key . '`,count:' . $i . '})" class="jk_img" src="' . $key . '" alt="gorkogo-1">';
                        }
                        ;
                        ?>
                    </div>
                    <?php
                    $mass = [
                        'img/jk/orenburg/020725/1.webp',
                        'img/jk/orenburg/020725/2.webp',
                        'img/jk/orenburg/020725/3.webp',
                        'img/jk/orenburg/020725/4.webp',
                        'img/jk/orenburg/020725/5.webp',
                        'img/jk/orenburg/020725/6.webp',
                        'img/jk/orenburg/020725/7.webp',
                        'img/jk/orenburg/020725/8.webp',
                    ];
                    ?>
                    <div class="jk_gallari">
                        <?php
                        foreach ($mass as $i => $key) {
                            echo '<img onclick="Im({img:`' . $key . '`,count:' . $i . '})" class="jk_img" src="' . $key . '" alt="gorkogo-1">';
                        }
                        ;
                        ?>
                    </div>
                    <?php
                    $mass = [
                        'img/jk/orenburg/050625/1.jpeg',
                        'img/jk/orenburg/050625/2.jpeg',
                        'img/jk/orenburg/050625/3.jpeg',
                        'img/jk/orenburg/050625/4.jpeg',
                        'img/jk/orenburg/050625/5.jpeg',
                        'img/jk/orenburg/050625/6.jpeg',
                        'img/jk/orenburg/050625/7.jpeg',
                        'img/jk/orenburg/050625/8.jpeg',
                        'img/jk/orenburg/050625/9.jpeg',
                    ];
                    ?>
                    <div class="jk_gallari">
                        <?php
                        foreach ($mass as $i => $key) {
                            echo '<img onclick="Im({img:`' . $key . '`,count:' . $i . '})" class="jk_img" src="' . $key . '" alt="gorkogo-1">';
                        }
                        ;
                        ?>
                    </div>
                    <?php
                    $mass = [
                        'img/jk/orenburg/060525/1.jpeg',
                        'img/jk/orenburg/060525/2.jpeg',
                        'img/jk/orenburg/060525/3.jpeg',
                        'img/jk/orenburg/060525/4.jpeg',
                        'img/jk/orenburg/060525/5.jpeg',
                        'img/jk/orenburg/060525/6.jpeg',
                        'img/jk/orenburg/060525/7.jpeg',
                        'img/jk/orenburg/060525/8.jpeg',
                        'img/jk/orenburg/060525/9.jpeg',
                        'img/jk/orenburg/060525/10.jpeg',
                    ];
                    ?>
                    <div class="jk_gallari">
                        <?php
                        foreach ($mass as $i => $key) {
                            echo '<img onclick="Im({img:`' . $key . '`,count:' . $i . '})" class="jk_img" src="' . $key . '" alt="gorkogo-1">';
                        }
                        ;
                        ?>
                    </div>
                    <?php
                    $mass = [
                        'img/jk/orenburg/030325/1.jpeg',
                        'img/jk/orenburg/030325/2.jpeg',
                        'img/jk/orenburg/030325/3.jpeg',
                        'img/jk/orenburg/030325/4.jpeg',
                        'img/jk/orenburg/030325/5.jpeg',
                        'img/jk/orenburg/030325/6.jpeg',
                        'img/jk/orenburg/030325/7.jpeg',
                        'img/jk/orenburg/030325/8.jpeg',
                        'img/jk/orenburg/030325/9.jpeg',
                        'img/jk/orenburg/030325/10.jpeg',
                    ];
                    ?>
                    <div class="jk_gallari">
                        <?php
                        foreach ($mass as $i => $key) {
                            echo '<img onclick="Im({img:`' . $key . '`,count:' . $i . '})" class="jk_img" src="' . $key . '" alt="gorkogo-1">';
                        }
                        ;
                        ?>
                    </div>
                    <?php
                    $mass = [
                        'img/jk/orenburg/030325/030325_1.jpeg',
                        // 'img/jk/orenburg/030325/030325_2.jpeg',
                        'img/jk/orenburg/030325/030325_3.jpeg',
                        'img/jk/orenburg/030325/030325_4.jpeg',
                        'img/jk/orenburg/030325/030325_5.jpeg',
                        'img/jk/orenburg/030325/030325_6.jpeg',
                        'img/jk/orenburg/030325/030325_7.jpeg',
                        'img/jk/orenburg/030325/030325_8.jpeg',
                        'img/jk/orenburg/030325/030325_9.jpeg',
                        'img/jk/orenburg/030325/030325_10.jpeg',
                    ];
                    ?>
                    <div class="jk_gallari">
                        <?php
                        foreach ($mass as $i => $key) {
                            echo '<img onclick="Im({img:`' . $key . '`,count:' . $i . '})" class="jk_img" src="' . $key . '" alt="gorkogo-1">';
                        }
                        ;
                        ?>
                    </div>
                    <?php
                    $mass = [
                        'img/jk/orenburg/040225/1 (1).webp',
                        'img/jk/orenburg/040225/1 (2).webp',
                        'img/jk/orenburg/040225/1 (3).webp',
                        'img/jk/orenburg/040225/1 (4).webp',
                        'img/jk/orenburg/040225/1 (5).webp',
                    ];
                    ?>
                    <div class="jk_gallari">
                        <?php
                        foreach ($mass as $i => $key) {
                            echo '<img onclick="Im({img:`' . $key . '`,count:' . $i . '})" class="jk_img" src="' . $key . '" alt="gorkogo-1">';
                        }
                        ;
                        ?>
                    </div>
                    <?php
                    $mass = [
                        'img/jk/orenburg/2025/1.jpg',
                        'img/jk/orenburg/2025/2.jpg',
                        'img/jk/orenburg/2025/3.jpg',
                        'img/jk/orenburg/2025/4.jpg',
                        'img/jk/orenburg/2025/5.jpg',
                        'img/jk/orenburg/2025/6.jpg',
                        'img/jk/orenburg/2025/7.jpg',
                        'img/jk/orenburg/2025/8.jpg',
                    ];
                    ?>
                    <div class="jk_gallari ">
                        <?php
                        foreach ($mass as $i => $key) {
                            echo '<img onclick="Im({img:`' . $key . '`,count:' . $i . '})" class="jk_img" src="' . $key . '" alt="gorkogo-1">';
                        }
                        ;
                        ?>
                    </div>

                </div>
                <div class="jk_age_box">
                    <div class="jk_month">
                        <p class="jk_item month t14">
                            Декабрь
                        </p>
                        <p class="jk_item month t14 ">
                            Октябрь
                        </p>
                        <p class="jk_item month t14 ">
                            Сентябрь
                        </p>
                        <p class="jk_item month t14 ">
                            Август
                        </p>
                    </div>
                    <?php
                    $mass = [
                        'img/jk/orenburg/041224/1 (1).jpeg',
                        'img/jk/orenburg/041224/1 (2).jpeg',
                        'img/jk/orenburg/041224/1 (3).jpeg',
                        'img/jk/orenburg/041224/1 (4).jpeg',
                        'img/jk/orenburg/041224/1 (5).jpeg',
                        'img/jk/orenburg/041224/1 (6).jpeg',
                        'img/jk/orenburg/041224/1 (7).jpeg',
                        'img/jk/orenburg/041224/1 (8).jpeg',
                    ];
                    ?>
                    <div class="jk_gallari active">
                        <?php
                        foreach ($mass as $i => $key) {
                            echo '<img onclick="Im({img:`' . $key . '`,count:' . $i . '})" class="jk_img" src="' . $key . '" alt="gorkogo-1">';
                        }
                        ;
                        ?>
                    </div>
                    <?php
                    $mass = [
                        'img/jk/orenburg/2110/1 (1).webp',
                        'img/jk/orenburg/2110/1 (2).webp',
                        'img/jk/orenburg/2110/1 (3).webp',
                        'img/jk/orenburg/2110/1 (4).webp',
                        'img/jk/orenburg/2110/1 (5).webp',
                        'img/jk/orenburg/2110/1 (6).webp',
                        'img/jk/orenburg/2110/1 (7).webp',
                        'img/jk/orenburg/2110/1 (8).webp',
                    ];
                    ?>
                    <div class="jk_gallari ">
                        <?php
                        foreach ($mass as $i => $key) {
                            echo '<img onclick="Im({img:`' . $key . '`,count:' . $i . '})" class="jk_img" src="' . $key . '" alt="gorkogo-1">';
                        }
                        ;
                        ?>
                    </div>
                    <?php

                    $mass = [
                        'img/jk/orenburg/300924/1.jpeg',
                        'img/jk/orenburg/300924/2.jpeg',
                        'img/jk/orenburg/300924/3.jpeg',
                        'img/jk/orenburg/300924/4.jpeg',
                        'img/jk/orenburg/300924/5.jpeg',
                        'img/jk/orenburg/300924/6.jpeg',
                        'img/jk/orenburg/300924/7.jpeg',
                        'img/jk/orenburg/300924/8.jpeg',
                        'img/jk/orenburg/300924/9.jpeg',
                        'img/jk/orenburg/300924/10.jpeg',

                    ];

                    ?>
                    <div class="jk_gallari ">
                        <?php
                        foreach ($mass as $i => $key) {
                            echo '<img onclick="Im({img:`' . $key . '`,count:' . $i . '})" class="jk_img" src="' . $key . '" alt="orenburg">';
                        }
                        ;
                        ?>
                    </div>
                    <?php

                    $mass = [
                        'img/jk/orenburg/1.jpeg',
                        'img/jk/orenburg/2.jpeg',
                        'img/jk/orenburg/3.jpeg',
                        'img/jk/orenburg/4.jpeg',
                        'img/jk/orenburg/5.jpeg',
                        'img/jk/orenburg/6.jpeg',
                        'img/jk/orenburg/7.jpeg',
                        'img/jk/orenburg/8.jpeg',
                        'img/jk/orenburg/9.jpeg',
                        'img/jk/orenburg/10.jpeg',
                        'img/jk/orenburg/11.jpeg',
                        'img/jk/orenburg/12.jpeg',
                        'img/jk/orenburg/13.jpeg',
                        'img/jk/orenburg/14.jpeg',
                        'img/jk/orenburg/15.jpeg',
                        'img/jk/orenburg/16.jpeg',
                        'img/jk/orenburg/17.jpeg',
                        'img/jk/orenburg/18.jpeg',
                        'img/jk/orenburg/19.jpeg',
                        'img/jk/orenburg/20.jpeg',
                        'img/jk/orenburg/21.jpeg',
                        'img/jk/orenburg/22.jpeg',
                        'img/jk/orenburg/23.jpeg',
                        'img/jk/orenburg/24.jpeg',

                    ];

                    ?>
                    <div class="jk_gallari ">
                        <?php
                        foreach ($mass as $i => $key) {
                            echo '<img onclick="Im({img:`' . $key . '`,count:' . $i . '})" class="jk_img" src="' . $key . '" alt="orenburg">';
                        }
                        ;
                        ?>
                    </div>



                </div>

            </div>

        </div>
        </div>
    </section>
<?php endif ?>

<?php if ($pagesNavigation[2] == "zhk_burevestnik"): ?>
    <?php
    $title = 'ЖК Буревестник';



    ?>
    <section class="jk">
        <div class="container">
            <h2>
                <?= $title ?>
            </h2>
            <div class="jk_body">
                <div class="jk_age">
                    <p class="jk_item age t14 active">
                        2025
                    </p>
                    <p class="jk_item age t14">
                        2024
                    </p>
                </div>
                <div class="jk_age_box active">
                    <div class="jk_month">
                        <p class="jk_item month t14 active">
                            Август
                        </p>
                        <p class="jk_item month t14">
                            Июль
                        </p>
                        <p class="jk_item month t14">
                            Июнь
                        </p>
                        <p class="jk_item month t14">
                            Май
                        </p>
                        <p class="jk_item month t14 ">
                            Апрель
                        </p>
                        <p class="jk_item month t14 ">
                            Март
                        </p>
                        <p class="jk_item month t14">
                            Февраль
                        </p>
                        <p class="jk_item month t14 ">
                            Январь
                        </p>
                    </div>
                    <?php
                    $mass = [
                        'img/jk/gorkogo13/250825/1.jpeg',
                        'img/jk/gorkogo13/250825/2.jpeg',
                        'img/jk/gorkogo13/250825/3.jpeg',
                        'img/jk/gorkogo13/250825/4.jpeg',
                        'img/jk/gorkogo13/250825/5.jpeg',
                        'img/jk/gorkogo13/250825/6.jpeg',
                        'img/jk/gorkogo13/250825/7.jpeg',
                        'img/jk/gorkogo13/180825/1.jpg',
                        'img/jk/gorkogo13/180825/2.jpg',
                        'img/jk/gorkogo13/180825/3.jpg'
                    ];
                    ?>
                    <div class="jk_gallari active">
                        <?php
                        foreach ($mass as $i => $key) {
                            echo '<img onclick="Im({img:`' . $key . '`,count:' . $i . '})" class="jk_img" src="' . $key . '" alt="gorkogo-1">';
                        }
                        ;
                        ?>
                    </div>

                    <?php
                    $mass = [
                        'img/jk/gorkogo13/030725/1.jpeg',
                        'img/jk/gorkogo13/030725/2.jpeg',
                        'img/jk/gorkogo13/030725/3.jpeg',
                        'img/jk/gorkogo13/030725/4.jpeg',
                        'img/jk/gorkogo13/030725/5.jpeg',
                        'img/jk/gorkogo13/030725/6.jpeg',
                        'img/jk/gorkogo13/030725/7.jpeg'
                    ];
                    ?>
                    <div class="jk_gallari">
                        <?php
                        foreach ($mass as $i => $key) {
                            echo '<img onclick="Im({img:`' . $key . '`,count:' . $i . '})" class="jk_img" src="' . $key . '" alt="gorkogo-1">';
                        }
                        ;
                        ?>
                    </div>
                    <?php
                    $mass = [
                        'img/jk/gorkogo13/050625/1.jpeg',
                        'img/jk/gorkogo13/050625/2.jpeg',
                        'img/jk/gorkogo13/050625/3.jpeg',
                        'img/jk/gorkogo13/050625/4.jpeg',
                        'img/jk/gorkogo13/050625/5.jpeg'
                    ];
                    ?>
                    <div class="jk_gallari">
                        <?php
                        foreach ($mass as $i => $key) {
                            echo '<img onclick="Im({img:`' . $key . '`,count:' . $i . '})" class="jk_img" src="' . $key . '" alt="gorkogo-1">';
                        }
                        ;
                        ?>
                    </div>
                    <?php
                    $mass = [
                        'img/jk/gorkogo/13.05/1.jpeg',
                        'img/jk/gorkogo/13.05/2.jpeg',
                        'img/jk/gorkogo/13.05/3.jpeg',
                        'img/jk/gorkogo/13.05/4.jpeg',
                        'img/jk/gorkogo/13.05/5.jpeg'
                    ];
                    ?>
                    <div class="jk_gallari">
                        <?php
                        foreach ($mass as $i => $key) {
                            echo '<img onclick="Im({img:`' . $key . '`,count:' . $i . '})" class="jk_img" src="' . $key . '" alt="gorkogo-1">';
                        }
                        ;
                        ?>
                    </div>

                </div>
                <?php
                $mass = [
                    'img/jk/gorkogo13/040325/1.jpeg',
                    'img/jk/gorkogo13/040325/2.jpeg',
                    'img/jk/gorkogo13/040325/3.jpeg',
                    'img/jk/gorkogo13/040325/4.jpeg',
                    'img/jk/gorkogo13/040325/5.jpeg',
                    'img/jk/gorkogo13/040325/6.jpeg',
                    'img/jk/gorkogo13/040325/7.jpeg',
                ];
                ?>
                <div class="jk_gallari ">
                    <?php
                    foreach ($mass as $i => $key) {
                        echo '<img onclick="Im({img:`' . $key . '`,count:' . $i . '})" class="jk_img" src="' . $key . '" alt="gorkogo-1">';
                    }
                    ;
                    ?>
                </div>
                <?php
                $mass = [
                    'img/jk/gorkogo13/030225/1 (1).webp',
                    'img/jk/gorkogo13/030225/1 (2).webp',
                    'img/jk/gorkogo13/030225/1 (3).webp',
                    'img/jk/gorkogo13/030225/1 (4).webp',
                    'img/jk/gorkogo13/030225/1 (5).webp',
                    'img/jk/gorkogo13/030225/1 (6).webp',
                    'img/jk/gorkogo13/030225/1 (7).webp',
                    'img/jk/gorkogo13/030225/1 (8).webp',
                ];
                ?>
                <div class="jk_gallari">
                    <?php
                    foreach ($mass as $i => $key) {
                        echo '<img onclick="Im({img:`' . $key . '`,count:' . $i . '})" class="jk_img" src="' . $key . '" alt="gorkogo-1">';
                    }
                    ;
                    ?>
                </div>
                <?php
                $mass = [
                    'img/jk/gorkogo13/6.jpg',
                    'img/jk/gorkogo13/7.jpg',
                ];
                ?>
                <div class="jk_gallari ">
                    <?php
                    foreach ($mass as $i => $key) {
                        echo '<img onclick="Im({img:`' . $key . '`,count:' . $i . '})" class="jk_img" src="' . $key . '" alt="gorkogo-1">';
                    }
                    ;
                    ?>
                </div>

            </div>
            <div class="jk_age_box ">
                <div class="jk_month">

                    <p class="jk_item month t14">
                        Декабрь
                    </p>
                </div>
                <?php
                $mass = [
                    'img/jk/gorkogo13/1.webp',
                    'img/jk/gorkogo13/2.webp',
                    'img/jk/gorkogo13/3.webp',
                    'img/jk/gorkogo13/4.webp',
                    'img/jk/gorkogo13/5.webp',
                ];

                ?>
                <div class="jk_gallari ">
                    <?php
                    foreach ($mass as $i => $key) {
                        echo '<img onclick="Im({img:`' . $key . '`,count:' . $i . '})" class="jk_img" src="' . $key . '" alt="gorkogo-1">';
                    }
                    ;
                    ?>
                </div>
            </div>
        </div>
    </section>
<?php endif ?>
<div class="newsPre_popup">
    <div class="container">
        <div class="newsPre_popup_swiper left">&larr;</div>
        <div class="newsPre_popup_img">
            <img src="" alt="">
        </div>
        <div class="newsPre_popup_swiper right">&rarr;</div>
        <div class="close-container slideExit ">
            <div class="leftright"></div>
            <div class="rightleft"></div>
            <label class="close">Закрыть</label>
        </div>
    </div>

</div>


<script defer src="js/jk.js"></script>