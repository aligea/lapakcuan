<?php
class WishlistCtrl{
	static function add(){
		//-- check uda berapa wishlistnya, max 20 produk
		if(count($_SESSION['login_customer']['wishlist']) > 20){
			$error_message = 'Anda telah mencapai batas limit wishlist hanya 20 produk';
			return $error_message;
		}

		$app = \Slim\Slim::getInstance();
		$request = $app->request();

		$is_inserted = Product_Model::insert_wishlist_product($request->params('product_id'));
		if($is_inserted > 0){
			return 'OK';
		}else{
			return  'Error, terjadi kesalahan sistem.';
		}
	}
}