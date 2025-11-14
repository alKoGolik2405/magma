<?php

require_once "../classes/Info.php";
require_once "../classes/DataBase.php";

function debug($array, $param=NULL){
	echo '<div class="debug_block" style="position: fixed;left: 0px;bottom: 0px;font-size:12px;background:#000;color:#fff;font-weight:100;height: 80vh;width: 50%;overflow: auto;z-index: 40000;padding:20px;text-align:left;"><pre style="color:#fff">';
	print_r($array);
	echo '</pre></div>';
	if ($param!=NULL) {
		exit;
	}
}



if ($_GET['katalog']!= '') {
    $DB = new DataBase;
    $info=new Info($DB);  
    $list = $info->ListKatlog();
    echo json_encode($list);

}





?>