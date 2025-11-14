<?php
$news = file_get_contents("data/news.json");
$news = json_decode($news, true);
?>

<section class="newsAll">
    <div class="container">
        <h1 class="ani ani-3">
            Новости
        </h1>
        <div class="news_list ani ani-2">

        <?php
        foreach ($news as $key => $value) {
            echo '
            <div class="news_item">
                <div class="news_item-img">
                    <img src="'.$value["img"].'" alt="">
                    <div class="news_item-img_more">
                        <a href="/news?newsid='.$value["id"].'" class="button">
                            подробнее
                        </a>
                    </div>
                </div>
                <h3 class="news_item-title">
                    '.$value['title'].'
                </h3>
                <p class="news_item-miniText">
                    '.$value['textPrev'].'
                </p>
                <div class="news_item-foterBlock">
                    <span class="news_item-data"></span>

                    <span class="news_item-data">'.date('d-m-Y',$value['date']).'</span>
                    <img class="news_item-icon" src="/img/news/icon.svg" alt="">
                </div>
            </div>';
        }
        
        ?>
           

        </div>
       
    </div>
</section>