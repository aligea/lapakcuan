<?php
//-- router
$app->get('/wishlist', 'getview')->name('wishlist-view');
$app->post('/wishlist', 'postview')->name('wishlist-view');

$app->get('/wishlist/add', 'getadd')->name('wishlist-insert');
$app->post('/wishlist/add', 'postadd')->name('wishlist-insert');

$app->get('/wishlist/edit/:id', 'getedit')->name('wishlist-update');
$app->post('/wishlist/edit/:id', 'postedit')->name('wishlist-update');

$app->post('/wishlist/data', 'fetchdata')->name('wishlist-view-query');
$app->post('/wishlist/validate', 'validate')->name('novalidate');
$app->post('/wishlist/query-insert', 'insertdata')->name('wishlist-insert-query');
$app->post('/wishlist/query-update', 'updatedata')->name('wishlist-update-query');
$app->post('/wishlist/query-delete', 'deletedata')->name('wishlist-delete-query');
$app->post('/wishlist/query-delete-selected-items', 'deleteSelectedItems')->name('room-delete-query');

//-- controller
function deleteSelectedItems(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();
	izy::begin();
	try {
		$dataid = $request->params('dataid');
		foreach ($dataid as $key => $value) {
			izy::exec('delete from tb_wishlist where customer_id=?', array($value));
		}
		
		izy::commit();
		$result = 'berhasil';
	} catch(Exception $e) {
		izy::rollback();
		$result = $e->getMessage();
	}
	echo $result;
}

function postedit($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$data = izy::getRow('SELECT DISTINCT C.id as customer_id, C.username ,C.nama AS customer
				FROM tb_wishlist A
				LEFT JOIN tb_customer C ON A.customer_id = C.id 
				WHERE C.id =? ', array($id));
	$data['detail'] = izy::getAll('SELECT P.name AS product ,P.id as product_id
				FROM tb_wishlist A
				LEFT JOIN tb_customer C ON A.customer_id = C.id 
				LEFT JOIN tb_products P ON A.product_id = P.id
				WHERE C.id =? ', array($id));

	$smarty->assign('data', $data);
	$smarty->display(basepath.'/modules/wishlist/edit-wishlist.tpl');
}

function getedit($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$data = izy::getRow('SELECT DISTINCT C.id as customer_id, C.username , C.nama AS customer
				FROM tb_wishlist A
				LEFT JOIN tb_customer C ON A.customer_id = C.id 
				WHERE C.id =? ', array($id));
	$data['detail'] = izy::getAll('SELECT P.name AS product ,P.id as product_id
				FROM tb_wishlist A
				LEFT JOIN tb_customer C ON A.customer_id = C.id 
				LEFT JOIN tb_products P ON A.product_id = P.id
				WHERE C.id =? ', array($id));

	$smarty->assign('data', $data);
	$smarty->assign('content', basepath.'/modules/wishlist/edit-wishlist.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function deletedata(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$dataid = $request->params('id');
	
	$result = "";
	izy::begin();
	try {
		izy::exec('delete from tb_wishlist where id=?', array($dataid));	
		
		izy::commit();
		$result = 'berhasil';
	} catch(Exception $e) {
		izy::rollback();
		$result = $e->getMessage();
	}
	echo $result;
}

function insertdata(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$obj = izy::dispense('tb_wishlist');
	$obj->customer_id = $request->params('kodecustomer');
	$obj->dtstamp = date("Y-m-d H:i:s");

	$product = $request->params('kodeproduk');
	$products =$request->params('products');


	$result = "";
	izy::begin();
	try {
		if($products!=""){
			$products = array_unique($products);
			foreach ($products as $value) {
				izy::exec("INSERT INTO tb_wishlist(product_id, customer_id) VALUES (:product_id, :customer_id)", 
				array('product_id'=>$value, 'customer_id'=>$obj->customer_id));
			}
		}elseif ($product!="") {
			$obj->product_id = $product;
			$data_id = izy::store($obj);
		}
		

		izy::commit();
		$result = 'berhasil';
	} catch(Exception $e) {
		izy::rollback();
		$result = $e->getMessage();
	}
	echo $result;
}

function updatedata(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$obj = izy::dispense('tb_wishlist');
	$obj->customer_id = $request->params('kodecustomer');
	$obj->dtstamp = date("Y-m-d H:i:s");

	$product = $request->params('kodeproduk');
	$products =$request->params('products');

	$result = "";
	izy::begin();
	try {
		izy::exec('delete from tb_wishlist where customer_id=?', array($request->params('kodecustomer')));
		if($products!=""){
			$products = array_unique($products);
			foreach ($products as $value) {
				izy::exec("INSERT INTO tb_wishlist(product_id, customer_id) VALUES (:product_id, :customer_id)", 
				array('product_id'=>$value, 'customer_id'=>$obj->customer_id));
			}
		}elseif ($product!="") {
			$obj->product_id = $product;
			$data_id = izy::store($obj);
		}

		izy::commit();
		$result = 'berhasil';
	} catch(Exception $e) {
		izy::rollback();
		$result = $e->getMessage();
	}
	echo $result;
}

function validate(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$id = $request->params('id');


	$arrayToJs = array();
	$i = 0;
	
	$row = izy::findOne('tb_wishlist', 'product_id=? AND customer_id = ? ', array($request->params('kodeproduk'),$request->params('kodecustomer')));
	if($row->id >0 && $row->id != $id){
		$arrayToJs[$i][0] = 'produk';
		$arrayToJs[$i][1] = false;
		$arrayToJs[$i][2] = "user wish a product twice.!";
	}else{
		$arrayToJs[$i][0] = 'produk';
		$arrayToJs[$i][1] = true;
	}
	
	echo json_encode($arrayToJs);	
};

function postadd(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	
	$smarty->display(basepath.'/modules/wishlist/add-wishlist.tpl');
}

function getadd(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$smarty->assign('content', basepath.'/modules/wishlist/add-wishlist.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function fetchdata(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$barisdiinginkan = $request->params('jumlahbaris');
	$filterdata = $request->params('pilihfilter');
	$halaman = $request->params('halaman');
	$cari = $request->params('cari');

	$limitmulai = ($halaman == 1) ? 0 : ($halaman * $barisdiinginkan) - $barisdiinginkan;
	$limit_query = "LIMIT $limitmulai," . $barisdiinginkan;
	$filter_query = ($filterdata != "") ? " AND $filterdata  LIKE  '%$cari%' " : "";

	$db = mysqliConnection();

	$sql = "SELECT A.customer_id, A.username,   A.customer , GROUP_CONCAT(A.product) as wishproduct, COUNT(A.product) as jml  FROM 
				(SELECT C.id as customer_id, C.username, C.nama AS customer, P.name AS product 
				FROM tb_wishlist A
				LEFT JOIN tb_customer C ON A.customer_id = C.id 
				LEFT JOIN tb_products P ON A.product_id = P.id
				WHERE C.id IS NOT NULL $filter_query
				) as A 
			GROUP BY A.customer 
			";
	$rs = $db->query($sql) or die($db->error);

	$jumlahdata = $rs->num_rows;
	$jumlahhalaman = ceil($jumlahdata / $barisdiinginkan);

	$databody = izy::getAll($sql.$limit_query);
	$datasetting["jumlahdata"] = $jumlahdata;
	$datasetting["jumlahhalaman"] = $jumlahhalaman;

	$result = array();
	$result['datahead'] = array();
	$result['databody'] = $databody;
	$result['datasetting'] = $datasetting;
	echo json_encode($result);
}

function postview(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$smarty->display(basepath.'/modules/wishlist/view-wishlist.tpl');
}

function getview(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$smarty->assign('content', basepath.'/modules/wishlist/view-wishlist.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

?>