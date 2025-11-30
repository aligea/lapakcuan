<?php
$app = \Slim\Slim::getInstance();

//-- penyesuaian url lama, biar bisa pake juga
$app->get('/', 'HomeCtrl::view');
$app->get('/home', 'HomeCtrl::view');
$app->get('/home.html', 'HomeCtrl::view');

$app->map('/product-list(/:alias)', 'ProductCtrl::view_productlist')->via('POST', 'GET');
$app->map('/product-list/tag(/:alias)', 'ProductCtrl::view_productbytag')->via('POST', 'GET');

$app->map('/search', 'ProductCtrl::view_searchproduct')->via('POST', 'GET');
$app->map('/product/:alias', 'ProductCtrl::view_detailproduct')->via('POST', 'GET');

$app->post('/rating/add', 'ProductCtrl::add_rating');
$app->get('/rating/validate', 'ProductCtrl::validate_rating');

$app->get('/page/:alias', 'PageCtrl::view');

$app->get('/news/:alias', 'ContentCtrl::detail');
$app->get('/news', 'ContentCtrl::view');

$app->get('/content/news/:alias', 'ContentCtrl::detail');
$app->get('/content/news', 'ContentCtrl::view');

$app->map('/cart.html', 'Cart_Controller::viewcart')->via('POST', 'GET'); //--  tampilkan halaman cart
$app->get('/cart/checkout.html', 'Cart_Controller::view_checkout');
$app->get('/cart/payment/:nofak', 'Cart_Controller::view_payment');
$app->post('/cart/add', 'Cart_Controller::add_item_cart');//-- url untuk post data id barang yg di tambahkan ke cart
$app->post('/cart/update', 'Cart_Controller::update_item_cart');//-- update item di cart
$app->post('/cart/reset', 'Cart_Controller::resetCart');//-- reset data cart
$app->post('/cart/delete', 'Cart_Controller::delete_item_cart');//-- delete item di cart
$app->get('/cart/checkout', 'Cart_Controller::view_checkout');
$app->post('/cart/data-price-location', 'Cart_Controller::json_price_location');
$app->post('/cart/submit', 'Cart_Controller::submit_cart');
$app->get('/cart/selesai', 'Cart_Controller::selesai');

$app->map('/customer/signin.html', 'CustomerCtrl::signinController')->via('POST', 'GET');
$app->map('/customer/logout', 'CustomerCtrl::logout')->via('POST', 'GET');
//$app->post('/customer/registration', 'CustomerCtrl::registration_customer');
$app->post('/customer/insert', 'CustomerCtrl::insert_customer');
$app->post('/customer/validate', 'CustomerCtrl::validate_customer');
$app->post('/customer/signin', 'CustomerCtrl::customer_login');
$app->get('/customer/profile.html', 'CustomerCtrl::customer_profile');
$app->post('/customer/update', 'CustomerCtrl::profile_update');
$app->get('/customer/invoice.html', 'CustomerCtrl::customer_invoice');
$app->get('/customer/confirm/:alias', 'CustomerCtrl::confirm_payment');
$app->post('/customer/validate_confirm', 'CustomerCtrl::confirm_validate_invoice');
$app->get('/customer/detail_transaksi/:alias', 'CustomerCtrl::detail_invoice');
$app->post('/customer/forgotpassword', 'CustomerCtrl::forgotpassword');
$app->get('/customer/memberarea', 'CustomerCtrl::member_area');
$app->get('/customer/wishlist.html', 'CustomerCtrl::view_wishlist');
$app->get('/customer/wishlist/set/:product_id', 'CustomerCtrl::wishlist');
$app->get('/customer/aktivasi', 'CustomerCtrl::aktivasi_customer');


$app->get('/agen', 'AgenCtrl::all_agen');
$app->post('/agen/registration', 'AgenCtrl::registration_agen');
$app->post('/agen/uploadFile/:jenis', 'AgenCtrl::uploadFile');
$app->get('/agen/daftar', 'AgenCtrl::get_view');
$app->get('/agen/validate', 'AgenCtrl::validate');
$app->map('/agen/edit/:id', 'AgenCtrl::agen_edit')->via('POST','GET');
$app->post('/agen/update', 'AgenCtrl::profile_update');
$app->get('/toko-agen/:id','AgenCtrl::allproduct_agen');
$app->get('/toko-agen/:id/:alias_cat','AgenCtrl::allproduct_agen');


$app->get('/captcha_large', 'CaptchaCtrl::show_captcha_large');
$app->get('/captcha_small', 'CaptchaCtrl::show_captcha_small');
$app->get('/captcha/value', 'CaptchaCtrl::show_value');

$app->get('/img/resize', 'ImageCtrl::resize');
$app->get('/img/:filename', 'ImageCtrl::show_image');
$app->get('/img/resource', 'ImageCtrl::show_image');

$app->map('/rss', 'RSS_ctrl::view')->via('POST', 'GET');
$app->map('/rssfeed', 'RSS_ctrl::view')->via('POST', 'GET');
$app->map('/rssfeed/', 'RSS_ctrl::view')->via('POST', 'GET');
$app->map('/rss.xml', 'RSS_ctrl::view')->via('POST', 'GET');

$app->post('/api/fake_filename', function(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	echo Helper::create_fake_filename($request->params('file'));
});

$app->get('/fix/customer/123', function(){
	$data = izy::find('tb_customer');
	foreach ($data as $key => $value) {
		//$value->password = SecurityHelper::encrypt($value->password);
		//echo SecurityHelper::decrypt($value->password);
		//$a = sha1('c3e03f4e3f5934505376aafc35f13bdce0170340', false);
		//echo $a.'--'.strlen($a);
		$a = md5($value->password);

		echo $a.strlen($a);
		echo '<br>';
		//izy::store($value);
	}
	

});

$app->get('/fix/customer', function(){
	$data = izy::find('tb_customer');
	foreach ($data as $key => $value) {
		$value->password = SecurityHelper::encrypt($value->password);
		echo $value->password;
		echo '<br>';
		izy::store($value);
	}
	
});
?>