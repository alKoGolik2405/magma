<?php

class Info
{
    private $DB;

    public function templateDb($table, $id = NULL)
    {
        $query = "SELECT * FROM $table WHERE id='$id'";
        return $this->DB->query($query)[0];
    }

    public function ListKatlog()
    {
        $query = "SELECT * FROM `catalog_product_list` WHERE 1";

        $rezult = $this->DB->query($query);

        $arr = [];
        if ($rezult) {
            $i = 0;
            foreach ($rezult as $key) {
                if ($key["status_kvartir"] != 94) {
                    $arr[$i]["infoProduct"] = $key;
                    $id = $key["id"];
                    $queryGal = "SELECT * FROM `catalog_galery_list` WHERE product_list_id='$id' and galery_type_id=7";

                    $listGal = $this->DB->query($queryGal);
                    $arr[$i]["gallari"]["shema"] = $listGal[0]["files"];
                    $queryGal = "SELECT * FROM `catalog_galery_list` WHERE product_list_id='$id' and galery_type_id=2";

                    $listGal = $this->DB->query($queryGal);
                    $arr[$i]["gallari"]["planirovka"] = $listGal[0]["files"];
                    // имя дома
                    $home = $this->templateDb("catalog_home_list", $key['home_id']);
                    $arr[$i]["infoProduct"]["home_name"] = $home["street"] . ", " . $home["number"];
                    $sort_list = [];
                    // для облегчения сортировки продукции создаю переменную содержащую все возможные данные для фильтрации
                    $sort_list = array_merge(json_decode($key["count_room"]), (array) json_decode($key["features_layout"]));
                    // $arr[$i]["infoProduct"]["sort_list"]=array_push($arr[$i]["infoProduct"]["sort_list"], $home["category_id"]."g");
                    $sort_list = array_merge($sort_list, (array) json_decode($key["view"]));

                    if ($key["advantages"]) {
                        $sort_list = array_merge($sort_list, json_decode($key["advantages"]));

                    }
                    array_push($sort_list, $home["category_id"] . "g");
                    array_push($sort_list, $key["height"]);
                    array_push($sort_list, $key["term"]);
                    $arr[$i]["infoProduct"]["sort_list"] = $sort_list;

                    $countRoomId = json_decode($key["count_room"])[0];
                    $countRoom = "SELECT * FROM `catalog_filter_template` WHERE id=$countRoomId";
                    if ($listRoom = $this->DB->query($countRoom)) {
                        // $arr[$i]["infoProduct"]["count_room"]=$listRoom[0];
                        $arr[$i]["infoProduct"]["count_name"] = $listRoom[0]["name"];
                        $arr[$i]["infoProduct"]["count_cat"] = $listRoom[0]["translit"];
                    }

                    $i++;
                }


            }
        }
        // debug($arr);
        return $arr;



    }
    public function List($id)
    {
        $li = $this->templateDb("catalog_product_list", $id);

        // получаем список всех фильтров
        $query = "SELECT * FROM `catalog_filter_template` WHERE 1";
        $filterList = $this->DB->query($query);

        $li["count_room"] = $this->listParam($li["count_room"], $filterList);

        $query = "SELECT * FROM `catalog_filter_template` WHERE `name`='" . $li["count_room"][0] . "'";
        $tit = $this->DB->query($query);
        $li["name_zakaz"] = $tit[0]["name_zakaz"];


        $li["features_layout"] = $this->listParam($li["features_layout"], $filterList);
        $li["view"] = $this->listParam($li["view"], $filterList);
        if ($li["advantages"] != NULL) {
            $li["advantages"] = $this->listParam($li["advantages"], $filterList);
        }

        foreach ($filterList as $ki) {
            if ($ki["id"] == $li["term"]) {
                $li["term"] = $ki["name"];
            }
        }
        $li["home_id"] = $this->templateDb("catalog_home_list", $li["home_id"]);

        $li["home_id"]["advantages"] = $this->listParam($li["home_id"]["advantages"], $filterList);


        $li["home_id"]["infrastructure"] = $this->listParam($li["home_id"]["infrastructure"], $filterList);
        $li["home_id"]["category_id"] = $this->templateDb("catalog_category_list", $li["home_id"]["category_id"]);
        $li["home_id"]["category_id"]["parent_id"] = $this->templateDb("catalog_category_list", $li["home_id"]["category_id"]["parent_id"]);

        $id = $li["home_id"]["id"];
        $queryGal = "SELECT * FROM `catalog_galery_list` WHERE product_list_id='$id' and galery_type_id=8";
        $listGal = $this->DB->query($queryGal);
        // debug($listGal);

        if ($listGal) {
            $li["gallari"]["shema_etaze"] = $listGal[0]["files"];

        }

        $id = $li["id"];
        $queryGal = "SELECT * FROM `catalog_galery_list` WHERE product_list_id='$id' and galery_type_id=7";
        $listGal = $this->DB->query($queryGal);
        $li["gallari"]["shema"] = $listGal[0]["files"];


        $queryGal = "SELECT * FROM `catalog_galery_list` WHERE product_list_id='$id' and galery_type_id=2";
        $listGal = $this->DB->query($queryGal);
        if (empty($listGal)) {
            $li["gallari"]["3d"] = '';

        } else {
            $li["gallari"]["3d"] = $listGal[0]["files"];

        }
        return $li;
    }


    // функция по фильтрации по лучении имени фильтра
    private function listParam($param, $filterList)
    {
        $ar = [];
        foreach (json_decode($param) as $key) {
            foreach ($filterList as $ki) {
                if ($ki["id"] == $key) {
                    $ar[] = $ki["name"];
                }
            }
        }
        return $ar;
    }
    public function listDistrict()
    {
        $query = "SELECT * FROM `catalog_category_list` WHERE parent_id=0 ORDER BY `sort` ASC";
        $district = $this->DB->query($query);

        foreach ($district as $key => $val) {
            $query = "SELECT * FROM `catalog_category_list` WHERE parent_id=$val[id] ORDER BY `sort` ASC";
            $jk = $this->DB->query($query);
            $district[$key]["jk"] = $jk;

            for ($i=0; $i < count($jk); $i++) {
                $id=$jk[$i]['id'];
                $query = "SELECT `street`, `number` FROM `catalog_home_list` WHERE `category_id` = " . intval($id);

                $home = $this->DB->query($query);

                $district[$key]["jk"][$i]["ul"]=$home;

            }
        }

        return $district;
    }
    public function FromWhat($table, $translit){
        $query = "SELECT * FROM $table WHERE translit='$translit'";
        $ret = $this->DB->query($query)[0];
        return $ret;
    }
    public function allGlobList() {

        // получаем список всех фильтров
        $query = "SELECT * FROM `catalog_filter_template` WHERE 1";
        $filterList = $this->DB->query($query);

        // Получаем все записи с parent_id = 0
        $query = "SELECT * FROM `catalog_category_list` WHERE parent_id = 0 ORDER BY `sort` ASC";
        $district = $this->DB->query($query);

        foreach ($district as $key => $val) {
            // Получаем дочерние элементы для текущего элемента
            $query = "SELECT * FROM `catalog_category_list` WHERE parent_id = $val[id] ORDER BY `sort` ASC";
            $jk = $this->DB->query($query);

            $district[$key]["jk"] = $jk;

            // Получаем записи из catalog_home_list для текущего элемента
            $query = "SELECT * FROM `catalog_home_list` WHERE category_id = $val[id]";
            $homeList = $this->DB->query($query);

            // Добавляем записи в home_list
            $district[$key]["home_list"] = $homeList;

            // Добавляем записи в home_list для дочерних элементов
            foreach ($jk as $jkKey => $jkVal) {
                $query = "SELECT * FROM `catalog_home_list` WHERE category_id = $jkVal[id]";
                $homeList = $this->DB->query($query);
                $district[$key]["jk"][$jkKey]["home_list"] = $homeList;
            }


            // Добавляем записи из catalog_product_list для каждого элемента в home_list дочерних элементов
            foreach ($jk as $jkKey => $jkVal) {
                if (!empty($district[$key]["jk"][$jkKey]["home_list"])) {
                    foreach ($district[$key]["jk"][$jkKey]["home_list"] as $homeKey => $homeVal) {



                        $query = "SELECT * FROM `catalog_product_list` WHERE home_id = $homeVal[id]";
                        $productList = $this->DB->query($query)[0];




                            foreach ($filterList as $ki) {
                                if ($ki["id"] == $productList["term"]) {
                                    $productList["term"] = $ki['name'];
                                }
                            }

                        $district[$key]["jk"][$jkKey]["home_list"][$homeKey]["product_list"] = $productList;
                    }
                }
            }
        }

        return $district;
    }


    public function __construct($DB)
    {
        $this->DB = $DB;
    }
}


?>