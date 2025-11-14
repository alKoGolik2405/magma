<?php 
class Router{
	private $pages;
	private $DB;
	public $array;

//Навигация по сайту GO

//обробатываем URL GO
	private function GoUrlInfo($id){
		$link = $_SERVER["REQUEST_URI"];
		$get_info=explode("?",$link);
		$arr_info=explode("/",$link);
		$x=0;
		$work = [
			'cat_work' => ''
		];
		foreach ($arr_info as $i) {
			$x = $x+1;
			if ($x == 2){ $link = "/".$i; } 
			if ($x == 3){ $work["cat_work"] = "/".$i; }
			if ($x == 4){ $new_url="http://sp-73.ru/";
			header('Location: '.$new_url);
			close(); }
		}

		if($id==1){ return $link; } else { return $work; }
	}

// $cat_pages=GoUrlInfo(2);

//Навигация по сайту GO
	private function selectRow($table, $column, $value){

		$infoDB = $this->DB->query("SELECT * FROM $table WHERE $column = '$value'");
		if ($infoDB == " "){
			$new_url="/error";
			header('Location: '.$new_url);
			close();
		}
		else{
			return $key;
		};
	}

	private function getPageData(){
		$link=$this->array['pages']['link'];
		if (($data = $this->selectRow('url','link', $link)) !== false){ 
			return $this->selectRow('pages', 'url', $link); 
		}else { 
			return $this->selectRow('pages', 'url', '/error'); 
		} 
	}

	private function TakeLink($link){
		$arr_info=explode("?",$link);
		$i=0;
		foreach ($arr_info as $key) {
			if ($i==0) {
				$info['link']=$key;
			}else{
				$info['get']=$key;
			}
			$i++;
		}
		return $info;
	}

// Конструктор 
	public function __construct($DB, $pages){
		$this->DB = $DB;
		$this->array['pages'] = $this->TakeLink($pages);
		$this->getPageData();
		return $this->array;
	}
}

?>