<?php
$pagi ='';
if (isset($pageInfo["category"]) && $pageInfo["category"]!='' ){
    $cat = $pageInfo["category"];
    $query = "SELECT * FROM `catalog_filter_template` WHERE translit='$cat'";
    $pagi = $DB->query($query)[0];
}
           
            ?>


<section class="katalog">
    <link rel="stylesheet" type="text/css" href="<?= MAIN_PAGES ?>css/style.css">
    
    <div class="container">
    <div  class=" breadcrumb flex">
        <a href="/" class="breadcrumb-item t16">
            Главная
        </a>
     
        <?php if (!isset($pageInfo["category"]) || $pagi==""): ?>
            <a href="/katalog" class="breadcrumb-item active t16">
                Каталог
            </a>
        <?php else: ?>
            <a href="/katalog" class="breadcrumb-item  t16">
                Каталог
            </a>
            <a class="breadcrumb-item active t16">
                <?= $pagi["title"] ?>
            </a>
        <?php endif ?>

    </div>
        <?php if (!isset($pageInfo["category"]) || $pagi==""): ?>

            <h1>Квартиры</h1>

        <?php else: ?>
           
            <h1><?= $pagi["title"] ?></h1>
            <input type="hidden" name="cat" value="<?= $pagi["id"] ?>">
            <script>
                document.title = document.querySelector(".katalog h1").innerHTML + " в Ульяновске от застройщика Магма Симбирск"
            </script>
        <?php endif ?>


        <h2 class="katalog_count">
            <span id="counts">186</span> квартир(ы)
        </h2>

        <div class="katalog_body">
            <div class="katalog_body-1">
                <div class="katalog_body-1_menu">
                    <div class="katalog_body-1_menu_check father">

                    </div>
                    <!-- <p class="katalog_body-1_menu_check_cen"> Сначала дешевле</p> -->
                    <div class="katalog_sort">
                        <span>Фильтр</span>

                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <line x1="4" y1="7.5" x2="7" y2="7.5" stroke="#1E3447"></line>
                            <line x1="12" y1="7.5" x2="20" y2="7.5" stroke="#1E3447"></line>
                            <line x1="4" y1="16.5" x2="12" y2="16.5" stroke="#1E3447"></line>
                            <line x1="17" y1="16.5" x2="20" y2="16.5" stroke="#1E3447"></line>
                            <circle cx="9.5" cy="7.5" r="3" stroke="#1E3447"></circle>
                            <circle cx="14.5" cy="16.5" r="3" stroke="#1E3447"></circle>
                        </svg>

                        <!-- <div class="catalog__list-header-counter">
                            1 </div> -->
                    </div>
                </div>

                <div class="katalog_body-1_items">

                </div>
                <div id="qws" style="widht:100%; padding: 20px;
       height: 137px;">
                    <button style="margin:0 auto" onclick="EES()" class="button"> Ещё </button>
                </div>
            </div>
            <div class="katalog_body-2">
                <div class="katalog_body-2_box">
                    <div class="katalog_sort_exit">
                        Назад <- </div>

                            <div class="katalog_body-2__menu_item">
                                <p class="katalog_body-2__menu_item_title">Количество комнат</p>
                                <div class="flex">
                                    <a class="slider_menu_list_item hoverFilter-box  filter" alt="Однокомнатная студия в Ульяновске"
                                        href="/katalog/odnokomnatnaya_studiya"><span>1c</span>
                                        <input class="pagesi" id="radio-menu1" type="radio" name="katalogMenuChek"
                                            value="113"></a>
                                    <a class="slider_menu_list_item hoverFilter-box  filter" alt="Двухкомнатная студия в Ульяновске"
                                        href="/katalog/dvuhkomnatnaya_studiya"><span>2c</span>
                                        <input class="pagesi" id="radio-menu2" type="radio" name="katalogMenuChek"
                                            value="9"></a>
                                    <a class="slider_menu_list_item hoverFilter-box  filter" alt="Трехкомнатная студия в Ульяновске"
                                        href="/katalog/trehkomnatnaya_studiya"><span>3c</span>
                                        <input class="pagesi" id="radio-menu3" type="radio" name="katalogMenuChek"
                                            value="12"></a>
                                    <a class="slider_menu_list_item hoverFilter-box  filter" alt="Однокомнатная квартира в Ульяновске"
                                        href="/katalog/odnokomnatnaya_kvartira"><span>1к</span>
                                        <input class="pagesi" id="radio-menu4" type="radio" name="katalogMenuChek"
                                            value="7"></a>
                                    <a class="slider_menu_list_item hoverFilter-box  filter" alt="Двухкомнатная квартира в Ульяновске"
                                        href="/katalog/dvuhkomnatnaya_kvartira"><span>2к</span>
                                        <input class="pagesi" id="radio-menu5" type="radio" name="katalogMenuChek"
                                            value="8"></a>
                                    <a class="slider_menu_list_item hoverFilter-box  filter" alt="Трехкомнатная квартира в Ульяновске"
                                        href="/katalog/trehkomnatnaya_kvartira"><span>3к</span>
                                        <input class="pagesi" id="radio-menu6" type="radio" name="katalogMenuChek"
                                            value="11"></a>
                                    <a class="slider_menu_list_item hoverFilter-box  filter" alt="Дуплексы в Ульяновске"
                                        href="/katalog/odnokomnatnaya_dupleks"><span>1+</span>
                                        <input class="pagesi" id="radio-menu7" type="radio" name="katalogMenuChek"
                                            value="114"></a>
                                    <a class="slider_menu_list_item hoverFilter-box  filter" alt="Дуплексы в Ульяновске"
                                        href="/katalog/dvuhkomnatnaya_dupleks"><span>2+</span>
                                        <input class="pagesi" id="radio-menu8" type="radio" name="katalogMenuChek"
                                            value="115"></a>
                                    <a class="slider_menu_list_item hoverFilter-box  filter" alt="Дуплексы в Ульяновске"
                                        href="/katalog/trehkomnatnaya_dupleks"><span>3+</span>
                                        <input class="pagesi" id="radio-menu9" type="radio" name="katalogMenuChek"
                                            value="116"></a>

                                    <!-- <label for="radio-menu1" class="slider_menu_list_item filter">
                                        <span class="comment">Однокомнатная студия</span>
                                        1с
                                    </label>
                                    <label for="radio-menu2" class="slider_menu_list_item filter">

                                        <span class="comment">Двухкомнатная студия (кухня-гостинная + комната)</span>

                                        2с
                                    </label>
                                    <label for="radio-menu3" class="slider_menu_list_item filter">

                                        <span class="comment">Трехкомнатная студия (кухня-гостинная + 2 комнаты)</span>

                                        3с
                                    </label>
                                    <label for="radio-menu4" class="slider_menu_list_item filter">

                                        <span class="comment">Однокомнатная квартира</span>

                                        1к
                                    </label>
                                    <label for="radio-menu5" class="slider_menu_list_item filter">

                                        <span class="comment">Двухкомнатная квартира</span>

                                        2к
                                    </label>
                                    <label for="radio-menu6" class="slider_menu_list_item filter">

                                        <span class="comment">Трехкомнатная квартира</span>
                                        3к
                                    </label>
                                    <label for="radio-menu7" class="slider_menu_list_item filter">

                                        <span class="comment">Дуплекс</span>
                                        1+
                                    </label>
                                    <label for="radio-menu8" class="slider_menu_list_item filter">

                                        <span class="comment">2 комнатная дуплекс </span>
                                        2+
                                    </label>
                                    <label for="radio-menu9" class="slider_menu_list_item filter">

                                        <span class="comment">3 комнатная дуплекс</span>
                                        3+
                                    </label> -->

                                </div>
                            </div>
                            <div class="katalog_body-2__menu_item">
                                <p class="katalog_body-2__menu_item_title">Особенности планировки</p>
                                <div class="katalog_body-2__menu_item_planirovka active">
                                    <!-- <label class="katalog_body-2__menu_item_planirovka_items hoverFilter t14 filter" for="planirovka-1"> <input
                                type="checkbox" name="planirovka" id="planirovka-1" value="planirovka-1">
                            <span class="gall"></span>
                            Спальня с гардеробом
                            <span class="footnote">
                                ?
                            </span> 
                            <div class="footnote-body">
                                <img class="footnote-body_img" src="img/katalog/footnote/1.jpg" alt="">
                                <div class="footnote-body_content">
                                    <h3>Спальня с гардеробом</h3>
                                    <p class="t14">
                                        Спальня с гардеробной – практичное решение человека, умеющего распоряжаться
                                        полезной площадью. Она может быть организована банальным разделением комнаты
                                        пополам, выделением отдельного пространства или одним из других, не менее
                                        популярных способов
                                    </p>
                                </div>
                            </div>
                        </label> -->
                                    <label class="katalog_body-2__menu_item_planirovka_items hoverFilter t14 filter"
                                        for="planirovka-2">
                                        <input type="checkbox" name="planirovka" id="planirovka-2" value="16">
                                        <span class="gall"></span>
                                        Гардеробная
                                        <!-- <span class="footnote">
                                ?
                            </span> -->
                                        <div class="footnote-body">
                                            <img class="footnote-body_img" src="img/katalog/footnote/2.jpg" alt="">
                                            <div class="footnote-body_content">
                                                <h3>Гардеробная</h3>
                                                <p class="t14">
                                                    В квартире есть комната с нишей под гардероб, в коридоре или
                                                    спальне.
                                                </p>
                                            </div>
                                        </div>
                                    </label>
                                    <label class="katalog_body-2__menu_item_planirovka_items hoverFilter t14 filter"
                                        for="planirovka-3">
                                        <input type="radio" name="planirovka" id="planirovka-3" value="17">
                                        <span class="gall"></span>
                                        Лоджия
                                        <!-- <span class="footnote">
                                ?
                            </span> -->
                                        <div class="footnote-body">
                                            <img class="footnote-body_img" src="img/katalog/footnote/3.jpg" alt="">
                                            <div class="footnote-body_content">
                                                <h3>Спальня
                                                    с собственным санузлом</h3>
                                                <p class="t14">
                                                    В квартире несколько санузлов и один из них в спалне
                                                </p>
                                            </div>
                                        </div>
                                    </label>
                                    <label class="katalog_body-2__menu_item_planirovka_items hoverFilter t14 filter"
                                        for="planirovka-4">
                                        <input type="radio" name="planirovka" id="planirovka-4" value="18">
                                        <span class="gall"></span>
                                        Несколько Лоджий
                                        <!-- <span class="footnote">
                                ?
                            </span> -->
                                        <div class="footnote-body">
                                            <img class="footnote-body_img" src="img/katalog/footnote/4.jpg" alt="">
                                            <div class="footnote-body_content">
                                                <h3>Кухня с окном в рабочей зоне</h3>
                                                <p class="t14">
                                                    Мойка и разделочный стол напротив окна
                                                </p>
                                            </div>
                                        </div>
                                    </label>
                                    <label class="katalog_body-2__menu_item_planirovka_items hoverFilter t14 filter"
                                        for="planirovka-5">
                                        <input type="checkbox" name="planirovka" id="planirovka-5" value="19">
                                        <span class="gall"></span>
                                        Два санузла

                                    </label>
                                    <label class="katalog_body-2__menu_item_planirovka_items hoverFilter t14  filter"
                                        for="planirovka-6"> <input type="checkbox" name="planirovka" id="planirovka-6"
                                            value="98">
                                        <span class="gall"></span>
                                        Двухуровневая квартира
                                        <!-- <span class="footnote">
                                ?
                            </span> -->
                                        <div class="footnote-body">
                                            <img class="footnote-body_img" src="img/katalog/footnote/6.jpg" alt="">
                                            <div class="footnote-body_content">
                                                <h3>Терраса на крыше</h3>
                                                <p class="t14">
                                                    Атмосфера загородной жизни посреди спального района,
                                                </p>
                                            </div>
                                        </div>
                                    </label>

                                    <!-- <p class="katalog_body-2__menu_item_planirovka_exi active t14 ">Свернуть</p> -->
                                </div>
                                <div class="katalog_body-2__menu_item">
                                    <p class="katalog_body-2__menu_item_title ">Объекты</p>
                                    <div class="katalog_body-2__menu_item_project">
                                        <label class=" hoverFilter-location filter" for="sovremen">
                                            <input type="radio" name="projectFilter" id="sovremen" value="5g">
                                            <img src="img/nashProekt/1.png" alt="">
                                            <div class="localbody">
                                                <p class="name">ЖК Современник</p>
                                                <p class="local">
                                                    <img src="img/nashProekt/local.png" alt="">пр-т. Гая 33, 35, 35 Б
                                                </p>
                                            </div>
                                        </label>
                                        <label class="hoverFilter-location filter" for="polbina">
                                            <input type="radio" name="projectFilter" id="polbina" value="7g">
                                            <img src="img/nashProekt/2.png" alt="">
                                            <div class="localbody">
                                                <p class="name">ЖК На Полбина</p>
                                                <p class="local">
                                                    <img src="img/nashProekt/local.png" alt="">ул. Полбина, 21 А
                                                </p>
                                            </div>
                                        </label>
                                        <label class="hoverFilter-location filter" for="locomativ">
                                            <input type="radio" name="projectFilter" id="locomativ" value="6g">
                                            <img src="img/nashProekt/3.png" alt="">
                                            <div class="localbody">
                                                <p class="name">ЖК На Локомотивной</p>
                                                <p class="local">
                                                    <img src="img/nashProekt/local.png" alt="">ул. Локомотивная, 83
                                                </p>
                                            </div>
                                        </label>
                                        <label class="hoverFilter-location filter" for="gorkiy">
                                            <input type="radio" name="projectFilter" id="gorkiy" value="8g">
                                            <img src="img/nashProekt/4.png" alt="">
                                            <div class="localbody">
                                                <p class="name">ЖК На Горького</p>
                                                <p class="local">
                                                    <img src="img/nashProekt/local.png" alt="">ул. Горького, 9
                                                </p>
                                            </div>
                                        </label>
                                        <label class="hoverFilter-location filter" for="oreenburg">
                                            <input type="radio" name="projectFilter" id="oreenburg" value="9g">
                                            <img src="img/nashProekt/109.png" alt="">
                                            <div class="localbody">
                                                <p class="name">ЖК На Оренбургской</p>
                                                <p class="local">
                                                    <img src="img/nashProekt/local.png" alt="">ул. Оренбургская, 35
                                                    (д.1)
                                                </p>
                                            </div>
                                        </label>
                                    </div>

                                </div>
                                <!-- <div class="katalog_body-2__menu_item">
                    <p class="katalog_body-2__menu_item_title ">Площадь</p>
                    <div class="katalog_body-2__menu_item_cost ">
                        <div class="katalog_body-2__menu_item_cost_number">
                            <p class="t14">от <span><b>20 м2</b></span></p>
                            <p class="t14 ">до <input type="number" id="rangenumber" min="0" max="150" value="150"
                                    oninput="range.value=value"><b>м2</b></p>

                        </div>
                        <div class="filter">
                        <input class="cost " type="range" value="150" min="20" max="150" step="1" id="range"
                            oninput="rangenumber.value=value" />
                        </div>


                    </div>
                </div> -->
                                <div class="katalog_body-2__menu_item">
                                    <p class="katalog_body-2__menu_item_title ">Срок сдачи</p>
                                    <div class="flex ">
                                        <label class="katalog_body-2__menu_item_sroki hoverFilter-box t14 filter" for="3k23">
                                            <input type="radio" name="srokSdach" id="3k23" value="105">
                                            1 квартал
                                        </label>
                                        <label class="katalog_body-2__menu_item_sroki hoverFilter-box t14 filter" for="4k23">
                                            <input type="radio" name="srokSdach" id="4k23" value="106">
                                            2 квартал
                                        </label>
                                        <label class="katalog_body-2__menu_item_sroki hoverFilter-box t14 filter" for="1k24">
                                            <input type="radio" name="srokSdach" id="1k24" value="107">
                                            3 квартал
                                        </label>
                                        <label class="katalog_body-2__menu_item_sroki hoverFilter-box t14 filter" for="2k24">
                                            <input type="radio" name="srokSdach" id="2k24" value="108">
                                            4 квартал
                                        </label>
                                        <label class="katalog_body-2__menu_item_sroki hoverFilter-box t14 filter" for="sdan">
                                            <input type="radio" name="srokSdach" id="sdan" value="112">
                                            Дом сдан
                                        </label>
                                    </div>
                                </div>
                                <div class="katalog_body-2__menu_item">
                                    <p class="katalog_body-2__menu_item_title">Вид из окна</p>
                                    <div class="katalog_body-2__menu_item_planirovka okno  active">
                                        <label class="katalog_body-2__menu_item_planirovka_items hoverFilter t14 filter"
                                            for="vid-1">
                                            <input type="checkbox" name="vid" id="vid-1" value="41">
                                            <span class="gall"></span>
                                            Вид на панораму города
                                            <!-- <span class="footnote">
                                ?
                            </span> -->
                                            <div class="footnote-body">
                                                <img class="footnote-body_img" src="img/katalog/footnote/1.png" alt="">
                                                <div class="footnote-body_content">
                                                    <h3>Двухуровневая квартира</h3>
                                                    <p class="t14">
                                                        Двухуровневая квартира представляет собой жилье на территории
                                                        многоэтажного
                                                        дома, которое занимает сразу два этажа. Это ваш частный дом
                                                        внутри
                                                        многоэтаЖКи.
                                                        Два жилых уровня, больше площади, просторные комнаты,
                                                        возможность
                                                        более широко
                                                        обыграть дизайн и зонировать жилье на собственное усмотрение.
                                                    </p>
                                                </div>
                                            </div>
                                        </label>
                                        <label class="katalog_body-2__menu_item_planirovka_items hoverFilter t14 filter"
                                            for="vid-2">
                                            <input type="checkbox" name="vid" id="vid-2" value="42">
                                            <span class="gall"></span>
                                            Вид на парк, площадь
                                            <!-- <span class="footnote">
                                ?
                            </span> -->
                                            <div class="footnote-body">
                                                <img class="footnote-body_img" src="img/katalog/footnote/1.png" alt="">
                                                <div class="footnote-body_content">
                                                    <h3>Двухуровневая квартира</h3>
                                                    <p class="t14">
                                                        Двухуровневая квартира представляет собой жилье на территории
                                                        многоэтажного
                                                        дома, которое занимает сразу два этажа. Это ваш частный дом
                                                        внутри
                                                        многоэтаЖКи.
                                                        Два жилых уровня, больше площади, просторные комнаты,
                                                        возможность
                                                        более широко
                                                        обыграть дизайн и зонировать жилье на собственное усмотрение.
                                                    </p>
                                                </div>
                                            </div>
                                        </label>
                                        <label class="katalog_body-2__menu_item_planirovka_items hoverFilter t14 filter"
                                            for="vid-3">
                                            <input type="checkbox" name="vid" id="vid-3" value="43">
                                            <span class="gall"></span>
                                            Вид во двор

                                        </label>
                                        <label class="katalog_body-2__menu_item_planirovka_items hoverFilter t14 filter"
                                            for="vid-4">
                                            <input type="checkbox" name="vid" id="vid-4" value="44">
                                            <span class="gall"></span>
                                            Вид на улицу
                                        </label>
                                        <label class="katalog_body-2__menu_item_planirovka_items hoverFilter t14 filter"
                                            for="vid-5">
                                            <input type="checkbox" name="vid" id="vid-5" value="45">
                                            <span class="gall"></span>
                                            Вид на рассвет

                                        </label>
                                        <label class="katalog_body-2__menu_item_planirovka_items hoverFilter t14 filter"
                                            for="vid-6">
                                            <input type="checkbox" name="vid" id="vid-6" value="46">
                                            <span class="gall"></span>
                                            Вид на 2 стороны

                                        </label>
                                        <label class="katalog_body-2__menu_item_planirovka_items hoverFilter t14 filter"
                                            for="vid-7">
                                            <input type="checkbox" name="vid" id="vid-7" value="47">
                                            <span class="gall"></span>
                                            Вид на 3 стороны

                                        </label>

                                    </div>
                                    <!-- <p class="okno_exi  active t14">Свернуть</p> -->

                                </div>
                                <div class="katalog_body-2__menu_item">
                                    <p class="katalog_body-2__menu_item_title ">Высота потолков, м</p>
                                    <div class="flex ">
                                        <label class="katalog_body-2__menu_item_higth hoverFilter-box t14 filter" for="2,3m">
                                            <input type="radio" name="height" id="2,3m" value="96">
                                            2,70
                                        </label>
                                        <label class="katalog_body-2__menu_item_higth hoverFilter-box t14 filter" for="3m">
                                            <input type="radio" name="height" id="3m" value="97">
                                            3,00
                                        </label>

                                    </div>
                                </div>
                            </div>
                    </div>
                </div>
            </div>

            <script src="<?= MAIN_PAGES ?>connect/katalogListF.js"></script>
            <script src="<?= MAIN_PAGES ?>js/katalog.js"></script>

</section>