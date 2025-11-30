<?php
//-- router
$app->get('/agen', 'getview')->name('agen-view');
$app->post('/agen', 'postview')->name('agen-view');

$app->get('/agen/add', 'getadd')->name('agen-insert');
$app->post('/agen/add', 'postadd')->name('agen-insert');

$app->get('/agen/edit/:id', 'getedit')->name('agen-update');
$app->post('/agen/edit/:id', 'postedit')->name('agen-update');

$app->post('/agen/data', 'fetchdata')->name('agen-view-query');
$app->post('/agen/validate', 'validate')->name('novalidate');
$app->post('/agen/query-insert', 'insertdata')->name('agen-insert-query');
$app->post('/agen/query-update', 'updatedata')->name('agen-update-query');
$app->post('/agen/query-delete', 'deletedata')->name('agen-delete-query');
$app->post('/agen/query-delete-selected-items', 'deleteSelectedItems')->name('room-delete-query');

$app->map('/agen/confirm/:id', 'confirm')->via('POST', 'GET')->name('agen-view');
$app->post('/agen/approval', 'approval')->name('agen-update-query');

$app->get('/agen/browse', 'getview_browse')->name('agen-view');


//-- controller
function deleteSelectedItems(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();
	izy::begin();
	try {
		$dataid = $request->params('dataid');
		foreach ($dataid as $key => $value) {
			izy::exec('delete from tb_agen where id=?', array($value));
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
	$data = izy::load('tb_agen', $id);

	$smarty->assign('data', $data);
	$smarty->assign('databank', fetchbankmaster());
	$smarty->display(basepath.'/modules/agen/edit-agen.tpl');
}

function getedit($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$data = izy::load('tb_agen', $id);

	$smarty->assign('data', $data);
	$smarty->assign('databank', fetchbankmaster());
	$smarty->assign('content', basepath.'/modules/agen/edit-agen.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function deletedata(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$dataid = $request->params('id');
	
	$result = "";
	izy::begin();
	try {
		izy::exec('delete from tb_agen where id=?', array($dataid));
		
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

	$obj = izy::dispense('tb_agen');
	$obj->nama = $request->params('nama');
	$obj->username = $request->params('email');
	$obj->email = $obj->username;
	$obj->alamat = $request->params('alamat');
	$obj->kota = $request->params('kota');
	$obj->kodepos = $request->params('kodepos');
	$obj->telp = $request->params('telp');
	$obj->nama_rekening = $request->params('nama_rekening');
	$obj->no_rekening = $request->params('no_rekening');
	$obj->gambar = str_replace(baseurlroot, '[baseurlroot]', $request->params('gambar'));
	$obj->gambar_rekening = str_replace(baseurlroot, '[baseurlroot]', $request->params('gambar_rekening'));
	$obj->ktp = str_replace(baseurlroot, '[baseurlroot]', $request->params('ktp'));
	$obj->tgldaftar = date('Y-m-d');
	$obj->aktivasi = $request->params('status_agen');
	$obj->password = $request->params('password');
	$obj->bankmaster_id = $request->params('bank_master');
	$obj->status_approval = $request->params('status_agen');

	if ($request->params('status_agen') == 'approve') {
		$obj->approveby = $_SESSION['login_admin']['username'];
		$obj->approve_date = date('Y-m-d G:i:s');
	}
	// $obj->gambar = $request->params('gambar');
	// $obj->deskripsi = $request->params('keterangan');
	// $obj->kecamatan  = $request->params('kecamatan');
	// $obj->kelurahan = $request->params('kelurahan');


	$result = "";
	izy::begin();
	try {
		izy::store($obj);
		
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

	$obj = izy::load('tb_agen',$request->params('id'));
	$obj->nama = $request->params('nama');
	$obj->alamat = $request->params('alamat');
	$obj->kota = $request->params('kota');
	$obj->kodepos = $request->params('kodepos');
	$obj->telp = $request->params('telp');
	$obj->nama_rekening = $request->params('nama_rekening');
	$obj->no_rekening = $request->params('no_rekening');
	$obj->password = $request->params('password');
	$obj->gambar = str_replace(baseurlroot, '[baseurlroot]', $request->params('gambar'));
	$obj->gambar_rekening = str_replace(baseurlroot, '[baseurlroot]', $request->params('gambar_rekening'));
	$obj->ktp = str_replace(baseurlroot, '[baseurlroot]', $request->params('ktp'));
	$obj->bankmaster_id = $request->params('bank_master');


	// $obj->aktivasi = $request->params('status_agen');
	// if ($request->params('status_agen') == 'approve') {
	// 	if ($obj->status_approval != $request->params('status_agen')) {
	// 		$obj->approveby = $_SESSION['login_admin']['username'];
	// 		$obj->approve_date = date('Y-m-d G:i:s');
	// 		//kirim email approve 
	// 	}	
	// }else{
	// 	$obj->approveby = "";
	// 	$obj->approve_date = "";
	// }
	// $obj->status_approval = $request->params('status_agen');

	// $obj->kecamatan  = $request->params('kecamatan');
	// $obj->kelurahan = $request->params('kelurahan');
	// $obj->gambar = $request->params('gambar');
	// $obj->deskripsi = $request->params('keterangan');

	$result = "";
	izy::begin();
	try {
		izy::store($obj);
		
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
	$email = $request->params('email');

	$arrayToJs = array();
	$i = 0;
	
	$row = izy::findOne('tb_agen', 'email=?', array($email));
	if($row->id >0 && $row->id != $id){
		$arrayToJs[$i][0] = 'email';
		$arrayToJs[$i][1] = false;
		$arrayToJs[$i][2] = "This email is already taken.!";
	}else{
		$arrayToJs[$i][0] = 'email';
		$arrayToJs[$i][1] = true;
	}
	
	echo json_encode($arrayToJs);	
};

function postadd(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$smarty->assign('databank', fetchbankmaster());
	
	$smarty->display(basepath.'/modules/agen/add-agen.tpl');
}

function getadd(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$smarty->assign('databank', fetchbankmaster());

	$smarty->assign('content', basepath.'/modules/agen/add-agen.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function fetchdata(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$barisdiinginkan = $request->params('jumlahbaris');
	$filterdata = $request->params('pilihfilter');
	$halaman = $request->params('halaman');
	$cari = $request->params('cari');
	$status = $request->params('status');

	$limitmulai = ($halaman == 1) ? 0 : ($halaman * $barisdiinginkan) - $barisdiinginkan;
	$limit_query = "LIMIT $limitmulai," . $barisdiinginkan;
	$filter_query = ($filterdata != "") ? " AND $filterdata  LIKE  '%$cari%' " : "";
	$filter_query .= ($status != "") ? " AND A.status_approval =  '$status' " : "  ";


	$db = mysqliConnection();
	$sql = "SELECT A.*, COUNT(B.id) as produk
	FROM tb_agen A
		LEFT JOIN tb_products B ON A.id = B.agen_id
	WHERE A.id IS NOT NULL $filter_query
	GROUP BY A.id
	ORDER BY A.id DESC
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
	$smarty->display(basepath.'/modules/agen/view-agen.tpl');
}

function getview(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$smarty->assign('content', basepath.'/modules/agen/view-agen.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function fetchbankmaster(){
	return izy::getAll("SELECT * 
			FROM tb_bank_master
			WHERE id IS NOT NULL 
			ORDER BY id ASC");
}

function confirm($id){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	$smarty = newSmarty();
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$agen = izy::getRow("SELECT * from tb_agen where id= ? ",array($id));

	$smarty->assign("data", $agen);	
	$smarty->assign('databank', fetchbankmaster());
	$smarty->display(basepath.'/modules/agen/approval-agen.tpl');
}

function approval(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	$smarty = newSmarty();
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$status = $request->params('status');

	$obj = izy::load('tb_agen',$request->params('id'));

	$obj->password = $request->params('password');

	if ($status == 'approve') {
		if ($obj->status_approval != $request->params('status_agen')) {
			$obj->approveby = $_SESSION['login_admin']['username'];
			$obj->approve_date = date('Y-m-d G:i:s');
		}	
	}else{
		$obj->approveby = "";
		$obj->approve_date = "";
	}
	$obj->status_approval = $status;

	$result = "";
	izy::begin();
	try {
		izy::store($obj);
		izy::commit();
		$result = 'berhasil';
	} catch(Exception $e) {
		izy::rollback();
		$result = $e->getMessage();
	}

	echo $result;
}

function getview_browse(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$smarty->assign('datacategory', $datacategory);

	$smarty->display(basepath.'/modules/agen/browse-agen.tpl');
}

?>