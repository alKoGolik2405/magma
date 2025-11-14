<section class="slider">
    <div class="background"></div>
    <div class="container slider_body ">
        <!-- <a href="/news?newsid=18" class="s_slide act5 active">
            <div class="slider_title ">
                <span class="h1">
                    Успей купить со скидкой <br>
                    в ЖК на Оренбургской!

                </span>
                <button class="button" style="padding: 6px 20px;
    background: #fff;
    color: #000;
    margin-top: 15px;">
                Показать
                </button>
            </div>
        </a> -->
        <!-- <a href="#" class="s_slide act5 active">
            <div class="slider_title ">
                <span class="h1" fetchpriority="high">
                    С праздником <br>
                    Великой Победы! 
                </span>
            </div>
        </a> -->
        <!-- <a href="/objekts/zhk_sovremennik/prospekt_gaya_33" class="s_slide act2"> -->
        <a href="/objekts/zheleznodorozhnyy_rayon1/" class="s_slide act2">
            <div class="slider_title ">
                <span class="h1" fetchpriority="high">
                    ЖК в сердце <br>
                    Железнодорожного района
                </span>
            </div>
        </a>
        <!-- <a href="/objekts/zhk_na_lokomotivnoy/ulica_lokomotivnaya_83" class="s_slide act3"> -->
        <a href="/objekts/zheleznodorozhnyy_rayon1/" class="s_slide act3">
            <div class="slider_title ">
                <span class="h1">
                    Дом рядом с парком <br> Винновская Роща
                </span>
            </div>
        </a>
        <!-- <a href="/objekts/zhk_na_gorkogo/ploschad_gorkogo_9" class="s_slide act4"> -->
        <a href="/objekts/zasviyazhskiy_rayon1/zhk_burevestnik/ploschad_gorkogo__" class="s_slide act4">
            <div class="slider_title ">
                <span class="h1">
                    Современная классика <br>
                    на пл. Горького
                </span>
            </div>
        </a>
        <!-- <a href="/objekts/zhk_na_polbina/ulica_polbina" class=" s_slide act1 "> -->
        <a href="/objekts/zasviyazhskiy_rayon1/zhk_na_polbina/ulica_polbina" class=" s_slide act1 ">
            <div class="slider_title ">
                <span class="h1">
                    Городской оазис
                    <br> на Полбина
                </span>
            </div>
        </a>
        <!-- <a href="/objekts/zhk_na_orenburgskoy/ul_orenburgskaya" class="s_slide act3">
            <div class="slider_title ">
                <span class="h1">
                    ЖК на Оренбургской - <br>
                    великолепие леса рядом
                </span>
            </div>
        </a> -->
        <div class="paginationSlide container">
            <div onclick="GoSlideActive(0)" class="slideButton active"></div>
            <div onclick="GoSlideActive(1)" class="slideButton "></div>
            <div onclick="GoSlideActive(2)" class="slideButton "></div>
            <div onclick="GoSlideActive(3)" class="slideButton "></div>
        </div>
        <div class="container ani ani-1 slider_bottom_block">
            <h1 class="kvartir">
                Выбрать квартиру
            </h1>
            <form action="katalog" method="get" class="slider_menu_lists ">
                <div class="slider_menu_list">
                    <label for="radio-1" class="slider_menu_list_item">
                        <input id="radio-1" type="radio" name="katalogMenuChek" value="113">
                        <span class="comment">Однокомнатная студия</span>
                        1с
                    </label>
                    <label for="radio-2" class="slider_menu_list_item">
                        <input id="radio-2" type="radio" name="katalogMenuChek" value="9">
                        <span class="comment">Двухкомнатная студия (кухня-гостинная + комната)</span>
                        2с
                    </label>
                    <label for="radio-3" class="slider_menu_list_item">
                        <input id="radio-3" type="radio" name="katalogMenuChek" value="12">
                        <span class="comment">Трехкомнатная студия (кухня-гостинная + 2 комнаты)</span>
                        3с
                    </label>
                    <label for="radio-4" class="slider_menu_list_item">
                        <input id="radio-4" type="radio" name="katalogMenuChek" value="7">
                        <span class="comment">Однокомнатная квартира</span>
                        1к
                    </label>
                    <label for="radio-5" class="slider_menu_list_item">
                        <input id="radio-5" type="radio" name="katalogMenuChek" value="8">
                        <span class="comment">Двухкомнатная квартира</span>
                        2к
                    </label>
                    <label for="radio-6" class="slider_menu_list_item">
                        <input id="radio-6" type="radio" name="katalogMenuChek" value="11">
                        <span class="comment">Трехкомнатная квартира</span>
                        3к
                    </label>
                    <label for="radio-7" class="slider_menu_list_item">
                        <input id="radio-7" type="radio" name="katalogMenuChek" value="114">
                        <span class="comment">Дуплекс</span>
                        1+
                    </label>
                    <label for="radio-8" class="slider_menu_list_item">
                        <input id="radio-8" type="radio" name="katalogMenuChek" value="115">
                        <span class="comment">2 комнатная дуплекс</span>
                        2+
                    </label>
                    <label for="radio-9" class="slider_menu_list_item">
                        <input id="radio-9" type="radio" name="katalogMenuChek" value="116">
                        <span class="comment">3 комнатная дуплекс</span>
                        3+
                    </label>
                </div>
                <div class="slider_menu_select_picture">
                    <div class="slider_menu_list">
                        <div class="custom-select">
                            <select class="t14" name="projectFilter">
                                <option value="">Выбрать район</option>
                                <option value="5g">Железнодорожный район</option>
                                <option value="7g">Засвияжский район</option>
                                <option value="9g">Заволжский район</option>
                            </select>
                        </div>
                    </div>
                    <div class="slider_menu_list">
                        <label for="stroi" class="slider_menu_list_item">
                            <span class="comment">Дом строится</span>
                            <input id="stroi" type="radio" name="srokSdach" value="stroi">
                            <img src="img/slider/iconCran.svg" alt="">
                        </label>
                        <label for="sdan" class="slider_menu_list_item">
                            <input id="sdan" type="radio" name="srokSdach" value="112">
                            <span class="comment">Дом сдан</span>
                            <img src="img/slider/iconSdan.svg" alt="">
                        </label>
                    </div>
                </div>
                <button class="button">
                    Показать
                </button>
            </form>
        </div>
    </div>
    <script defer src="<?= MAIN_PAGES ?>js/slider.js"></script>
    <script defer src="<?= MAIN_PAGES ?>js/fos.js"></script>
</section>