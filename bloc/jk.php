<section class="jk">
    <div class="container">
        <h2>
       <?=$title?>
        </h2>
        <div class="jk_body">
            <div class="jk_age">
                <p class="jk_item age t14 active">
                2023
                </p>
                <!-- <p class="jk_item age t14">
                2024
                </p> -->
            </div>
            <div class="jk_month">
                <p class="jk_item month t14 active">
                Сентябрь
                </p>
                <!-- <p class="jk_item month t14">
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
                <p class="jk_item month t14">
                Январь
                </p> -->
            </div>
            
            <div class="jk_gallari">
                <?php
                    foreach ($mass as $key) {
                        echo '<img class="jk_img" src='.$key.' alt="gorkogo-2">';
                     };
                ?>
                
               
            </div>
            
        </div>
    </div>
</section>
<!-- <div class="jk_slider">
    <div class="jk_slider_body">
        <div class="jk_slider_body_cheked">

        </div>
        <div>

        </div>
        <div>

        </div>
    </div>
</div> -->
<!-- <script src="<?=MAIN_PAGES?>js/jk.js"></script> -->


