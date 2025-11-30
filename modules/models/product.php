<?php
class Product_Model{
	private static $sql_fetch_products = "SELECT A.id, A.alias, A.name, A.simple, A.images, A.spesial,
		A.price, A.rating_hasil, 
		C.id as category_id, C.name as category_name, C.alias as category_alias
		FROM tb_products A INNER JOIN tb_products_catproducts B ON A.id = B.product_id
		INNER JOIN tb_catproducts C ON B.category_id = C.id
		WHERE A.status = 'Y' ";

	static function get_featured_products(){
		$sql = "SELECT A.id, A.alias, A.name, A.simple ,A.spesial , A.images, A.price,  
		C.id as category_id, C.name as category_name, C.alias as category_alias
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
						" AND C.id='$subcat->id' ", 
						$orderbySQL=" ORDER BY dilihat DESC, rating_hasil DESC, terjual DESC, name ASC ");
					foreach ($result['dataproduct'] as $datakey => $data) $result['dataproduct'][$datakey]['wishlist'] = Product_Model::check_wislist_product_customer($data['id']);
					$resultdata[] = $result;
				}
			}else{
				$result = get_object_vars($catproduct);
				$result['dataproduct'] = self::fetch_products(0, 4, 
						" AND C.id='$catproduct->id' ", $orderbySQL=" ORDER BY dilihat DESC, rating_hasil DESC, terjual DESC, name ASC ");
				foreach ($result['dataproduct'] as $datakey => $data) $result['dataproduct'][$datakey]['wishlist'] = Product_Model::check_wislist_product_customer($data['id']);
				$resultdata[] = $result;
			}
		}

		return $resultdata;
	}
	
	static function fetch_products($rowindex = 0, $rowperview= 6, $searachSQL="", $orderbySQL=""){
		$sql = self::$sql_fetch_products." $searachSQL $orderbySQL LIMIT $rowindex, $rowperview";
		
		return izy::getAll($sql);
	}

	static function count_row_products($searachSQL="", $orderbySQL=""){
		$db = mysqliConnection();
		$sql = self::$sql_fetch_products." $searachSQL $orderbySQL ";
		$rs = $db->query($sql) or die($db->error);
		$jumlahdata = $rs->num_rows;
		$db = $rs = null;
		return $jumlahdata;
	}

	static function get_wishlist_product(){
		if(isset($_SESSION['login_customer']['wishlist'])){
			return $_SESSION['login_customer']['wishlist'];
		}
		$datawishlist = izy::getAll("SELECT product_id 
			FROM tb_wishlist
			WHERE customer_id=?
			ORDER BY id DESC", array($_SESSION['login_customer']['id']));

		$_SESSION['login_customer']['wishlist'] = array();
		foreach ($datawishlist as $key => $value) {
			$_SESSION['login_customer']['wishlist'][] = $value;
		}
		return $_SESSION['login_customer']['wishlist'];
	}

	static function insert_wishlist_product($product_id){
		$wishlist = izy::dispense('tb_wishlist');
		$wishlist->product_id = $product_id;
		$wishlist->customer_id = $_SESSION['login_customer']['id'];
		$wishlist->dtstamp = date('Y-m-d H:i:s');

		unset($_SESSION['login_customer']['wishlist']);

		return izy::store($wishlist);
	}

	static function cek_wishlist($product_id){
		$wishlist = izy::getRow("SELECT COUNT(product_id) as is_wishlist 
	  		FROM tb_wishlist 
	  		WHERE product_id = ? AND customer_id = ? ", 
	  		array($product_id, $_SESSION['login_customer']['id']));
		return ($wishlist['is_wishlist'] > 0 && $_SESSION['login_customer']['id'] !="")? true : false;
	}

	static function cek_rating($product_id){
		$rating = izy::getRow("SELECT COUNT(id_produk) as is_rating 
	  		FROM tb_rating 
	  		WHERE id_produk = ? AND id_user = ? ", 
	  		array($product_id, $_SESSION['login_customer']['id']));
		return ($rating['is_rating'] > 0 && $_SESSION['login_customer']['id'] !="")? false : true;
	}

	static function get_product($aliasOrProductId){
		$param = (intval($aliasOrProductId) == 0) ? 'alias' : 'id';

		$row = izy::getRow("SELECT A.*, C.id as category_id, C.name as category_name, C.alias as category_alias
			FROM tb_products A INNER JOIN tb_products_catproducts B ON A.id = B.product_id
			INNER JOIN tb_catproducts C ON B.category_id = C.id
			WHERE A.status = 'Y' AND A.$param = ? ", array($aliasOrProductId));
		$product = (object)$row;
		$product->wishlist = self::cek_wishlist($product->id);
		$product->rating = self::cek_rating($product->id);
		if($product->agen_id > 0 ){
			$product->agen_info = izy::load('tb_agen', $product->agen_id)->export();
		}

		self::dilihat($product->id);
		return $product;
	}

	static function dilihat($product_id){
		if($_SESSION[session_id()][$product_id] != ""){
			return;
		}

		$_SESSION[session_id()][$product_id] = $product_id;
		return izy::exec("UPDATE tb_products 
			SET dilihat = dilihat + 1
			WHERE id = '$product_id' ");
	}

	static function terjual($product_id,$jumlah){
		return izy::exec("UPDATE tb_products 
			SET terjual = terjual + $jumlah 
			WHERE id = '$product_id' ");
	}

	static function kurangi_stok($product_id,$jumlah){
		return izy::exec("UPDATE tb_products 
			SET qty = IF(qty < $jumlah,0,qty - $jumlah) 
			WHERE id = '$product_id' ");
	}

	static function check_wislist_product_customer($product_id){
		self::get_wishlist_product();
		if(count($_SESSION['login_customer']['wishlist']) == 0){
			return false;
		}

		foreach ($_SESSION['login_customer']['wishlist'] as $key => $value) {
			$wishlist = (object)$value;
			if($wishlist->product_id == $product_id){
				return true;
			}
		}

		return false;
	}

	static function hitung_rating($data){
		$string = "UPDATE tb_products 
			SET rating_jumlah = rating_jumlah + $data->rating , 
				rating_penilai = rating_penilai +1 , 
				rating_hasil = ROUND(rating_jumlah / rating_penilai)
			WHERE id = '$data->id_produk' ";


		$data = izy::exec($string);

		// d(array($string,$data));
		return $data;
	}

	static function get_ratingproduct($aliasOrProductId){
		$param = (intval($aliasOrProductId) == 0) ? 'alias' : 'id';
		$limit = 5;

		$data = izy::getAll("SELECT A.* , C.nama, DATE_FORMAT(A.time ,'%d/%m/%Y') as tanggal 
			FROM tb_rating A 
				INNER JOIN tb_products B ON A.id_produk = B.id  
				INNER JOIN tb_customer C ON A.id_user = C.id
			WHERE B.$param = ? 
			ORDER BY A.id DESC 
			LIMIT $limit", array($aliasOrProductId));

		return $data;
	}
}
?>