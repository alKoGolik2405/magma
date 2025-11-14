<?php
$news = file_get_contents("data/news.json");
$news = json_decode($news, true);

// $news = array_slice($news, 0, 4);
// debug(strtotime('13.03.2025'));
?>

<section id="news" class="news">
    <div class="container">
        <h2 class="ani ani-3">
            Новости
        </h2>
        <div class="news_list ani ani-2 glav">

        <?php
        foreach ($news as $key => $value) {
            echo '
            <div class="news_item">
                <div class="news_item-img">
                 <picture>
                        <!-- WebP изображение -->
                        <source srcset="'.$value["imgWebp"].'".webp" type="image/webp"
                            alt="'.$value["title"].'" loading="lazy">
                        <!-- Поддержка для браузеров, которые не поддерживают WebP -->
                        <img src="'.$value["img"].'" alt="'.$value["title"].' loading="lazy"">
                    </picture>
                    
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
        <a href="/#news" onclick="allNews()" class="news_all">
        все новости
    </a>
    </div>
</section>