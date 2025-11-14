<?php

require_once CLASSES . "Info.php";

$INF = new Info($DB);
$district = $INF->listDistrict();

// debug($district);
// Функция для поиска объекта по значению свойства
function findObjectByProperty($array, $property, $value)
{
    foreach ($array as $object) {
        if (isset($object[$property]) && $object[$property] == $value) {
            return $object;
        }
    }
    return null; // Возвращаем null, если объект не найден
}

$ALL_LIST = $INF->allGlobList();

$districtIts = findObjectByProperty($ALL_LIST, "translit", $pagesNavigation[2]);
// debug($districtIts["jk"][0]['home_list']);
echo '<script>
            document.title = "Наши объекты | '.$districtIts['name'].'";
            document.querySelector(`meta[name="description"]`).setAttribute("content", "Наши объекты | '.$districtIts['name'].'");
</script>';
?>

<section class="nashProekt">
    
    <?php if (isset($pagesNavigation)): ?>
        <div class="container breadcrumb flex">
            <a href="/" class="breadcrumb-item t16">
                Главная
            </a>
            <a href="/objekts/" class="breadcrumb-item t16">
                Наши объекты
            </a>
            <a href="" class="breadcrumb-item active t16">
            <?= $districtIts['name'] ?>

            </a>
        </div>

    <?php endif ?>
    <div class="container">
        <h2 class="ani ani-1">
            <?= $districtIts['name'] ?>
        </h2>

        <div class="nashProekt_content">
            <?php foreach ($districtIts["jk"] as $key): ?>
                <a href="/objekts/<?= $districtIts["translit"] ?>/<?= $key['translit'] ?>/<?= $key['home_list'][0]['translit'] ?>" class="nashProekt_item ">
                    <div class="nashProekt_item_text">
                        <h3 class="nashProekt_item_name"><?= $key['name'] ?></h3>
                        <p class="nashProekt_item_local">
                            <img src="./img/nashProekt/local.png" alt="">
                            <?php
                            echo $key["home_list"][0]['street'];
                            foreach ($key["home_list"] as $k => $v) {
                                echo $k == count($key["home_list"]) - 1 ? " " . $v['number'] : " " . $v['number'] . ", ";
                            }
                            ?>
                        </p>
                    </div>

                    <button class="button nashProekt_item_but"
                        >
                        подобрать
                    </button>

                    <img class="nashProekt_item_img" src="./img/nashProekt/housingСomplex/<?= $key['translit'] ?>.jpg"
                        alt="<?= $key['name'] ?>">

                    <div class="nashProekt_item_list">
                        <div class="nashProekt_item_list-i">
                            <div class="nashProekt_item_list_item">
                                <img class="nashProekt_item_list_item_img" src="img/objects/<?= $key["translit"] ?>-bw.png"
                                    alt="">
                                    <b>
                                    <?= $key['name'] ?>
                                    </b>
                            </div>
                        </div>
                        <div class="nashProekt_item_list-t">
                            <p class="t24">
                                <?php if ($key['home_list'][0]['product_list']['term'] == 'Дом сдан'): ?>
                                    <b>
                                        <?= $key['home_list'][0]['product_list']['term'] ?>
                                    </b>
                                <?php else: ?>
                                    Срок сдачи: <br>
                                    <b>
                                        <?= $key['home_list'][0]['product_list']['term'] . " " . $key['home_list'][0]['product_list']['term_age'] ?>
                                    </b>
                                <?php endif ?>

                            </p>
                        </div>
                    </div>
                </a>

            <?php endforeach ?>
        </div>
    </div>
</section>