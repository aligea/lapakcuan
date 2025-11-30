<?php
//-- router
$app->get('/profile', 'getview')->name('profile-view');
$app->post('/profile', 'postview')->name('profile-view');

$app->post('/profile/validate', 'validate')->name('novalidate');
$app->post('/profile/query-update', 'updatedata')->name('profile-view');

//-- controller
function updatedata(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$obj = izy::load('tb_agen', $request->params('id'));
	$obj->nama = $request->params('nama');
	$obj->telp = $request->params('telp');
	$obj->password = $request->params('password');
	$obj->deskripsi = $request->params('deskripsi');
	$obj->gambar = str_replace(baseurlroot, '[baseurlroot]', $request->params('gambar'));
	$obj->bankmaster_id = $request->params('bank_master');
	$obj->nama_rekening = $request->params('nama_rekening');
	$obj->no_rekening = $request->params('no_rekening');
	$obj->alamat = $request->params('alamat');
	$obj->kota = $request->params('kota');
	$obj->kodepos = $request->params('kodepos');
	$obj->telp = $request->params('telp');
	$obj->gambar_rekening = str_replace(baseurlroot, '[baseurlroot]', $request->params('gambar_rekening'));
	$obj->ktp = str_replace(baseurlroot, '[baseurlroot]', $request->params('ktp'));

	//$obj->grupuser = $request->params('grupuser');
	//$obj->username = $request->params('username');
	//$obj->email = $obj->username;

	$result = "";
	izy::begin();
	try {
		$data_id = izy::store($obj);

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
	
	$row = izy::findOne('tb_user', 'email=?', array($request->params('username')));
	if($row->id >0 && $row->id != $id){
		$arrayToJs[$i][0] = 'username';
		$arrayToJs[$i][1] = false;
		$arrayToJs[$i][2] = "This name is already taken.!";
	}else{
		$arrayToJs[$i][0] = 'username';
		$arrayToJs[$i][1] = true;
	}
	
	echo json_encode($arrayToJs);	
};

function postview(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();



	$smarty->assign('data', getLoginUser());
	$smarty->assign('masterbank', get_masterbank());
	$smarty->display(basepath.'/modules/profile/view-profile.tpl');
}

function getview(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();


	$smarty->assign('data', getLoginUser());
	$smarty->assign('masterbank', get_masterbank());
	$smarty->assign('content', basepath.'/modules/profile/view-profile.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}

function getLoginUser(){
	return izy::load('tb_agen', $_SESSION['login_agen']['id']);
}

function get_masterbank(){
	$data = izy::getAll("SELECT *
		FROM tb_bank_master 
		ORDER BY nama ASC");
	return $data;
}
?>