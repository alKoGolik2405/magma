<?php 


//Вывод массивов в дебаг окно
function debug($array, $param=NULL){
	echo '<div class="debug_block" style="position: fixed;left: 0px;bottom: 0px;font-size:12px;background:#000;color:#fff;font-weight:100;height: 80vh;width: 50%;overflow: auto;z-index: 40000;padding:20px;text-align:left;"><pre style="color:#fff">';
	print_r($array);
	echo '</pre></div>';
	if ($param!=NULL) {
		exit;
	}
}

//Подключение к базе данных GO
function ConnectDB(){
	$optionSQL = include SAGA_FN.'options.php';
	$mysqli = mysqli_connect($optionSQL['host'], $optionSQL['username'], $optionSQL['password'], $optionSQL['db_name']) or die(mysqli_error($mysqli));
	$mysqli->set_charset($optionSQL['charset']);
	return $mysqli;
}





/*-------------------------- Навигация по сайту ------------------------*/

$uri_main = MAIN_PAGES;

//обробатываем URL GO
function GoUrlInfo($id = 1){
	$link = $_SERVER["REQUEST_URI"];
	//Проверяем параметр GET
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

	return $pageInfo; 
}


//Навигация по сайту GO
function selectRow($table, $column, $value){

	$connect = ConnectDB();       
	$bases = "SELECT * FROM $table WHERE $column = '$value'";
	if($infoDB = $connect->query($bases)){
		$mass= $infoDB->fetch_all(MYSQLI_ASSOC);
		$message = "<p>Удачное подключение</p>";
	}
	else{
		debug ("<p>Не могу выбрать из таблицы ($table) строку ($column = $value) </p>", 1);
	}
	foreach ($infoDB = $connect->query($bases) as $key) {
	}


	if ($infoDB->num_rows == 0){
		$new_url="/error404";
		header('Location: '.$new_url);
		close();
	}
	else{
		return $key;
	}
	mysqli_close($connect);
}


function getPageData(){
	$link='/'.GoUrlInfo()['pages'];

	if (($data = selectRow('url','link', $link)) !== false){ 
		return selectRow('pages', 'url', $link); 
	}
	else { 
		return selectRow('pages', 'url', '/error404'); 
	} 
}


/* ================= НОВОСТИ =================== */

function goCatNewsInfo($id){

	$connect = ConnectDB();       
	$bases = "SELECT * FROM cat_news WHERE id=$id";
	if($infoDB = $connect->query($bases)){
		$mass= $infoDB->fetch_all(MYSQLI_ASSOC);
		$message = "<p>Удачное подключение</p>";
	}
	else{
		return $message = "<p>Не могу выбрать из таблицы ($bases) </p>";
	}

	foreach ($infoDB = $connect->query($bases) as $key) {
		$info = $key;
	}
	return $info;
	mysqli_close($connect);
}


function newsListCategory($cat = 1){

	$connect = ConnectDB();       
	$bases = "SELECT * FROM cat_news ORDER BY prior";
	if($infoDB = $connect->query($bases)){
		$mass= $infoDB->fetch_all(MYSQLI_ASSOC);
		$message = "<p>Удачное подключение</p>";
	}
	else{
		return $message = "<p>Не могу выбрать из таблицы ($bases) </p>";
	}

	$info = '<div class="tabs__nav news__category">';
	foreach ($infoDB = $connect->query($bases) as $key) {
		if ($key["id"] == $cat) {
			$active = 'active';
		}else{
			$active = '';
		}
		$info .= '
		<button class="tabs__nav-btn news__category-btn link '.$active.'" type="button" data-tab="'.$key["id"].'">'.$key["title"].'</button>
		';
	}
	$info .= '</div>';
	return $info;
	mysqli_close($connect);
}
// получение информации о карточке с товаром
function CartInfo($translit,$catList,$productList) {
	foreach ($catList as $key) {
		if ($key["translit"]==$translit) {
			foreach($productList as $ki){
				if ($ki["id_category"]==$key["id"]) {
					$newArray[$ki["id"]]=$ki;
				}
			}
		}
	}
	return $newArray;
}
function GoNewsContent($id){
	$connect = ConnectDB();       
	$bases = "SELECT * FROM news WHERE id = '$id'";
	if($infoDB = $connect->query($bases)){
		$mass= $infoDB->fetch_all(MYSQLI_ASSOC);
		$message = "<p>Удачное подключение</p>";
	}
	else{
		return $message = "<p>Не могу выбрать из таблицы ($bases) </p>";
	}

	foreach ($infoDB = $connect->query($bases) as $key) {
		$info = $key;
	}
	return $info;
	mysqli_close($connect);
}


function trimText($text, $count=60){
	$mini_text = mb_substr($text, 0, $count);
	$mini_text = strip_tags($mini_text);
	$mini_text = $mini_text.'...';
	return $mini_text;
}







// функиця для подстановки нужного превью
function FindTypeProduct($id){
	$connect = ConnectDB();       
	$bases = "SELECT * FROM template_parameters WHERE id_product = '$id' and id_cat_parameters = '10'";
	if($infoDB = $connect->query($bases)){
		$mass= $infoDB->fetch_all(MYSQLI_ASSOC);
		$message = "<p>Удачное подключение</p>";
	}
	else{
		return $message = "<p>Не могу выбрать из таблицы ($bases) </p>";
	}

	foreach ($infoDB = $connect->query($bases) as $key) {
		return $key['value'];
	}

}

function GoImgProductHover($id,$prodList,$cat){

	//Формируем список категорий одним списком
	$list[$cat['id']]['id']=$cat['id'];
	$list[$cat['id']]['link']=$cat['translit'];
	if ($cat['list']!=0) {
		foreach ($cat['list'] as $key) {
			$list[$key['id']]['id']=$key['id'];
			$list[$key['id']]['link']=$key['translit'];
		}
	}

	//Собираем товары входящие в список категорий   
	foreach ($list as $key) {
		foreach ($prodList as $keyProd) {
			if ($keyProd['id_category'] == $key['id']) {
				$lst[$keyProd['id']]['prod_id']=$keyProd['id'];
				$lst[$keyProd['id']]['type']=FindTypeProduct($keyProd['id']);
				$lst[$keyProd['id']]['link']=$key['link'];
				$lst[$keyProd['id']]['img']=$keyProd['photo'];
			}
		}
	}


	//Ищем товары Стекло-Банка-Разливное
	if (isset($lst)) {
		foreach ($lst as $key) {
			switch ($key['type']) {
				case 11:
				$return['steklo'][]=$key;
				break;
				case 13:
				$return['banka'][]=$key;
				break;
				case 12:
				$return['pet'][]=$key;
				break;

				default:
				$return['razliv'][]=$key;
				break;
			}
		}
	}else{
		$arr['img'] = $cat['images'];
		$arr['link'] =  $cat['translit'];
	}
	

	if (isset($return['steklo'])) {
		return $return['steklo'][0];
	}
	if (isset($return['banka'])) {
		return $return['banka'][0];
	}
	if (isset($return['banka'])) {
		return $return['banka'][0];
	}
	if (isset($return['pet'])) {
		return $return['pet'][0];
	}
	if (isset($return['razliv'])) {
		return $return['razliv'][0];
	}

	$arr['img'] = $cat['images'];
	$arr['link'] =  $cat['translit'];

	// debug($return,1);
	return $arr;
}




function categoryInfo($id){

	$connect = ConnectDB();       
	$bases = "SELECT * FROM cat_news WHERE id = '$id'";
	if($infoDB = $connect->query($bases)){
		$mass= $infoDB->fetch_all(MYSQLI_ASSOC);
		$message = "<p>Удачное подключение</p>";
	}
	else{
		return $message = "<p>Не могу выбрать из таблицы ($bases) </p>";
	}

	foreach ($infoDB = $connect->query($bases) as $key) {
		$info = $key;
	}
	return $info;
	mysqli_close($connect);
}

function newsList($limit = NULL,$cat_id = 1, $pg=1){

	$connect = ConnectDB();
	$newsPage = $limit*$pg; 

	if (!$cat_id) {
		$bases = "SELECT * FROM news";
	}else{
		$bases = "SELECT * FROM news WHERE cat_id = '$cat_id'";
	}
	if ($limit) {
		$bases .= " ORDER BY tms DESC LIMIT ".$limit;
	}else{
		$bases .= " ORDER BY tms DESC";
	}
	


	if($infoDB = $connect->query($bases)){
		$mass= $infoDB->fetch_all(MYSQLI_ASSOC);
		$message = "<p>Удачное подключение</p>";
	}
	else{
		return $message = "<p>Не могу выбрать из таблицы ($bases) </p>";
	}
	$info= '';
	foreach ($infoDB = $connect->query($bases) as $key) {

		
		$info.= '
		<a href="/press_center/'.categoryInfo($key['cat_id'])['tanslit'].'/'.$key['id'].'" class="news__cell">
		<div class="imgContainer"  style="background: url(img/news/'.$key['mid'].'.jpg) no-repeat; background-size: cover;"></div>';
		$stiker = IMAGES_PAGES.'img/news/stiker/'.$key['mid'].'.jpg';
		if (file_exists($stiker)) {
			$info.='<div class="stikerBlock"><img class="stikerNews" src="'.$stiker.'" alt=""></div>';
		} 
		$info.= '
		<h3 class="news__cell-title">
		'.trimText($key['title']).'</h3>
		<p class="news__cell-text">'.trimText($key['mini_text'],100).'</p>
		<div class="news__cell-add">
		<p class="news__cell-category">'.categoryInfo($key['cat_id'])['title'].'</p>
		<p class="news__cell-date">'.$key['date'].'</p>
		</div>
		</a>'
		;
	}
	return $info; //.='<p class="accordion2 news_show-more" data-start="'.$newsPage.'" data-category="'.trim($cat_id).'">Показать еще</p>';
	mysqli_close($connect);
}


function translit($value)
{
	$converter = array(
		'а' => 'a',    'б' => 'b',    'в' => 'v',    'г' => 'g',    'д' => 'd',
		'е' => 'e',    'ё' => 'e',    'ж' => 'zh',   'з' => 'z',    'и' => 'i',
		'й' => 'y',    'к' => 'k',    'л' => 'l',    'м' => 'm',    'н' => 'n',
		'о' => 'o',    'п' => 'p',    'р' => 'r',    'с' => 's',    'т' => 't',
		'у' => 'u',    'ф' => 'f',    'х' => 'h',    'ц' => 'c',    'ч' => 'ch',
		'ш' => 'sh',   'щ' => 'sch',  'ь' => '',     'ы' => 'y',    'ъ' => '',
		'э' => 'e',    'ю' => 'yu',   'я' => 'ya',

		'А' => 'a',    'Б' => 'b',    'В' => 'v',    'Г' => 'g',    'Д' => 'd',
		'Е' => 'e',    'Ё' => 'e',    'Ж' => 'zh',   'З' => 'z',    'И' => 'i',
		'Й' => 'y',    'К' => 'k',    'Л' => 'l',    'М' => 'm',    'Н' => 'n',
		'О' => 'o',    'П' => 'p',    'Р' => 'r',    'С' => 's',    'Т' => 't',
		'У' => 'u',    'Ф' => 'f',    'Х' => 'h',    'Ц' => 'c',    'Ч' => 'ch',
		'Ш' => 'sh',   'Щ' => 'sch',  'Ь' => '',     'Ы' => 'y',    'Ъ' => '',
		'Э' => 'e',    'Ю' => 'yu',   'Я' => 'ya',

		'-' => '_',    '/' => '',    '\\' => '',   ' ' => '_',    '$' => '',
		'$' => '',    '&' => '',    '?' => '',    '.' => '',    ',' => '_',
		'*' => '',    '@' => '',    '!' => '_',    '|' => '_',    '\'' => ''
		,   '"' => ''
	);

	$value = strtr($value, $converter);
	return mb_strtolower($value);
}



if (isset($_POST['dop_list']) && isset($_POST['cat_id'])) {
	$dopList = $_POST['dop_list'];
	$catId = $_POST['cat_id'];
	if($catId == ' '){ $catId = null;}
	echo newsList( $catId, $dopList);

}

function GoUslugiContent($page){

	switch ($page) {
		case 'first_site':
		return "Разработка сайтов визиток";
		case 'mysite':
		return "Разработка корпоративных и промо сайтов";
		case 'shop_site':
		return "Разработка интернет-магазинов MyShop";
		case 'promo_site':
		return "Разработка Промо сайтов и лендингов";
		case 'gos_web':
		return "Сайты для правительства, администрации, думы, учреждений";
		case '1c_bitrix':
		return "Разработка интернет-магазинов 1С Битрикс";
		case 'free_support':
		return "Сопровождение сайта с оплатой по факту";
		case 'business_support':
		return "Сопровождение сайтов для бизнеса";
		case 'gos_web_support':
		return "Сопровождение Государственных и муниципальных сайтов";
		case 'marketing_customer_support':
		return "Сопровождение интернет магазинов";
		case 'shop_support':
		return "Маркетинг сопровождение клиентов";
		case '1c_bitrix':
		return "Разработка интернет-магазинов 1С Битрикс";

		default:
		return "ООО 'АГАТЕЧ Корпорейшн'";
		break;
	}


};




//Добавление, редактирование, кдаление записи в БД с выводом статуса операции
function GoInfoDB($query){
	$connect = ConnectDB(); 
	if ($result = mysqli_query($connect, $query) or die(mysqli_error($connect))) {
		$message['error'] = 0;
		$message['message'] = 'Запись прошла удачно';
		return $message;
	}else{
		$message['error'] = 1;
		$message['message'] = 'Что-то пошло не так';
		return $message;
	}
}


//Записываем отзывы в базу
function GoInfoInData($data){

	$text = htmlspecialchars($data['text'], ENT_QUOTES);
	$name = htmlspecialchars($data['name'], ENT_QUOTES);
	$tel = htmlspecialchars($data['tel'], ENT_QUOTES);
	$sity = htmlspecialchars($data['sity'], ENT_QUOTES);
	$theme = htmlspecialchars($data['theme'], ENT_QUOTES);
	$theme = htmlspecialchars($data['theme'], ENT_QUOTES);
	$data = time();

	$query = "INSERT INTO feedback (theme, name, tel, sity, text, datatime)
	VALUES ('$theme', '$name', '$tel', '$sity', '$text', '$data')";
	return GoInfoDB($query);
}


function goImgParam($param, $id){
	foreach ($param as $key) {
		if ($key['id_cat_parameters'] == $id) {
			switch ($key['value']) {
				case '4,0':
				$img="a_4_0.png";
				break;

				case '4,2':
				$img="a_4_2.png";
				break;

				case '4,5':
				$img="a_4_5.png";
				break;

				case '4,6':
				$img="a_4_6.png";
				break;

				case '4,8':
				$img="a_4_8.png";
				break;

				case '4,9':
				$img="a_4_9.png";
				break;

				case '5,0':
				$img="a_5_0.png";
				break;

				case '5':
				$img="a_5_0.png";
				break;

				case '6,3':
				$img="a_6_3.png";
				break;

				case '8,0':
				$img="a_8_0.png";
				break;

				case '8':
				$img="a_8_0.png";
				break;

				case '10':
				$img="p_10.png";
				break;

				case '11':
				$img="p_11.png";
				break;

				case '12':
				$img="p_12.png";
				break;

				case '13':
				$img="p_13.png";
				break;

				case '14':
				$img="p_14.png";
				break;

				case '16':
				$img="p_16.png";
				break;

				case '17':
				$img="p_17.png";
				break;

				default:
				$img=false;
				break;
			}
			return $img;
		}
	}

	return false;

}

function goValueInID($array, $id){
	foreach ($array as $key) {
		if ($key['id_cat_parameters'] == $id) {
			return $key;
		}
	}
	return false;
} 

function goValueInIDParam($array, $id){
	foreach ($array as $key) {
		if ($key['id_cat_parameters'] == $id) {
			return $key;
		}
	}
	return false;
}


function GoParentTypeProduct($idProd,$DB){
	if ($idProd=="") {
		return false;
	}
	$list = $DB->query("SELECT * FROM `template_parameters` WHERE id_cat_parameters=6 and value = $idProd");
	$i=0;
	foreach ($list as $key) {
		$idProd=$key['id_product'];
		$array[] = $DB->query("SELECT * FROM `product` WHERE id=$idProd")[0];
	}
	$arr_id=[];
	foreach ($array as $key) {
		if (!in_array($key["id_category"],$arr_id)) {
			$arr_id[]=$key["id_category"];
			$array2[] =$key;
			$i++;
		}
		if ($i==4) {
			break;
		}
	}
	if (isset($array2)) {
		return $array2;
	}else{
		return false;
	}
}



function GoCatLink($id,$DB){
	$list = $DB->query("SELECT * FROM `category_list` WHERE id=$id")[0];
	return $list['translit'];
}

function goProductName($id,$DB){
	$list = $DB->query("SELECT * FROM `category_list` WHERE id=$id")[0];
	return $list;
}