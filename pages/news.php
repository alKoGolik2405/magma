<?php
$news = file_get_contents("data/news.json");
$news = json_decode($news, true);
$news = array_reverse($news);
$newsPre=$news[$_GET["newsid"]];

// генератор даты в секунды
// $str = 'Tue Dec 15 2009';
// $timestamp = strtotime($str);
// debug(strtotime("10.02.2025"))

?>
<script>
     window.onload = function() {
            document.title = "<?php echo $newsPre['title'] ?> - МагмаСимбирск";
        };
    
</script>
<style>
.newsPre_imgBOx {
    display: flex;
    gap: 30px;
}

.newsPre_text {
    width: 100%;
    margin-top: 49px;
}

.newsPre_imgB {

    width: 50%;
}

@media screen and (max-width: 992px) {
    .newsPre_imgBOx {
        display: block;

    }

    .newsPre_text {
        width: 100%;
        margin-top: 0;
    }

    .newsPre_imgB {

        width: 100%;
    }
}
</style>
<section class="newsPre">
    <div class="container">
        <h1>
            <?=$newsPre['title']?>
        </h1>
        <div class="newsPre_info">
            <p class="t14">
                <?=date('d-m-Y',$newsPre['date'])?>
            </p>
            <p class="t14">
                <?=$newsPre['type']?>
            </p>
        </div>
        <div class="newsPre_imgBOx">
            <img class="newsPre_imgB" src=<?=$newsPre['img']?> alt="">

            <div class="newsPre_text">
                <?=$newsPre['text']?>

            </div>
        </div>

        <div class="newsPre_gallari">
            <?php if ($newsPre['gallari']!=null): ?>
            <?php
                for ($i=0; $i <count($newsPre['gallari']); $i++) { 
                    echo'<img onclick="Im({img:`'.$newsPre['gallari'][$i].'`,count:'.$i.'})" src="'.$newsPre['gallari'][$i].'"/>';
                    
                }
                
                
                
                ?>
            <?php endif ?>
        </div>


    </div>
    <div class="newsPre_popup">
        <div class="container">
            <div class="newsPre_popup_swiper left">&larr;</div>
            <div class="newsPre_popup_img">
                <img src="" alt="">
            </div>
            <div class="newsPre_popup_swiper right">&rarr;</div>

        </div>
    </div>
</section>


<script>
let counts = 0;
let imgs = document.querySelectorAll(".newsPre_gallari img");
let max = imgs.length;

function Im({
    img,
    count
}) {
    counts = count;
    document.querySelector(".newsPre_popup").classList.add("active");
    document.querySelector(".newsPre_popup_img img").src = img;
}
document.querySelector(".newsPre_popup").addEventListener("click", (e) => {
    if (e.target.classList.contains("active")) {
        document.querySelector(".newsPre_popup").classList.remove("active");
    }
})
document.querySelector(".newsPre_popup_swiper.left").addEventListener("click", () => {
    if (counts - 1 < 0) {
        counts = max - 1;
    } else {
        counts--;
    }
    imgs[counts].click();
})
document.querySelector(".newsPre_popup_swiper.right").addEventListener("click", () => {
    if (counts + 1 == max) {
        counts = 0;
    } else {
        counts++;
    }
    imgs[counts].click();
})
</script>