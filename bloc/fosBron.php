<div id="bron" class="fosKontact">
    <form id="bronfq" method="post" class="fosKontact_body foscontact">
        <p class="fosKontact_body_title">
            Забронировать -
            <?= $listid["count_room"][0] ?> квартира
            <?= $listid["square"] ?> м2 <br>
            <?= $listid["home_id"]["street"].", ". $listid["home_id"]["number"] ?>
        </p>

        <div class="bron_body">
            <img class=" kvartir_planirov kvartir_planirov_chek active"
                src="https://madmin.agatech.ru/img/shema/<?=$listid["gallari"]["shema"]?>" alt="">
            <div>
                <div class="kvartir_info_item">
                    <p class="kvartir_title">Объекты</p>
                    <div class="kvartir_project">
                        <img src="img/kvartir/jk/<?=$listid["home_id"]["category_id"]["id"]?>.png" alt="">
                        <div class="localbody">
                            <p class="name"><?=$listid["home_id"]["category_id"]["name"]?></p>
                            <p class="local">
                                <img src="img/nashProekt/local.png"
                                    alt=""><?=$listid["home_id"]["street"].",".$listid["home_id"]["number"]?>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="flex">
                    <div>
                        <p class="kvartir_title">Дом </p>
                        <p class="kvartir_it t14">
                            <?=$listid["home_id"]["number"]?>
                        </p>
                    </div>
                    <!-- <div>
                    <p class="kvartir_title">Подъезд </p>
                    <div class="flex">
                        <p class="kvartir_etag t14 active">
                            2
                        </p>
                    </div>
                </div> -->
                    <div>
                        <p class="kvartir_title">Квартира </p>
                        <p class="kvartir_it t14">
                            <?=$listid["name"]?>
                        </p>
                    </div>
                </div>
            </div>
            <div>
                <div class="fosKontact_body_inputMask">

                    <input type="text" id="myform_phone" name="phone" placeholder="+7 ___ ___ -__-__" required />


                </div>
                <div class="fosKontact_body_inputMask">
                    <input name="email" placeholder="E-mail" type="text" required>
                </div>
                <div class="fosKontact_body_inputMask">
                    <input name="name" placeholder="Ваше  имя" type="text" required>
                </div>

                <input type="hidden" name="theme" value="Забронировать -
            <?= $listid["count_room"][0] ?> квартира
            <?= $listid["square"] ?> м2 <br>
            <?= $listid["home_id"]["street"].", ".$listid["home_id"]["number"]?>. Квартира: <?=$listid["name"]?>" />
                <label for="politic" class="fosKontact_body_politic">
                    <span></span>
                    <input required type="checkbox" name="politic" id="politic">
                    <a href="/politikkonfed" target="_blank" rel="noopener noreferrer"> Я согласен с <span>политикой
                            <br> конфиденциальности</span></a>
                </label>
                <button class="button">Забронировать</button>
            </div>
        </div>
        <div class="fosKontact_exit fosKontact_exitborn">&times</div>
</div>

</div>