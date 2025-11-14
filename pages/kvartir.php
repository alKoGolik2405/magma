<?php
require_once CLASSES . "/Info.php";
require_once CLASSES . "/DataBase.php";
$DB = new DataBase;
$info = new Info($DB);

$listid = $info->List($pageInfo["info"]);
$homid = $listid["home_id"]['id'];
$query = "SELECT * FROM `catalog_galery_list` WHERE galery_type_id=8 AND product_list_id=$homid";
$planir = $DB->query($query);
$arq = [];
foreach ($planir as $key => $v) {
    $arq[$key] = $v;
    $arq[$key]["files"] = json_decode($v["files"]);
}
$planir = $arq;

// debug($listid);

// $pages["name"] = $listid["count_room"][0]."квартира".$listid["square"]."м2".$listid["home_id"]["street"] .", ". $listid["home_id"]["number"];
?>
<link rel="stylesheet" type="text/css" href="<?= MAIN_PAGES ?>css/style.css">

<section class="kvartir">
    <div class="container breadcrumb flex">
        <a href="/" class="breadcrumb-item t16">
            Главная
        </a>
        <a href="/objekts/" class="breadcrumb-item t16">
            Наши объекты
        </a>
        <a href="/objekts/<?= $listid['home_id']['category_id']['parent_id']['translit'] ?>"
           class="breadcrumb-item  t16">
            <?= $listid['home_id']['category_id']['parent_id']['name'] ?>
        </a>
        <a href="/objekts/<?= $listid['home_id']['category_id']['parent_id']['translit'] ?>/<?= $listid['home_id']['category_id']['translit'] ?>/<?= $listid['home_id']['translit'] ?>"
           class="breadcrumb-item  t16">
            <?= $listid['home_id']['category_id']['name'] ?> -
            <?= $listid['home_id']['street'] . ", " . $listid['home_id']['number'] ?>
        </a>
        <!-- <a href="/objekts/<?= $listid['home_id']['category_id']['parent_id']['translit'] ?>/<?= $listid['home_id']['category_id']['translit'] ?>/<?= $listid['home_id']['translit'] ?>"
            class="breadcrumb-item  t16">
            <?= $listid['home_id']['street'] . ", " . $listid['home_id']['number'] ?>
        </a> -->
        <a href="" class="breadcrumb-item active t16">
            Квартира № <?= $listid["name"] ?>
        </a>
    </div>
    <div class="container">
        <a class="t14 bac" onclick="window.history.go(-1); return false;" href="/katalog">&lt;- Назад</a>
        <div class="titleBlockRoom">
            <h1 class="titleRoom">
                <?php if ($listid["status_kvartir"] != 111): ?>

                    Забронировать -
                <?php endif ?>


                <?= $listid["name_zakaz"] ?>
                <?= $listid["square"] ?> м2 <br>
                <?= $listid["home_id"]["street"] . ", " . $listid["home_id"]["number"] ?>, № <?= $listid["name"] ?>
            </h1>
            <?php if ($listid["status_kvartir"] == 111): ?>
                <p class="kvartir_bronTitle">
                    Квартира забронирована <br>
                    <span>
                        Уточните подробности в отделе продаж
                    </span>
                </p>
            <?php endif ?>
        </div>
        <div class="kvartir_body">
            <div class="kvartir_cheked_menu">
                <?php if ($listid["features_layout"]): ?>
                    <div class="kvartir_cheked_menu_item">
                        <h3>
                            В этой квартире
                        </h3>
                        <div class="kvartir_cheked_menu_item_list t14">

                            <?php foreach ($listid["features_layout"] as $key): ?>
                                <p>
                                    <?= $key ?>
                                </p>
                            <?php endforeach ?>
                            <?php if ($listid["advantages"]): ?>
                                <?php foreach ($listid["advantages"] as $key): ?>
                                    <p>
                                        <?= $key ?>
                                    </p>
                                <?php endforeach ?>
                            <?php endif ?>

                        </div>
                    </div>
                <?php endif ?>

                <?php if ($listid["home_id"]["infrastructure"]): ?>
                    <div class="kvartir_cheked_menu_item">
                        <h3>
                            В этом проекте
                        </h3>
                        <div class="kvartir_cheked_menu_item_list t14">
                            <?php foreach ($listid["home_id"]["infrastructure"] as $key): ?>
                                <p>
                                    <?= $key ?>
                                </p>
                            <?php endforeach ?>
                        </div>
                    </div>
                <?php endif ?>

                <?php if ($listid["home_id"]["advantages"]): ?>
                    <div class="kvartir_cheked_menu_item">
                        <h3>
                            В этом доме
                        </h3>
                        <div class="kvartir_cheked_menu_item_list t14">
                            <?php foreach ($listid["home_id"]["advantages"] as $key): ?>
                                <p>
                                    <?= $key ?>
                                </p>
                            <?php endforeach ?>
                        </div>
                    </div>

                <?php endif ?>

            </div>
            <div class="kvartir_gallari">
                <div class="kvartir_gallari_cheked">

                    <?php $activeElement = "active"; ?>
                    <?php if ($listid["gallari"]["3d"] != ""): ?>
                        <p class="kvartir_gallari_cheked_item <?=$activeElement?>">
                            <img class="kvartir_gallari_cheked_item-img" src="/img/kvartir/3d.png" alt="">
                            3D
                        </p>
                        <?php $activeElement = ""; ?>
                    <?php endif ?>

                    <p class="kvartir_gallari_cheked_item <?php if ($listid["gallari"]["3d"] == ""): ?>
                    active
                    <?php endif ?>">
                        <img class="kvartir_gallari_cheked_item-img" src="/img/kvartir/etage.png" alt="">
                        Схема
                    </p>
                    <?php if ($listid["excursion"] != null): ?>
                        <p class="kvartir_gallari_cheked_item ">
                            <img class="kvartir_gallari_cheked_item-img" src="/img/kvartir/excursion.png" alt="">
                            Экскурсия
                        </p>

                    <?php endif ?>
                </div>

                <div class="kvartir_planirov_box">

                    <?php if ($listid["gallari"]["3d"] != ""): ?>
                        <div class="kvartir_planirov_box-item <?=$activeElement?>">
                            <img class="kvartir_planirov_box-item_img etage"
                                 src="https://madmin.agatech.ru/img/planirovka_kvartiry/<?= $listid["gallari"]["3d"] ?>"
                                 alt="">
                        </div>
                        <?php $activeElement = ""; ?>
                    <?php endif ?>
                    <?php if ($listid["gallari"]["shema"] != ""): ?>
                        <div class="kvartir_planirov_box-item  <?=$activeElement?>">
                            <img class="kvartir_planirov_box-item_img etage"
                                 src="https://madmin.agatech.ru/img/shema/<?= $listid["gallari"]["shema"] ?>" alt="">
                        </div>

                        <?php $activeElement = ""; ?>
                    <?php endif ?>
                    <!-- panoram -->
                    <?php if ($listid["excursion"] != null): ?>

                        <?php
                        // debug($listid["excursion"])
                        ?>
                        <div class="kvartir_planirov_box-item ">
                            <link rel="stylesheet" href="../libs/pannellum.css"/>
                            <script type="text/javascript" src="../libs/pannellum.js"></script>
                            <style>
                                #panorama {
                                    width: 600px;
                                    height: 300px;
                                }
                            </style>
                            <div class="ponarr">
                                <div id="panorama"></div>
                            </div>
                            <script>
                                pannellum.viewer('panorama',
                                    <?= $listid["excursion"] ?>
                                );
                            </script>
                        </div>


                    <?php endif ?>
                    <!-- panoram -->

                </div>

                <div>
                    <?php
                    $y = "";
                    $planet = "";
                    if (strpos($listid["etazh"], "-")) {
                        $y = [];
                        $planet = [];

                        $letazh = explode("-", $listid["etazh"]);
                        // debug(json_decode($listid["home_id"]["quantity_etage"]));
                        foreach ($letazh as $k => $v) {
                            $planet[] = json_decode($listid["home_id"]["quantity_etage"])[$v]->p;

                        }

                        foreach ($planir as $key => $value) {
                            foreach ($planet as $k => $v) {
                                if ($v == $value["files"]->bNPlan) {
                                    $y[] = $value["files"]->gallery;
                                }
                            }

                        }

                    } else {
                        $planet = json_decode($listid["home_id"]["quantity_etage"])[$listid["etazh"] - 1]->p;

                        foreach ($planir as $key => $value) {
                            if ($planet == $value["files"]->bNPlan) {

                                $y = $value["files"]->gallery;
                            }
                        }

                    }
                    // debug($listid);

                    ?>

                    <?php if (is_array($y)): ?>

                        <?php foreach ($y as $key): ?>
                            <div>
                                <img data-imgT="is_array($y)" class="kvartir_planirov etage"
                                     src="https://madmin.agatech.ru/img/planirovka_etage/<?= $key ?>" alt="">
                            </div>

                        <?php endforeach ?>
                    <?php else: ?>
                        <?php
                        if ($listid['gallari'] != null) {
                            if ($listid['home_planir_id'] != null and is_array(json_decode($listid['home_planir_id']))) {
                                $arID = json_decode($listid['home_planir_id']);
                                foreach ($arID as $key) {
                                    $qe = "SELECT * FROM `catalog_galery_list` WHERE `id`= $key";
                                    $pl = $DB->query($qe)[0];
                                    $pl["files"] = json_decode($pl["files"]);
                                    $arPlan[] = $pl["files"]->gallery;
                                }
                            } else {

                                if ($listid['home_planir_id'] != '') {
                                    $qe = "SELECT * FROM `catalog_galery_list` WHERE `id`= $listid[home_planir_id]";
                                    $pl = $DB->query($qe)[0];
                                    $y = json_decode($pl["files"])->gallery;
                                } else {
                                    $y = json_decode($listid['gallari']['shema_etaze'])->gallery;
                                }
                                // debug($y);

                            }
                            // debug($arPlan, 1);

                        }
                        ?>

                        <?php if (isset($arPlan)): ?>
                            <?php foreach ($arPlan as $key): ?>
                                <img data-imgT="isset($arPlan)" class="kvartir_planirov etage"
                                     src="https://madmin.agatech.ru/img/planirovka_etage/<?= $key ?>" alt="">
                            <?php endforeach ?>

                        <?php else: ?>
                            <img class="kvartir_planirov etage" data-imgT="!isset($arPlan)"
                                 src="https://madmin.agatech.ru/img/planirovka_etage/<?= $y ?>" alt="">
                        <?php endif ?>


                    <?php endif ?>

                </div>
            </div>
            <div class="kvartir_info">
                <p class="t14"><?= $listid["term"] == "Дом сдан" ? "" : "Срок сдачи" ?>
                    <span class="red"><?= $listid["term"] ?>
                        <?= $listid["term_age"] != 0 ? $listid["term_age"] : '' ?>
                    </span>
                </p>
                <div class="kvartir_info_item">
                    <p class="kvartir_title">Проект</p>
                    <a href="/objekts/<?= $listid["home_id"]["category_id"]["parent_id"]["translit"] ?>/<?= $listid["home_id"]["category_id"]["translit"] ?>/<?= $listid["home_id"]["translit"] ?>"
                       class="kvartir_project">
                        <img class="kvartir_project-img"
                             src="img/objects/<?= $listid["home_id"]["category_id"]['translit'] ?>.png" alt="">
                        <div class="localbody">
                            <p class="name"><?= $listid["home_id"]["category_id"]["name"] ?></p>
                            <p class="local">
                                <img class="local-img" src="img/nashProekt/local.png"
                                     alt=""><?= $listid["home_id"]["street"] . "," . $listid["home_id"]["number"] ?>
                            </p>
                        </div>
                    </a>
                </div>
                <div class="flex">
                    <div>
                        <p class="kvartir_title">Дом </p>
                        <p class="kvartir_it t14">
                            <?= $listid["home_id"]["number"] ?>
                        </p>
                    </div>
                    <?php if ($listid["etazh"]): ?>
                        <div>
                            <p class="kvartir_title">Этаж </p>
                            <div class="flex">
                                <p class="kvartir_etag t14">
                                    <?= $listid["etazh"] ?>
                                </p>


                            </div>
                        </div>
                    <?php endif ?>

                    <div>
                        <p class="kvartir_title">Квартира </p>
                        <div class="flex">
                            <p class="kvartir_etag t14">
                                <?= $listid["name"] ?>
                            </p>


                        </div>
                    </div>

                </div>


                <div class="kvartir_fos_bloc">
                    <!-- <p class="kvartir_title">Стоимость на 08.09.23 </p>
                    <span class="t14">
                        Выбери свой вариант отделки
                    </span>
                    <p class="kvartir_etag t14">
                        Базовая отделка
                    </p> -->
                    <?php if ($listid["status_kvartir"] != 111): ?>

                        <button class="button bronFos">
                            Забронировать
                        </button>
                    <?php endif ?>


                    <form id="fq1" class="fosObrat" action="">
                        <div class="fosKontact_body_inputMask">
                            <input type="text" id="myform_phone" name="phone" placeholder="+7 ___ ___ -__-__"
                                   required/>
                        </div>
                        <div class="fosKontact_body_inputMask">
                            <input required class="t14" name="name" placeholder="Ваше  имя" type="text">
                        </div>
                        <input type="hidden" name="theme" value="Ожидание обратного звонка">


                        <button class="button">заказать звонок</button>
                    </form>
                </div>
            </div>

        </div>
    </div>
    <div class="newsPre_popup ">
        <div class="container">
            <div class="newsPre_popup_swiper left">←</div>
            <div class="newsPre_popup_img">
                <img src="" alt="">
            </div>
            <div class="newsPre_popup_swiper right">→</div>
            <div class="close-container slideExit ">
                <div class="leftright"></div>
                <div class="rightleft"></div>
                <label class="close">Закрыть</label>
            </div>
        </div>

    </div>


</section>
<script>
    let slideExit = document.querySelector(".slideExit");
    document.title = document.querySelector(".kvartir h1").textContent;
    let imgs = document.querySelectorAll(".etage");
    slideExit.addEventListener("click", () => {
        document.querySelector(".newsPre_popup").classList.remove("active");

    })
    let index = 0;
    imgs.forEach((element, i) => {
        element.addEventListener("click", (e) => {
            index = i;
            document.querySelector(".newsPre_popup").classList.add("active");
            document.querySelector(".newsPre_popup_img img").src = element.src;
        })
    });
    document.querySelector(".newsPre_popup_swiper.right").addEventListener("click", () => {
        if (index + 1 > imgs.length - 1) {
            index = 0;
        } else {
            index++;
        }
        console.log(index);

        imgs[index].click();
    })
    document.querySelector(".newsPre_popup_swiper.left").addEventListener("click", () => {
        if (index - 1 < 0) {
            index = imgs.length - 1;
        } else {
            index--;
        }
        console.log(imgs[index]);
        imgs[index].click();
    })
    document.querySelector(".newsPre_popup").addEventListener("click", (e) => {
        if (e.target.classList.contains("active")) {
            document.querySelector(".newsPre_popup").classList.remove("active");
        }
    })
</script>
<?php
require_once BLOC . "gallery.php";
$title = 'ЖК На Полбина';
$mass = [
    'img\jk\gorkogo\gorkogo-1.jpg',
    'img\jk\gorkogo\gorkogo-2.jpg',
    'img\jk\gorkogo\gorkogo-3.jpg',
    'img\jk\gorkogo\gorkogo-4.jpg',
    'img\jk\gorkogo\gorkogo-5.jpg',
    'img\jk\gorkogo\gorkogo-6.jpg',
];
// require_once BLOC . "jk.php";

require_once BLOC . "fosBron.php";
?>
<script defer src="<?= MAIN_PAGES ?>js/kvartir.js"></script>