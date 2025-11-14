<?php 
require_once "classes/DataBase.php";
// require_once "connect/mail.php";


ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

define("MAIN_PAGES", $_SERVER["REQUEST_SCHEME"].'://'.$_SERVER['SERVER_NAME'].'/');
define("MAIN", __DIR__.'/');
define("BLOC", MAIN.'bloc/');
define("CLASSES", MAIN.'classes/');
define("PAGES", MAIN.'pages/');



$query = "SELECT * FROM `url`";
    $DB = new DataBase();
	// debug($DB);

	$url = $DB->query($query);


$link = $_SERVER["REQUEST_URI"];

$gets=explode("?",$link);

if (isset($gets[1])) { $get = $gets[1];}else{ $get = NULL; }

$arr_info=explode("/",$gets[0]);
if ($arr_info[1] == 'index.php' || $arr_info[1] == 'index.html' ) {
	$arr_info[1]='';
}

$x=0;
$pageInfo = [
	'gets' => $get,
	'pages' => $arr_info[1]
];


foreach ($arr_info as $i) {
	$x = $x+1;
	if ($x == 2){ $link = $i; } 
	if ($x == 3){ $pageInfo["category"] = $i; }
	if ($x == 4){ $pageInfo["info"] = $i; }
	if ($x > 4){ 
		$pageInfo["parm"][] = $i;
	}
}

if ($pageInfo["pages"]!="") {
    foreach ($url as $key) {
        if ($key["translit"]==$pageInfo["pages"]) {
            $pages = $key;
    
        }
    }
}else{
    $pages  =$url[0];
}


//debug($pageInfo["pages"]);

?>