<?php
class Product_Model{
	static function get_featured_products(){
		$sql = "SELECT A.id, A.alias, A.name, A.simple ,A.spesial , A.images, A.price,  C.id as category_id, C.name as category_name, C.alias as category_alias
		FROM tb_products A INNER JOIN tb_products_catproducts B ON A.id = B.product_id
		INNER JOIN tb_catproducts C ON B.category_id = C.id
		WHERE A.status = 'Y' AND A.featured = 1
		ORDER BY C.name ASC, A.name ASC
		LIMIT 4
		";
		return $featuredproducts = izy::getAll($sql);
	}

	static function get_topnew_products(){
		$sql = "SELECT A.id, A.alias, A.name, A.simple, A.images, A.spesial, A.price,  C.id as category_id, C.name as category_name, C.alias as category_alias
		FROM tb_products A INNER JOIN tb_products_catproducts B ON A.id = B.product_id
		INNER JOIN tb_catproducts C ON B.category_id = C.id
		WHERE A.status = 'Y' AND A.new = 'Y'
		ORDER BY A.id DESC
		LIMIT 4
		";
		return $topnewproducts = izy::getAll($sql);
	}

	static function get_bestseller_products(){
		$sql = "SELECT A.id, A.alias, A.name, A.simple, A.images, A.spesial, A.price,  C.id as category_id, C.name as category_name, C.alias as category_alias
		FROM tb_products A INNER JOIN tb_products_catproducts B ON A.id = B.product_id
		INNER JOIN tb_catproducts C ON B.category_id = C.id
		WHERE A.status = 'Y' AND A.terlaris = 1
		ORDER BY C.name ASC, A.name ASC
		LIMIT 4
		";
		return $bestsellerproducts = izy::getAll($sql);
	}

	static function get_catproducts(){
		//-- listing data category product
		$datacatproduct = izy::getAll("SELECT id, name, alias 
			FROM tb_catproducts 
			WHERE parent_id = 0
			ORDER BY name ASC, id ASC");


		foreach ($datacatproduct as $key => $catproduct) {
			$datasubcatproduct = izy::getAll("SELECT id, name, alias 
				FROM tb_catproducts 
				WHERE parent_id=?
				ORDER BY name ASC", array($catproduct['id']));


			$datacatproduct[$key]['jumlahsubcat'] = count($datasubcatproduct);
			$datacatproduct[$key]['datasubcat'] = $datasubcatproduct;
			$i++;
		}
		return $datacatproduct;
	}

	static function get_all_product_with_catproduct(){
		$resultdata = array();
		$datacatproduct = self::get_catproducts();
		foreach ($datacatproduct as $key => $value) {
			$catproduct = (object)$value;
			$result = array();
			if($catproduct->jumlahsubcat > 0){
				foreach ($catproduct->datasubcat as $key => $subcat) {
					$subcat = (object)$subcat;
					$result = get_object_vars($subcat);
					$result['dataproduct'] = self::fetch_products(0, 4, 
						" AND C.id='$subcat->id' ", $orderbySQL=" ORDER BY RAND() ");
					$resultdata[] = $result;
				}
			}else{
				$result = get_object_vars($catproduct);
				$result['dataproduct'] = self::fetch_products(0, 4, 
						" AND C.id='$catproduct->id' ", $orderbySQL=" ORDER BY RAND() ");
				$resultdata[] = $result;
			}
		}



		return $resultdata;
	}
	
	static function fetch_products($rowindex = 0, $rowperview= 6, $searachSQL="", $orderbySQL=""){
		$sql = "SELECT A.id, A.alias, A.name, A.simple, A.images, A.spesial, A.price,  C.id as category_id, C.name as category_name, C.alias as category_alias
		FROM tb_products A INNER JOIN tb_products_catproducts B ON A.id = B.product_id
		INNER JOIN tb_catproducts C ON B.category_id = C.id
		WHERE A.status = 'Y' $searachSQL $orderbySQL	
		LIMIT $rowindex, $rowperview
		";
		return izy::getAll($sql);
	}

	static function get_wishlist_product(){
		if(isset($_SESSION['login_customer']['wishlist'])){
			return $_SESSION['login_customer']['wishlist'];
		}
		$datawishlist = izy::getAll("SELECT product_id 
			FROM tb_wishlist
			WHERE customer_id=?
			ORDER BY id DESC", array($_SESSION['login_customer']['id']));
		foreach ($datawishlist as $key => $value) {
			$_SESSION['login_customer']['wishlist'][] = $value;
		}

		return $_SESSION['login_customer']['wishlist'];
	}

	static function insert_wishlist_product($product_id){
		$wishlist = izy::dispense('tb_wishlist');
		$wishlist->product_id = $product_id;
		$wishlist->customer_id = $_SESSION['login_customer']['id'];
		return izy::store($wishlist);
	}
}
?>