<?php 
function debug($array, $param=NULL){
	echo '<div class="debug_block" style="position: fixed;left: 0px;bottom: 0px;font-size:12px;background:#000;color:#fff;font-weight:100;height: 80vh;width: 50%;overflow: auto;z-index: 40000;padding:20px;text-align:left;"><pre style="color:#fff">';
	print_r($array);
	echo '</pre></div>';
	if ($param!=NULL) {
		exit;
	}
}
require_once "options.php";

require_once BLOC."head.php";
require_once BLOC."loader.php";
require_once BLOC."header.php";
?>
<main>

    <?php 




// $_GET["id"]=$pageInfo["category"];
// if ($pageInfo["pages"]=="katalog" && isset($pageInfo["category"]) && $pageInfo["category"]!="") {
	
// }
if (!file_exists(PAGES.$pageInfo["pages"].".php")) {
	
		if ($pageInfo["pages"]=='') {
			require_once PAGES."main.php";

		}else{
			http_response_code(404);
			require_once PAGES."404.php";
		}
		// foreach ($url as $key) {
		// 	if ($key["translit"]==$pageInfo["pages"]) {
		// 		$pages = $key;
		// 	}
		// }
	
}else{

	if ($pageInfo["pages"]=="katalog" && isset($pageInfo["info"]) && $pageInfo["info"]!="") {
			require_once PAGES."kvartir.php";

	}else{
		require_once PAGES.$pageInfo["pages"].".php";
	}
	
}


//    debug($pageInfo);
?>

</main>
<?php 

require_once BLOC."footer.php";

?>