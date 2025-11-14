<?php

// получаем URL страницы, в зависимости от неё будет определятся вывод контента
$pagesNavigation = explode("/", $_SERVER['REQUEST_URI']);

?>

<style>
.objekts-chess_ch {
    position: sticky;
    top: -20px;
    height: min-content;

}

@media only screen and (max-width: 1029px) {
    .objekts-chess_ch {
        position: static;
        top: -20px;
        height: min-content;

    }
}
</style>

<section class="objekts">
    <?php

    /**
     * Функция для отображения контента в зависимости от условий
     */
    function displayContent($pagesNavigation)
    {
        if (hasSecondSegmentButNotThird($pagesNavigation)):
            displaySecondSegmentContent($pagesNavigation);
        elseif (hasSecondAndThirdSegments($pagesNavigation)):
            displaySecondAndThirdSegmentContent($pagesNavigation);
        elseif (hasOnlyObjektsSegment($pagesNavigation)):
            displayObjektsContent();
        else:
            displayDefaultContent();
        endif;
    }

    /**
     * Проверяет, есть ли второй сегмент, но нет третьего
     */
    function hasSecondSegmentButNotThird($pagesNavigation)
    {
        return isset($pagesNavigation[2]) && !empty($pagesNavigation[2]) &&
            (!isset($pagesNavigation[3]) || empty($pagesNavigation[3]));
    }

    /**
     * Проверяет, есть ли второй и третий сегменты
     */
    function hasSecondAndThirdSegments($pagesNavigation)
    {
        return isset($pagesNavigation[2]) && !empty($pagesNavigation[2]) && isset($pagesNavigation[3]) && !empty($pagesNavigation[3]);
    }

    /**
     * Проверяет, есть ли только сегмент 'objekts'
     */
    function hasOnlyObjektsSegment($pagesNavigation)
    {
        return isset($pagesNavigation[1]) && $pagesNavigation[1] === 'objekts';
    }

    /**
     * Отображает контент для второго сегмента
     */
    function displaySecondSegmentContent($pagesNavigation)
    {
        require_once CLASSES . "DataBase.php";
        $DB = new DataBase();

        require_once PAGES . "jkList.php";

    }

    /**
     * Отображает контент для  третьего сегментов
     */
    function displaySecondAndThirdSegmentContent($pagesNavigation)
    {
        require_once CLASSES . "Chess.php";
        require_once CLASSES . "DataBase.php";
        require_once CLASSES . "Info.php";
        $DB = new DataBase();
        $INF = new Info($DB);
        $chess = new Chess($DB);
        // получаем список всех ЖК
        $jkList = $chess->listJk();
        // получаем список всех домов, в зависимости от выбранного ЖК
        // debug($pagesNavigation);
        if ($pagesNavigation[3]) {
            $homeList = $chess->listHome($pagesNavigation[3]);

        }
        // получаем список всех квартир, в зависимости от выбранного Дома
    
        if ($pagesNavigation[3]) {
            if (strpos($pagesNavigation[3], "?")) {
                $pagesNavigation[3] = substr($pagesNavigation[3], 0, strlen($pagesNavigation[3]) - 1);
            }
            $productList = $chess->listProduct($pagesNavigation[4]);
            $home = $chess->itsHome($pagesNavigation[4]);

            $gallari = $chess->listPlanir($home["id"]);
        }
        $entranceRow = $home['quantity_entrance'];
        $JK = $INF->FromWhat("catalog_category_list", $pagesNavigation[3]);

        $DISTR = $INF->FromWhat("catalog_category_list", $pagesNavigation[2]);
        //         debug($DISTR);
    
        echo '<script>
        document.title = "Наши объекты | ' . $JK['name'] . ' | ' . $home['street'] . " " . $home['number'] . '";
        document.querySelector(`meta[name="description"]`).setAttribute("content", "Наши объекты | ' . $JK['name'] . ' | ' . $home['street'] . " " . $home['number'] . '");
        </script>';
        ?>
    <?php if (isset($pagesNavigation)): ?>
    <div class="container breadcrumb flex">
        <a href="/" class="breadcrumb-item t16">
            Главная
        </a>
        <a href="/objekts/" class="breadcrumb-item t16">
            Наши объекты
        </a>
        <a href="/objekts/<?= $DISTR['translit'] ?>" class="breadcrumb-item t16">
            <?= $DISTR['name'] ?>
        </a>
        <a href="" class="breadcrumb-item active t16">
            <?= $JK['name'] ?>
        </a>
    </div>

    <?php endif ?>
    <div class="container">
        <h1>
            <?= $JK['name'] ?>
        </h1>
        <h3 class="h3">
            <?= $home['street'] . " " . $home['number'] ?>
        </h3>
        <div class="objekts_content">
            <?php if (isset($hidden)): ?>
            <div class="objekts_content-list">
                <!-- вывод списока ЖК -->
                <a href="/objekts/zhk_sovremennik" data-id="5"
                    class="objekts_content-list_item tab_jk <?= $pagesNavigation[3] == "zhk_sovremennik" ? 'active' : '' ?>">
                    <div class="tab_jk_local-boxI">
                        <img class="tab_jk_local-boxI_feise"
                            src="img/objects/<?= "zhk_sovremennik" == $pagesNavigation[3] ? "zhk_sovremennik" : "zhk_sovremennik" . '-bw' ?>.png"
                            alt="">
                        <img class="tab_jk_local-boxI_bw"
                            src="img/objects/<?= "zhk_sovremennik" != $pagesNavigation[3] ? "zhk_sovremennik" : "zhk_sovremennik" . '-bw' ?>.png"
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
                <a href="/objekts/zhk_na_lokomotivnoy" data-id="6"
                    class="objekts_content-list_item tab_jk <?= $pagesNavigation[3] == "zhk_na_lokomotivnoy" ? 'active' : '' ?>">
                    <div class="tab_jk_local-boxI">
                        <img class="tab_jk_local-boxI_feise"
                            src="img/objects/<?= "zhk_na_lokomotivnoy" == $pagesNavigation[3] ? "zhk_na_lokomotivnoy" : "zhk_na_lokomotivnoy" . '-bw' ?>.png"
                            alt="">
                        <img class="tab_jk_local-boxI_bw"
                            src="img/objects/<?= "zhk_na_lokomotivnoy" != $pagesNavigation[3] ? "zhk_na_lokomotivnoy" : "zhk_na_lokomotivnoy" . '-bw' ?>.png"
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
                <a href="/objekts/zhk_na_polbina" data-id="7"
                    class="objekts_content-list_item tab_jk <?= $pagesNavigation[3] == "zhk_na_polbina" ? 'active' : '' ?>">
                    <div class="tab_jk_local-boxI">
                        <img class="tab_jk_local-boxI_feise"
                            src="img/objects/<?= "zhk_na_polbina" == $pagesNavigation[3] ? "zhk_na_polbina" : "zhk_na_polbina" . '-bw' ?>.png"
                            alt="">
                        <img class="tab_jk_local-boxI_bw"
                            src="img/objects/<?= "zhk_na_polbina" != $pagesNavigation[3] ? "zhk_na_polbina" : "zhk_na_polbina" . '-bw' ?>.png"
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

                <a href="/objekts/zhk_na_gorkogo" data-id="8"
                    class="objekts_content-list_item tab_jk <?= $pagesNavigation[3] == "zhk_na_gorkogo" ? 'active' : '' ?>">
                    <div class="tab_jk_local-boxI">
                        <img class="tab_jk_local-boxI_feise"
                            src="img/objects/<?= "zhk_na_gorkogo" == $pagesNavigation[3] ? "zhk_na_gorkogo" : "zhk_na_gorkogo" . '-bw' ?>.png"
                            alt="">
                        <img class="tab_jk_local-boxI_bw"
                            src="img/objects/<?= "zhk_na_gorkogo" != $pagesNavigation[3] ? "zhk_na_gorkogo" : "zhk_na_gorkogo" . '-bw' ?>.png"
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
                <a href="/objekts/zhk_burevestnik" data-id="10"
                    class="objekts_content-list_item tab_jk <?= $pagesNavigation[3] == "zhk_burevestnik" ? 'active' : '' ?>">
                    <div class="tab_jk_local-boxI">
                        <img class="tab_jk_local-boxI_feise"
                            src="img/objects/<?= "zhk_burevestnik" == $pagesNavigation[3] ? "zhk_burevestnik" : "zhk_burevestnik" . '-bw' ?>.png"
                            alt="">
                        <img class="tab_jk_local-boxI_bw"
                            src="img/objects/<?= "zhk_burevestnik" != $pagesNavigation[3] ? "zhk_burevestnik" : "zhk_burevestnik" . '-bw' ?>.png"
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

                <a href="/objekts/zhk_na_orenburgskoy" data-id="9"
                    class="objekts_content-list_item tab_jk <?= $pagesNavigation[3] == "zhk_na_orenburgskoy" ? 'active' : '' ?>">
                    <div class="tab_jk_local-boxI">
                        <img class="tab_jk_local-boxI_feise"
                            src="img/objects/<?= "zhk_na_orenburgskoy" == $pagesNavigation[3] ? "zhk_na_orenburgskoy" : "zhk_na_orenburgskoy" . '-bw' ?>.png"
                            alt="">
                        <img class="tab_jk_local-boxI_bw"
                            src="img/objects/<?= "zhk_na_orenburgskoy" != $pagesNavigation[3] ? "zhk_na_orenburgskoy" : "zhk_na_orenburgskoy" . '-bw' ?>.png"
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

            </div>
            <?php endif ?>


            <!-- вывод списка (шахматки) квартир и информации -->
            <div class="objekts-chess <?= $pagesNavigation[4] == 'ul_orenburgskaya' ? 'bigChees' : '' ?>">

                <div class="objekts-chess_ch">
                    <!-- вывод списока домов, в зависимости от выбранного ЖК -->
                    <?php

                        if (!$pagesNavigation[3]) {

                            $new_url = MAIN_PAGES . 'objekts/' . $pagesNavigation[2] . '/' . $homeList[0]["translit"];
                            // debug($new_url );
                            // console.log(`'.$new_url.'`);
                            echo '
                                <script>
                                
                                window.location.href=`' . $new_url . '`;
                                </script>
                                ';


                        }

                        ?>

                    <div class="objekts_content-list_home">
                        <?php foreach ($homeList as $key): ?>
                        <a href="/objekts/<?= $pagesNavigation[2] ?>/<?= $pagesNavigation[3] ?>/<?= $key["translit"] ?>"
                            class="objekts_content-list_home_item <?= $key["translit"] == $pagesNavigation[4] ? "t14 active" : '' ?>">
                            <?= $key["street"] ?>, <?= $key["number"] ?>
                        </a>

                        <?php endforeach ?>
                    </div>
                    <?php if ($pagesNavigation[3]): ?>
                    <div class="conteinGrid">
                        <div class="objekts_content-opis">
                            <div class="objekts_content-opis_item">
                                <div class="type-93">

                                </div>
                                <div class="objekts-chess_grid__items_product ">
                                    Доступно для покупки
                                </div>
                            </div>
                            <div class="objekts_content-opis_item">
                                <div class="type-94">

                                </div>
                                <div class="objekts-chess_grid__items_product ">
                                    Продано
                                </div>
                            </div>
                            <div class="objekts_content-opis_item">
                                <div class="type-111">

                                </div>
                                <div class="objekts-chess_grid__items_product ">
                                    Забронировано
                                </div>
                            </div>
                            <div class="objekts_content-opis_item">
                                <div class="type-9350">

                                </div>
                                <div class="objekts-chess_grid__items_product ">
                                    С ремонтом
                                </div>
                            </div>
                        </div>
                        <div class="objekts-chess_grid">
                            <?php $entranceRow ?>

                            <?php if ($entranceRow != NULL): ?>
                            <div class="podezdList">
                                <?php for ($i = 1; $i <= $entranceRow; $i++): ?>
                                <div class="podezdInfo">
                                    Подъезд №<?= $i ?>
                                </div>
                                <?php endfor ?>
                            </div>
                            <?php endif ?>
                            <?php foreach ($productList as $k => $v): ?>

                            <div class="objekts-chess_grid__item_etage">
                                <div class="objekts-chess_grid__item">
                                    <?php if (strpos($v[0]["etazh"], "-")): ?>
                                    <?php
                                                    $rt = explode("-", $v[0]["etazh"]);
                                                    ?>
                                    Этаж: <?= $rt[1] ?>
                                    <br><br>
                                    Этаж: <?= $rt[0] ?>

                                    <?php else: ?>
                                    Этаж: <?= $v[0]["etazh"] ?>

                                    <?php endif ?>
                                </div>
                                <?php
                                            //                                            debug($productList);
                                            $classPodezd = "";
                                            $podezd = 1;
                                            ?>

                                <div class="objekts-chess_grid__items">
                                    <?php foreach ($v as $key): ?>
                                    <?php
                                                    if ($entranceRow != NULL and $key['entrance'] != NULL and $podezd != $key['entrance']) {
                                                        $classPodezd = "newPodezd";
                                                        $podezd = $key['entrance'];
                                                    }
                                                    ?>
                                    <?php if (strpos($key["etazh"], "-")): ?>
                                    <a href="/katalog/<?= $key["count_room"]["translit"] ?>/<?= $key["id"] ?>"
                                        class="objekts-chess_grid__items_product dable type-<?= $key["status_kvartir"] ?>">
                                        <?= $key["count_room"]["title"] ?>
                                        <div class="infotable">
                                            <div class="infotable_header flex_center">
                                                <p class="t14">
                                                    Квартира: <?= $key["name"] ?>
                                                </p>
                                            </div>
                                            <div class="infotable_body flex_center">
                                                <div class="infotable_body_img">

                                                    <img loading="lazy"
                                                        src="https://madmin.agatech.ru/img/shema/<?= $key['gallari'] ?>"
                                                        alt="">

                                                </div>
                                                <div class="infotable_body_content flex_center">
                                                    <p class="t14">
                                                        <?= $key["count_room"]["name"] ?>
                                                    </p>
                                                    <p class="t14">
                                                        Площадь:<?= $key["square"] ?>m2
                                                    </p>
                                                    <p class="t14">
                                                        Этаж:<?= $key["etazh"] ?>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>

                                    </a>
                                    <?php else: ?>
                                    <a href="/katalog/<?= $key["count_room"]["translit"] ?>/<?= $key["id"] ?>"
                                        class="objekts-chess_grid__items_product type-<?= $key["status_kvartir"] ?>  <?= $classPodezd ?>">
                                        <?= $key["count_room"]["name"] ?>
                                        <div class="infotable">
                                            <div class="infotable_header flex_center">
                                                <p class="t14">
                                                    Квартира: <?= $key["name"] ?>
                                                </p>
                                            </div>
                                            <div class="infotable_body flex_center">
                                                <div class="infotable_body_img">

                                                    <img loading="lazy"
                                                        src="https://madmin.agatech.ru/img/shema/<?= $key['gallari'] ?>"
                                                        alt="">

                                                </div>
                                                <div class="infotable_body_content flex_center">
                                                    <p class="t14">
                                                        <?= $key["count_room"]["name_zakaz"] ?>
                                                    </p>
                                                    <p class="t14">
                                                        Площадь:<?= $key["square"] ?>m2
                                                    </p>
                                                    <p class="t14">
                                                        Этаж:<?= $key["etazh"] ?>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>

                                    </a>
                                    <?php endif ?>
                                    <?php
                                                    $classPodezd = "";
                                                    ?>
                                    <?php endforeach ?>
                                </div>

                                <div class="objekts-chess_grid__item">
                                    <?php if (strpos($v[0]["etazh"], "-")): ?>
                                    <?php
                                                    $rt = explode("-", $v[0]["etazh"]);
                                                    ?>
                                    Этаж: <?= $rt[1] ?>
                                    <br><br>
                                    Этаж: <?= $rt[0] ?>

                                    <?php else: ?>
                                    Этаж: <?= $v[0]["etazh"] ?>

                                    <?php endif ?>
                                </div>
                            </div>
                            <?php endforeach ?>

                        </div>
                    </div>
                    <?php else: ?>

                    <?php endif ?>
                    <?php if ($pagesNavigation[3]): ?>
                    <div class="objekts-chess_content_planir">
                        <h3>
                            Планировка этажей
                        </h3>
                        <div class="objekts-chess_content_planir_box">
                            <?php
                                    for ($i = 0; $i < count($gallari); $i++) {
                                        echo '<img data-popupimg="orenb" src="https://madmin.agatech.ru/img/planirovka_etage/' . $gallari[$i]["files"]->gallery . '"/>';

                                    }
                                    ?>
                        </div>
                    </div>
                    <?php endif ?>


                </div>
                <div class="objekts-chess_content">
                    <!-- Иноформация о Доме -->
                    <div class="newsPre_popup objects">
                        <div class="container">
                            <div class="newsPre_popup_swiper left objects">&larr;</div>
                            <div class="newsPre_popup_img objects">
                                <img src="" alt="">
                            </div>
                            <div class="newsPre_popup_swiper right objects">&rarr;</div>
                        </div>
                    </div>

                    <?php if ($pagesNavigation[4] == "prospekt_gaya_35"): ?>
                    <?php
                            $house_views = [
                                "img/objects/house_views/Современник 1.webp",
                                "img/objects/house_views/Современник 2.webp",
                                "img/objects/house_views/Современник 3.webp",
                                "img/objects/house_views/Современник 4.webp",
                                "img/objects/house_views/Современник 5.webp",
                            ];
                            $house_viewsId = 'sovr';
                            require BLOC . 'sliderObjekts.php';
                            ?>
                    <div class="objekts-chess_content_textHome">
                        <div class="objekts-chess_content_slider">
                            <?php
                                    $countsis = 10;
                                    ?>
                            <div class="objekts-chess_content_slider_arrow left">
                            </div>
                            <div class="objekts-chess_content_slider_box">
                                <?php for ($i = 1; $i <= $countsis; $i++): ?>
                                <img loading="lazy" class="item" data-popupimg="prospekt_gaya_35Rem"
                                    src="img/nashProekt/gallari/<?= $pagesNavigation[4] ?>/<?= $i ?>.webp" alt="">
                                <?php endfor ?>
                            </div>
                            <div class="objekts-chess_content_slider_arrow right">
                            </div>
                        </div>
                        <h2>
                            ЖК Современник - открывает свои двери для вас!
                        </h2>
                        <p class=t14>

                            Просторные и светлые квартиры на проспекте Гая 35 с шикарным видом из окна, в том
                            числе обзор на р. Волга. ждут своих новых обитателей. Здесь вы сможете насладиться
                            комфортом
                            и уютом, настоящим домашним теплом.
                            <br> <br>
                            Конструктив 22-х и 9-и этажного домов соответственно – это монолитный каркас
                            выполненный из
                            бетона производства ОП ООО СЗ «Магма Симбирск», ограждающая конструкция стены
                            выполнена из
                            энергоэффективный поризованный керамоблок 10,7 NF и облицовочный слой выполненный из
                            полуторного кирпича 1,4 NF цвета: белый топаз, флешь и флешь графит. Межкомнатные
                            перегородки из паз гребневых плит (ПГП) толщиною 80мм. Стены оштукатурены гипсовой
                            штукатуркой «Eco Plaster». При выполнении благоустройства на тротуарах применялась
                            клинкерная брусчатка по сыпучим сухим смесям на цементной основе, бордюры и
                            поребрики, все
                            перечисленные выше материалы произведены из материалов группы компании «МАГМА».
                            <br><br>
                            В домах автономное отопление, есть квартиры с ремонтом под ключ, который в себя
                            включает:
                            натяжные потолки, обои, плинтуса, межкомнатные двери и сан узел под «ключ».
                            <br><br>
                            Также есть возможность приобрести квартиру в предчистовой отделке, это настоящая
                            палочка-выручалочка для будущих новоселов. <br><br>
                            Предчистовая отделка включает в себя практически все виды «грязных» работ – стяжка
                            пола,
                            штукатурка, шпатлевка, устройство оконных конструкций и откосов.<br><br>
                            Владельцу остается выбрать отделку по своему вкусу и наклеить обои, уложить плитку и
                            напольное покрытие.
                            <br> <br>
                            Очень удобно и не так затратно, как ремонт полностью.Ведь стоимость предчистовой
                            отделки
                            можно включить в ипотечный договор, как в прочем и готовый ремонт «под ключ» тоже
                            можно
                            включить в ипотеку.
                            <br> <br>
                            Вся инфраструктура в шаговой доступности.
                            <br> <br>
                            Введен в эксплуатацию в IV квартале 2023 года.

                        </p>
                        <div class="button_box">
                            <button data-them="Страница Обьекты: ЖК Современник Гая 35" class="button fosActive">
                                Записаться на консультацию
                            </button>
                        </div>
                        <div>
                            <!-- <h3>
                                        Дизайн-проект квартир с ремонтом <br> <span class="t14">в ЖК Современник Гая 35 </span>
                                    </h3> -->

                            <div class="objekts-chess_content_planir_box  remBox">

                                <?php for ($i = 1; $i <= 12; $i++): ?>
                                <img data-popupimg='rem' loading="lazy" class="item rem"
                                    src="img/nashProekt/gallari/ploschad_gorkogo_9/remont/<?= $i ?>.png" alt="">
                                <?php endfor ?>


                            </div>
                            <button class="button remactive">
                                Показать ещё
                            </button>
                        </div>
                    </div>

                    <?php endif ?>
                    <?php if ($pagesNavigation[4] == "prospekt_gaya_33"): ?>
                    <?php
                            $house_views = [
                                "img/objects/house_views/Современник 1.webp",
                                "img/objects/house_views/Современник 2.webp",
                                "img/objects/house_views/Современник 3.webp",
                                "img/objects/house_views/Современник 4.webp",
                                "img/objects/house_views/Современник 5.webp",
                            ];
                            $house_viewsId = 'sovr';
                            require BLOC . 'sliderObjekts.php';
                            ?>
                    <div class="objekts-chess_content_textHome">
                        <div class="objekts-chess_content_slider">
                            <?php
                                    $countsis = 9;
                                    ?>
                            <div class="objekts-chess_content_slider_arrow left">
                            </div>
                            <div class="objekts-chess_content_slider_box">
                                <?php for ($i = 1; $i <= $countsis; $i++): ?>
                                <img loading="lazy" class="item" data-popupimg="prospekt_gaya_33Rem"
                                    src="img/nashProekt/gallari/<?= $pagesNavigation[4] ?>/<?= $i ?>.webp" alt="">
                                <?php endfor ?>
                            </div>
                            <div class="objekts-chess_content_slider_arrow right">
                            </div>
                        </div>
                        <h2>
                            ЖК Современник - открывает свои двери для вас! 
                        </h2>
                        <p class=t14>

                            Просторные и светлые квартиры проспекте Гая 33 с шикарным видом из окна, в том
                            числе обзор на р. Волга. ждут своих новых обитателей. Здесь вы сможете насладиться
                            комфортом
                            и уютом, настоящим домашним теплом.
                            <br> <br>
                            Конструктив 22-х и 9-и этажного домов соответственно – это монолитный каркас
                            выполненный из
                            бетона производства ОП ООО СЗ «Магма Симбирск», ограждающая конструкция стены
                            выполнена из
                            энергоэффективный поризованный керамоблок 10,7 NF и облицовочный слой выполненный из
                            полуторного кирпича 1,4 NF цвета: белый топаз, флешь и флешь графит. Межкомнатные
                            перегородки из паз гребневых плит (ПГП) толщиною 80мм. Стены оштукатурены гипсовой
                            штукатуркой «Eco Plaster». При выполнении благоустройства на тротуарах применялась
                            клинкерная брусчатка по сыпучим сухим смесям на цементной основе, бордюры и
                            поребрики, все
                            перечисленные выше материалы произведены из материалов группы компании «МАГМА».
                            <br><br>
                            В домах автономное отопление, есть квартиры с ремонтом под ключ, который в себя
                            включает:
                            натяжные потолки, обои, плинтуса, межкомнатные двери и сан узел под «ключ».
                            <br><br>
                            Также есть возможность приобрести квартиру в предчистовой отделке, это настоящая
                            палочка-выручалочка для будущих новоселов. <br><br>
                            Предчистовая отделка включает в себя практически все виды «грязных» работ – стяжка
                            пола,
                            штукатурка, шпатлевка, устройство оконных конструкций и откосов.<br><br>
                            Владельцу остается выбрать отделку по своему вкусу и наклеить обои, уложить плитку и
                            напольное покрытие.
                            <br> <br>
                            Очень удобно и не так затратно, как ремонт полностью.Ведь стоимость предчистовой
                            отделки
                            можно включить в ипотечный договор, как в прочем и готовый ремонт «под ключ» тоже
                            можно
                            включить в ипотеку.
                            <br> <br>
                            Вся инфраструктура в шаговой доступности.
                            <br> <br>
                            Введены в эксплуатацию в IV квартале 2023 года.

                        </p>
                        <div class="button_box">
                            <button data-them="Страница Обьекты: ЖК Современник Гая 33" class="button fosActive">
                                Записаться на консультацию
                            </button>
                        </div>
                        <div class="objekts_design">
                            <!-- <h3>
                                        Дизайн-проект квартир с ремонтом (кв. 152, 160) <br><span class="t14"> в ЖК Современник
                                            Гая 33 </span>
                                    </h3> -->

                            <div class="objekts-chess_content_planir_box  remBox">
                                <?php for ($i = 1; $i <= 13; $i++): ?>
                                <img loading="lazy" class="item rem" data-popupimg="rem33"
                                    src="img/nashProekt/gallari/ploschad_gorkogo_9/remont/1 (<?= $i ?>).webp" alt="">
                                <?php endfor ?>
                            </div>
                            <button class=" but_objekts remactive">
                                Показать ещё варианты
                            </button>
                        </div>
                    </div>


                    <?php endif ?>
                    <?php if ($pagesNavigation[4] == "ulica_lokomotivnaya_83"): ?>
                    <?php
                            $house_views = [
                                "img/objects/house_views/Локомотивная 1.webp",
                                "img/objects/house_views/Локомотивная 2.webp",
                                "img/objects/house_views/Локомотивная 3.webp",
                                "img/objects/house_views/Локомотивная 4.webp",
                                "img/objects/house_views/Локомотивная 5.webp",
                            ];
                            $house_viewsId = 'lokomotiv';
                            require BLOC . 'sliderObjekts.php';
                            ?>
                    <div class="objekts-chess_content_textHome">
                        <div class="objekts-chess_content_slider">
                            <?php
                                    $countsis = 8;
                                    ?>
                            <div class="objekts-chess_content_slider_arrow left">
                            </div>
                            <div class="objekts-chess_content_slider_box">
                                <?php for ($i = 1; $i <= $countsis; $i++): ?>
                                <img loading="lazy" class="item" data-popupimg="ulica_lokomotivnaya_83Rem"
                                    src="img/nashProekt/gallari/<?= $pagesNavigation[4] ?>/<?= $i ?>.webp" alt="">
                                <?php endfor ?>
                            </div>
                            <div class="objekts-chess_content_slider_arrow right">
                            </div>
                        </div>
                        <h2>
                            ЖК на Локомотивной – дом сдан, осталось всего 8 квартир, 5 из которых с готовым
                            ремонтом,
                            остальные в предчистовой отделке.

                        </h2>
                        <p class=t14>

                            Конструктив дома такой же, как на Гая 33,35. <br> <br>
                            Это прекрасная возможность приобрести комфортабельное жилье в удобном месте<br><br>
                            Преимущества: <br><br>
                            - Монолитно-кирпичный дом - гарантирует надежность и долговечность конструкции.<br>
                            - Автономное отопление - позволяет экономить на коммунальных платежах.<br>
                            - Удобное расположение - необходимая инфраструктура и удобная транспортная развязка
                            и
                            закрытый двор.<br>
                            <br><br>
                            Рядом: парк «Винновская Роща», школы, детские сады, магазины, аптеки и др. объекты,
                            обеспечивающие комфортное проживание.
                            <br><br>
                            Посмотрите на вид из окна в ЖК на Локомотивной и поймите, что наш город – это место,
                            где
                            сбываются мечты!<br><br>

                            А компания ООО СЗ «Магма Симбирск» помогает мечтам сбываться.
                            <br><br>
                            С нами вы получаете уникальные условия покупки:
                            <br><br>

                            -100% оплата - быстрый и безопасный вариант для тех, кто хочет сразу вступить в
                            права
                            собственности.<br>
                            -Ипотека - рассрочка платежей, которая позволяет вам с комфортом погасить кредит за
                            жилье,
                            как с ремонтом, так и в чистовой отделке.<br>
                            -Материнский капитал - государственная поддержка молодых семей в приобретении жилья.<br>
                            -IT-ипотека <br>
                            -Военная ипотека - специальные условия для военнослужащих и их семей.<br>
                            -Государственные субсидии - дополнительная помощь от государства при покупке
                            жилья.<br>
                            <br><br>
                            Одной из основных задач при проектировании комфортной среды в городе будущего
                            является
                            создание простой и понятной системы ориентирования. Именно поэтому мы уделяем
                            достаточное
                            внимание навигационной системе подъездов жилого комплекса.


                        </p>
                        <div class="button_box">
                            <button data-them="Страница Обьекты: ЖК на Локомотивной 83 " class="button fosActive">
                                Записаться на консультацию
                            </button>
                        </div>
                    </div>
                    <?php endif ?>
                    <?php if ($pagesNavigation[4] == "ulica_polbina"): ?>
                    <?php
                            $house_views = [
                                "img/objects/house_views/Полбина 1.webp",
                                "img/objects/house_views/Полбина 2.webp",
                                "img/objects/house_views/Полбина 3.webp",
                                "img/objects/house_views/Полбина 4.webp",
                                "img/objects/house_views/Полбина 5.webp",
                            ];
                            $house_viewsId = 'polbina';
                            require BLOC . 'sliderObjekts.php';
                            ?>
                    <div class="objekts-chess_content_textHome">
                        <div class="objekts-chess_content_slider">
                            <?php
                                    $countsis = 10;
                                    ?>
                            <div class="objekts-chess_content_slider_arrow left">
                            </div>
                            <div class="objekts-chess_content_slider_box">
                                <?php for ($i = 1; $i <= $countsis; $i++): ?>
                                <img loading="lazy" class="item" data-popupimg="ulica_polbinaRem"
                                    src="img/nashProekt/gallari/<?= $pagesNavigation[4] ?>/<?= $i ?>.webp" alt="">
                                <?php endfor ?>
                            </div>
                            <div class="objekts-chess_content_slider_arrow right">
                            </div>
                        </div>
                        <h2>
                            ЖК на Полбина, 21A - Дом СДАН!

                        </h2>
                        <p class=t14>

                            Многоквартирный 6 этажный жилой дом, расположен в самом центре ближнего Засвияжья на
                            улице
                            Полбина.
                            <br> <br>
                            Дом монолитно-кирпичный с поквартирным отоплением, закрытой придомовой территорией,
                            на
                            которой есть места для ваших автомобилей, а также предусмотрена безопасная детская
                            площадка
                            под навесом и с освещением.
                            <br><br>
                            На 5 и 6 этажах нашего дома есть двух уровневые квартиры со своей террасой, которая
                            отлично
                            подойдет для отдыха после трудового дня.
                            <br><br>
                            Что входит в предчистовую отделку квартир: стяжка пола, оштукатуренные стены, откосы
                            на
                            окнах, электропроводка до входной двери. То есть вся черновая работа уже выполнена.
                            <br><br>
                            Дом построен из строительных материалов собственного производства Группы компаний
                            «Магма»,
                            это говорит о гарантии качества материалов и самой постройки.
                            <br><br>
                            Входные группы и МОПы будут оформлены в современном стиле. Дом оснащен
                            видеонаблюдением по
                            периметру.
                            <br><br>
                            Достаточно развитая инфраструктура микрорайона обеспечит вас доступностью в
                            супермаркеты,
                            школы, детские сады и парк «Семья».
                            <br><br>
                            Звоните нам прямо сейчас и узнавайте подробности. Не откладывайте свою мечту на
                            потом!

                        </p>
                        <div class="button_box">
                            <button data-them="Страница Обьекты:  ЖК на Полбина, 21A" class="button fosActive">
                                Записаться на консультацию
                            </button>
                        </div>
                    </div>
                    <?php endif ?>
                    <?php if ($pagesNavigation[4] == "ploschad_gorkogo_9"): ?>
                    <?php
                            $house_views = [
                                "img/objects/house_views/Горького 1.webp",
                                "img/objects/house_views/Горького 2.webp",
                                "img/objects/house_views/Горького 3.webp",
                                "img/objects/house_views/Горького 4.webp",
                                "img/objects/house_views/Горького 5.webp",
                            ];
                            $house_viewsId = 'gorkogo_9';
                            require BLOC . 'sliderObjekts.php';
                            ?>
                    <div class="objekts-chess_content_textHome">
                        <div class="objekts-chess_content_slider">
                            <?php
                                    $countsis = 10;
                                    ?>
                            <div class="objekts-chess_content_slider_arrow left">
                            </div>
                            <div class="objekts-chess_content_slider_box">
                                <?php for ($i = 1; $i <= $countsis; $i++): ?>
                                <img class="item" loading="lazy" data-popupimg="ploschad_gorkogo_9Rem"
                                    src="img/nashProekt/gallari/<?= $pagesNavigation[4] ?>/<?= $i ?>.webp" alt="">
                                <?php endfor ?>
                            </div>
                            <div class="objekts-chess_content_slider_arrow right">
                            </div>
                        </div>
                        <h2>
                            ЖК на Горького, 9 – дом сдан

                        </h2>
                        <p class=t14>

                            Девятиэтажный кирпичный дом с двумя подъездами и удобными планировками. Рядом с
                            домом есть
                            вся необходимая инфраструктура: школы, детские сады, парк, сквер, супермаркеты и
                            остановки
                            общественного транспорта, а также детская поликлиника, до которой не надо ехать, а
                            можно
                            спокойно дойти за 3 минуты.
                            <br> <br>
                            Мы уверены, что все эти плюсы будут по достоинству оценены нашими покупателями.
                            <br><br>
                            Конструктив дома един с конструктивом Полбина 21А, за исключением монолитного пояса
                            и
                            фундамента. В Горького, 9 монолитный пояс через три этажа. Фундамент выполнен в виде
                            монолитной плиты из бетона производства ОП ООО СЗ «Магма Симбирск».

                            <br><br>

                        </p>
                        <div class="button_box">
                            <button data-them="Страница Обьекты: ЖК на Горького, 9" class="button fosActive">
                                Записаться на консультацию
                            </button>
                        </div>

                        <div>
                            <!-- <h3>
                                        Дизайн-проект квартир с ремонтом <br> в ЖК на Горького,9
                                    </h3> -->

                            <div class="objekts-chess_content_planir_box  remBox">

                                <?php for ($i = 1; $i <= 12; $i++): ?>
                                <img loading="lazy" class="item rem" data-popupimg="rem9"
                                    src="img/nashProekt/gallari/<?= $pagesNavigation[4] ?>/remont/<?= $i ?>.png" alt="">
                                <?php endfor ?>

                            </div>
                            <button class="button remactive">
                                Показать ещё
                            </button>
                        </div>
                    </div>
                    <?php endif ?>
                    <?php if ($pagesNavigation[4] == "ul_orenburgskaya"): ?>
                    <!-- <div class="objekts-chess_content_imgHome">
                        <img loading="lazy" src="https://madmin.agatech.ru/img/glavnoe_photo/<?= $home["id"] ?>.jpg"
                            alt="">
                    </div> -->
                    <?php
                            $house_views = [
                                "img/objects/orenburg/1.webp",
                                "img/objects/orenburg/2.webp",
                                "img/objects/orenburg/3.webp",
                                "img/objects/orenburg/4.webp",
                                "img/objects/orenburg/5.webp",
                                "img/objects/orenburg/6.webp",
                                "img/objects/orenburg/7.webp",
                                "img/objects/orenburg/8.webp",
                                "img/objects/orenburg/9.webp",
                                "img/objects/orenburg/10.webp",
                                "img/objects/orenburg/11.webp",
                                "img/objects/orenburg/12.webp",
                                "img/objects/orenburg/13.webp",
                            ];
                            $house_viewsId = '';
                            require BLOC . 'sliderObjekts.php';
                            ?>
                    <div class="objekts-chess_content_textHome">
                        <!-- <div class="objekts-chess_content_slider">
                                    <?php
                                    $countsis = 10;
                                    ?>
                                    <div class="objekts-chess_content_slider_arrow left">
                                    </div>
                                    <div class="objekts-chess_content_slider_box">
                                        <?php for ($i = 1; $i <= $countsis; $i++): ?>
                                            <img class="item" loading="lazy"
                                                 onclick="Imss({img:'img/nashProekt/gallari/<?= $pagesNavigation[4] ?>/<?= $i ?>.webp', count:<?= $i ?>})"
                                                 src="img/nashProekt/gallari/<?= $pagesNavigation[4] ?>/<?= $i ?>.webp"
                                                 alt="">
                                        <?php endfor ?>
                                    </div>
                                    <div class="objekts-chess_content_slider_arrow right">
                                    </div>
                                </div> -->
                        <h2>
                            ЖК на Оренбургской, 35 – великолепие леса рядом!

                        </h2>
                        <p class=t14>

                            ЖК на Оренбургской включает в себя два девятиэтажных кирпичных дома с автономным отоплением,
                            с тремя подъездами в каждом доме и удобными планировками.
                            Просторные и светлые квартиры в ЖК на Оренбургской с шикарным видом из окна на сосновый лес,
                            в том числе обзор на р. Волга, до которой всего 1300 метров, ждут своих новых обитателей.
                            Здесь вы сможете насладиться комфортом, уютом и настоящим домашним теплом.

                            <br> <br>
                            Есть квартиры с отделкой: натяжные потолки, обои, плинтуса, ламинат, межкомнатные двери и
                            сан узел под «ключ», включая санфаянс, а так же есть возможность приобрести квартиру в
                            предчистовой отделке, которая включает в себя
                            практически все виды «грязных» работ: сухая стяжка пола, штукатурка кирпичных стен,
                            шпатлевка, устройство оконных конструкций и откосов, электропроводка заведена в квартиру,
                            входная металлическая дверь.

                            <br><br>
                            Межкомнатные перегородки в квартирах из пазогребневых плит (ПГП) толщиною 80мм. При
                            выполнении благоустройства придомовой территории на тротуарах будет использоваться
                            клинкерная брусчатка по сыпучим сухим смесям на цементной основе, бордюры и поребрики, все
                            перечисленные выше материалы произведены из материалов группы компании «МАГМА».
                            <br><br>
                            Дизайнерская отделка мест общего пользования (МОП), двор без машин,
                            вся инфраструктура в шаговой доступности.

                            <br><br>

                        </p>
                        <div>
                            <h3>
                                Конструктив дома:
                            </h3>
                            <p class="t14">
                                Фундамент – монолитная плита, конструктивная система стеновая, стены 100% из
                                керамического кирпича, наружные стены теплая керамика с облицовочным кирпичом без
                                утеплителя. Материалы произведены в ООО «Магма Керамика». Толщина наружных стен 750 мм.
                                <br>
                                <br>
                                Плиты перекрытия и прочие железобетонные конструкции, которые так же используются при
                                строительстве наших объектов, производства ООО «Магма Симбирск».
                                <br>
                                <br>
                                <b>
                                    Сдача дома №1 запланирована на 3 квартал 2026 года.
                                </b>
                            </p>
                        </div>
                        <div class="button_box">
                            <button data-them="Страница Обьекты: ул. Оренбургская, 35 (д.1)" class="button fosActive">
                                Записаться на консультацию
                            </button>
                        </div>

                        <!-- <div>
                                    <h3>
                                        Дизайн-проект квартир с ремонтом <br> в ЖК на Горького,9
                                    </h3>

                                    <div class="objekts-chess_content_planir_box  remBox">

                                        <?php for ($i = 1; $i <= 12; $i++): ?>
                                            <img loading="lazy" class="item rem"
                                                onclick="ImssRem({img:'img/nashProekt/gallari/<?= $pagesNavigation[4] ?>/remont/<?= $i ?>.png', count:<?= $i ?>})"
                                                src="img/nashProekt/gallari/<?= $pagesNavigation[4] ?>/remont/<?= $i ?>.png" alt="">
                                        <?php endfor ?> -->

                        <!-- Слайдер для ремонта -->
                        <!-- <div class="newsPre_popup rem">
                                            <div class="container">
                                                <div class="newsPre_popup_swiper left rem">&larr;</div>
                                                <div class="newsPre_popup_img rem">
                                                    <img src="" alt="">
                                                </div>
                                                <div class="newsPre_popup_swiper right rem">&rarr;</div>

                                                <div class="close-container slideExit rem">
                                                    <div class="leftright"></div>
                                                    <div class="rightleft"></div>
                                                    <label class="close">Закрыть</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <button class="button remactive">
                                        Показать ещё
                                    </button>
                                </div> -->
                    </div>
                    <?php endif ?>
                    <?php if ($pagesNavigation[4] == "ploschad_gorkogo__"): ?>
                    <?php
                            $house_views = [
                                "img/objects/house_views/13.jpg",
                                "img/objects/house_views/13.1.jpg",
                                "img/objects/house_views/13.2.jpg",
                                "img/objects/house_views/13.3.jpg",
                            ];
                            $house_viewsId = 'ploschad_gorkogo_';
                            require BLOC . 'sliderObjekts.php';
                            ?>

                    <div class="objekts-chess_content_textHome">
                        <!-- <div class="objekts-chess_content_slider">
                                    <?php
                                    $countsis = 10;
                                    ?>
                                    <div class="objekts-chess_content_slider_arrow left">
                                    </div>
                                    <div class="objekts-chess_content_slider_box">
                                        <?php for ($i = 1; $i <= $countsis; $i++): ?>
                                            <img class="item" loading="lazy"
                                                 onclick="Imss({img:'img/nashProekt/gallari/<?= $pagesNavigation[4] ?>/<?= $i ?>.webp', count:<?= $i ?>})"
                                                 src="img/nashProekt/gallari/<?= $pagesNavigation[4] ?>/<?= $i ?>.webp"
                                                 alt="">
                                        <?php endfor ?>
                                    </div>
                                    <div class="objekts-chess_content_slider_arrow right">
                                    </div>
                                </div> -->
                        <h2 style="text-align: left;">
                            ЖК Буревестник, <br />пл. Горького д.13

                        </h2>
                        <p class=t14>

                            Девятиэтажный трех подъездный кирпичный дом с просторными и удобными планировками, а также с
                            автономным отоплением, что гораздо дешевле центрального отопления.
                            <br> <br>
                            Конструктив дома един с конструктивом дома на пл. Горького, д. 9, за исключением монолитного
                            пояса и
                            фундамента. Толщина наружных стен, которые выполнены из кирпича собственного производства,
                            составляет 750 мм, фундамент выполнен в виде монолитной плиты из бетона производства ОП ООО
                            СЗ
                            «Магма Симбирск».

                            <br><br>
                            На первом этаже дома будут расположены коммерческие помещения.

                            <br><br>
                            Мы уверены, что все эти плюсы будут по достоинству оценены нашими покупателями.
                            <br><br>
                            Ждем вас в нашем офисе продаж на ул. Луначарского, д. 23В или можете позвонить нам по
                            телефонам,
                            которые указаны в КОНТАКТАХ на нашем сайте.
                            <br> <br>
                            <b>Сдача дома запланирована на 3 квартал 2026 года.</b>
                        </p>

                        <div class="button_box">
                            <button data-them="Страница Обьекты: пл. Горького д.13" class="button fosActive">
                                Записаться на консультацию
                            </button>
                        </div>
                        <div>
                            <!-- <h3>
                                        Конструктив дома:
                                    </h3>
                                    <p class="t14">
                                        Фундамент – монолитная плита, конструктивная система стеновая, стены 100% из
                                        керамического кирпича, наружные стены теплая керамика с облицовочным кирпичом без
                                        утеплителя. Материалы произведены в ООО «Магма Керамика». Толщина наружных стен 750 мм.
                                        <br>
                                        <br>
                                        Плиты перекрытия и прочие железобетонные конструкции, которые так же используются при
                                        строительстве наших объектов, производства ООО «Магма Симбирск».
                                        <br>
                                        <br>
                                        <b>
                                            Сдача дома №1 запланирована на 3 квартал 2026 года.
                                        </b>
                                    </p>
                                </div>
                                <div class="button_box">
                                    <button data-them="Страница Обьекты: ул. Оренбургская, 35 (д.1)" class="button fosActive">
                                        Записаться на консультацию
                                    </button>
                                </div> -->

                            <!-- <div>
                                    <h3>
                                        Дизайн-проект квартир с ремонтом <br> в ЖК на Горького,9
                                    </h3>

                                    <div class="objekts-chess_content_planir_box  remBox">

                                        <?php for ($i = 1; $i <= 12; $i++): ?>
                                            <img loading="lazy" class="item rem"
                                                onclick="ImssRem({img:'img/nashProekt/gallari/<?= $pagesNavigation[4] ?>/remont/<?= $i ?>.png', count:<?= $i ?>})"
                                                src="img/nashProekt/gallari/<?= $pagesNavigation[4] ?>/remont/<?= $i ?>.png" alt="">
                                        <?php endfor ?> -->

                            <!-- Слайдер для ремонта -->
                            <!-- <div class="newsPre_popup rem">
                                            <div class="container">
                                                <div class="newsPre_popup_swiper left rem">&larr;</div>
                                                <div class="newsPre_popup_img rem">
                                                    <img src="" alt="">
                                                </div>
                                                <div class="newsPre_popup_swiper right rem">&rarr;</div>

                                                <div class="close-container slideExit rem">
                                                    <div class="leftright"></div>
                                                    <div class="rightleft"></div>
                                                    <label class="close">Закрыть</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <button class="button remactive">
                                        Показать ещё
                                    </button>
                                </div> -->
                        </div>
                        <?php endif ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
    }

    /**
     * Отображает контент для сегмента 'objekts'
     */
    function displayObjektsContent()
    {
        require_once CLASSES . "DataBase.php";
        $DB = new DataBase();
        $pagesNavigation = explode("/", $_SERVER['REQUEST_URI']);
        require_once BLOC . "nashProekt.php";

    }

    /**
     * Отображает контент по умолчанию
     */
    function displayDefaultContent()
    {
        ?>
    <div>
        <p>Контент по умолчанию, если ни одно из условий не выполнено.</p>
    </div>
    <?php
    }

    // Вызов функции для отображения контента
    displayContent($pagesNavigation);
    ?>


</section>
<?php

if (isset($pagesNavigation[2]) and $pagesNavigation[2] != 'zavolzhskiy_rayon1' and $pagesNavigation[2] != 'zasviyazhskiy_rayon1') {

    require_once BLOC . "turnkey.php";

} else {
    require_once BLOC . "turnkey_orenburg.php";
    // require_once BLOC . "fos_orenburg.php";
}
if (isset($pagesNavigation[4]) and $pagesNavigation[4] == 'ploschad_gorkogo_9') {
    require_once BLOC . "turnkey.php";
    require_once BLOC . "no_style.php";
}
if (isset($pagesNavigation[4]) and $pagesNavigation[4] == 'ulica_polbina') {
    require_once BLOC . "no_style.php";
}
?>
<?php require_once BLOC . "fosKontact.php"; ?>
<script defer src="<?= MAIN_PAGES ?>js/fos.js"></script>
<script defer src="js/objekts.js"></script>
<script>
// let slideExit = document.querySelector(".slideExit");
// slideExit.addEventListener("click", () => {
//     document.querySelector(".newsPre_popup").classList.remove("active");

// })
</script>