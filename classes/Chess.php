<?php 

class Chess{
	private $DB;
	
	
	public function listJk(){
        $query="SELECT * FROM `catalog_category_list` ";

        $jk = $this->DB->query($query);

        $t=[];
        for ($i=4; $i < count($jk); $i++) { 
            $id=$jk[$i]['id'];
            $query = "SELECT `street`, `number` FROM `catalog_home_list` WHERE  `category_id` = " . intval($id);

            $home = $this->DB->query($query);

            $jk[$i]["ul"]=$home;
            $t[]=$jk[$i];

        }
        return $t;
    }

    public function listHome($j){

      

        $query="SELECT * FROM `catalog_category_list` WHERE translit = '$j'";

        $id = $this->DB->query($query)[0]["id"];

        $query="SELECT * FROM `catalog_home_list` WHERE category_id = $id";

        $j = $this->DB->query($query);
       
        return $j;
    }
    public function itsHome($j){

        
       
        $query="SELECT * FROM `catalog_home_list` WHERE translit = '$j'";
        $home = $this->DB->query($query)[0];
        return $home;
    }

    public function listProduct($j){
        // получаем id дома по пришедшему translit
        

        $id = $this->itsHome($j)["id"];
        
        // получаем список квартир в соответствии с полученным id

        $query="SELECT * FROM `catalog_product_list` WHERE home_id = $id";

        $j = $this->DB->query($query);
        // проверяем квартира с ремонтом или нет
        foreach ($j as $key => $value) {
            if (in_array('50',json_decode($value["advantages"])) ) {
                $j[$key]["status_kvartir"]=$j[$key]["status_kvartir"]."50";
            }
        }
        // debug($j);

        // подключаем галерею
        $query="SELECT * FROM `catalog_galery_list` WHERE galery_type_id=7";

        $imgList = $this->DB->query($query);
           foreach ($j as $k => $v) {
        foreach ($imgList as $key => $value) {
                if ($value["product_list_id"]==$v["id"]) {
                    $j[$k]["gallari"]=$value["files"];
                }
        }
           }
        //    debug($j,1);

        // список параметров типов помещений 
        $query="SELECT * FROM `catalog_filter_template` WHERE parent_id = 5";

        $cft = $this->DB->query($query);
        // debug($cft,1);

        foreach ($j as $k => $v) {
            foreach ($cft as $key => $value) {
               if (json_decode($v["count_room"])[0]==$value["id"]) {
                $j[$k]["count_room"]=$value;
               }
            }
        }
        // сортируем и делим по этажам 
        $arr=[];

        foreach ($j as $key) {
            $arr[$key['name']]=$key;
        }
        ksort($arr);
        $j=$arr;
        
        $ar=[];
        foreach ($j  as $k) {
            if (strpos($k["etazh"],"-") ) {
                $letazh=explode("-",$k["etazh"]);
                    $ar[$letazh[0]][]=$k;
                    
                 
            }else{
                $ar[$k["etazh"]][]=$k;
            }
        }
        $j=$ar;
        ksort($j);
        return  $j ;
    }

    public function listPlanir($id){
        $query = "SELECT * FROM `catalog_galery_list` WHERE galery_type_id=8 and product_list_id='$id' and status='1'";
        
        $list = $this->DB->query($query); 
        foreach ($list as $key => $value) {
            $list[$key]["files"]=json_decode($value["files"]);
        }
        return $list;

    }
	
    public function __construct($DB){
		$this->DB=$DB;
	}
}

?>