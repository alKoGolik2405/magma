<link rel="stylesheet" href="css/test.css">
<section class="n_kviz fos_orenburg">
    <form class="container n_slider_kviz" id="n_kviz" method="GET">
        <div class="slide active">
            <div class="slide-content">
                <span class="h1 n_main_title" style="margin-bottom: 30px;">Закажите дизайн-макет
                </span>
                <!-- <span class="slider_title_text_mini n_kviz_text">Закажите дизайн-макет!</span> -->
                <button data-them="Страница Наши объекты" data-dis="Закажите дизайн" class="button fosActive_disain">
                    Заказать
                </button>
            </div>
            <div class="slide-image n_main_img">
                <picture>
                    <!-- WebP изображение -->
                    <source srcset="img/kviz/photo0.webp" type="image/webp">
                    <!-- Поддержка для браузеров, которые не поддерживают WebP -->
                    <img src="img/kviz/photo 0.png" loading="lazy">
                </picture>
            </div>
        </div>
    </form>
</section>
<style>
.disain_form {
    position: fixed;
    width: 100vw;
    height: 0vh;
    background: #00050e63;
    top: 0;
    left: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 99999;
    transition: 300ms;
    overflow: hidden;
}

.disain_form.active {
    height: 100vh;
}

#disain {
    background: #fff;
    padding: 42px 110px;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    position: relative;
}

.fosKontact_exit2 {
    color: var(--red);
    position: absolute;
    font-size: 47px;
    font-weight: bold;
    top: 20px;
    right: 20px;
    cursor: pointer;
    height: 50px;
    width: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
}

@media only screen and (max-width: 480px) {
    .n_slider_kviz {
        margin-bottom: 20px;
    }

    .slide.active {
        align-items: flex-start !important;
    }
}
</style>
<div class="disain_form">
    <form id="disain" action="">
        <p class="fosKontact_body_title">
            Заказать дизайн-макет
        </p>
        <div class="fosKontact_exit2">×</div>
        <div class="fosKontact_body_inputMask">

            <input type="text" id="myform_phone" name="phone" placeholder="+7 ___ ___ -__-__" required=""
                im-insert="true">


        </div>
        <div class="fosKontact_body_inputMask">
            <input name="email" placeholder="E-mail" type="text" required="">
        </div>
        <div class="fosKontact_body_inputMask">
            <input name="name" placeholder="Ваше  имя" type="text" required="">
        </div>

        <input type="hidden" name="theme" value="Заказать дизайн-макет">
        <label for="politicdis" class="fosKontact_body_politic">
            <span></span>
            <input required="" type="checkbox" name="politic" id="politicdis">
            <a href="/politikkonfed" target="_blank" rel="noopener noreferrer"> Я согласен с <span>политикой
                    <br> конфиденциальности</span></a>
        </label>
        <button class="button">Забронировать</button>
    </form>
</div>


<script>
document.querySelector('.fosActive_disain').addEventListener("click", () => {
    document.querySelector('.disain_form').classList.add("active");
})



let disain_form = document.querySelector(".disain_form");

let cross = document.querySelector(".fosKontact_exit2");

cross.addEventListener("click", () => {
    disain_form.classList.remove("active");
    document.querySelector("body").classList.remove("fixed");
});

disain_form.addEventListener("click", (e) => {
    if (e.target.classList.contains("disain_form")) {
        disain_form.classList.remove("active");
        document.querySelector("body").classList.remove("fixed");
    }
});
</script>