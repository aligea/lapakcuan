<?php
if (!defined('basepath')) {
	exit('<!DOCTYPE html><html><head><title>403 Forbidden</title></head><body><p>Directory access is forbidden.</p></body></html>');
}

//-- router 
$app->get('/login', 'viewlogin')->name('novalidate');
$app->post('/login/validate', 'validatelogin')->name('novalidate');
$app->post('/login/submit', 'submitlogin')->name('novalidate');

//-- bagian controllernya
function viewlogin(){
	if(isset($_SESSION['login_agen'])){
		$app = \Slim\Slim::getInstance();
		$app->redirect(baseurl . '/dashboard');
	}
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$smarty->display(basepath."/modules/login/login.tpl");
}

function validatelogin(){
	require_once basepath.'/libraries/securimage/securimage.php';

	$app = \Slim\Slim::getInstance();
	$request = $app->request();
	
	$arrayToJs = array();
	$i = 0;
	
	validatesessionform($request->params('sessionform'));
			
	$textcaptcha = $request->params('textcaptcha');
	
	if (strtolower($_SESSION['securimage_code_value'] == strtolower($_REQUEST['textcaptcha']))) {
			$arrayToJs[$i][0] = 'textcaptcha';
			$arrayToJs[$i][1] = true;
			//$arrayToJs[$i][2] = "Correct Captcha";
		} else {
			$arrayToJs[$i][0] = 'textcaptcha';
			$arrayToJs[$i][1] = false;
			$arrayToJs[$i][2] = "Wrong Captcha";
		}
	
	
	echo json_encode($arrayToJs);

};

function submitlogin(){
	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$result = array();

	$username = $request->params('username');
	$password = ($request->params('password'));
	
	$user = izy::findOne('tb_agen', 
		'username=? AND password=?', array($username, $password));
		
	if($user->username == $username){
		$user->sessid = session_id();
		izy::store($user);
		//$grupuser = izy::findOne('tb_grupuser', 'grupuser=?', array($user->grupuser));

		$_SESSION['login_agen'] = $user->export();
		$_SESSION['login_agen']['session_id'] = session_id();
		//$_SESSION['login_agen']['idgrupuser'] = $grupuser->id;
		$_SESSION[session_id()]['datamenu'] = getMenuAdmin();
		$_SESSION['login_status'] = TRUE;
		
		$result['status'] = "success";
		$result['text'] = 'Otentikasi berhasil, akan di arahkan ke halaman utama';
		echo json_encode($result);return;
	}else{
		$_SESSION['login_status'] = false;
		$result['status'] = "failed";
		$result['text'] = 'Invalid username / password';
		echo json_encode($result);return;
	}

	if($user->aktivasi == 0){
		$_SESSION['login_status'] = false;
		$result['status'] = "failed";
		$result['text'] = 'Akun anda belum diperbolehkan masuk ke dalam sistem.';
		$result['test'] = $user;
		echo json_encode($result);return;
	}

	if($user->status == 0){
		$_SESSION['login_status'] = false;
		$result['status'] = "failed";
		$result['text'] = 'Anda tidak diperbolehkan masuk kedalam sistem. Harap hubungi webmaster';
		echo json_encode($result);return;
	}
	
	//echo json_encode($result);
};
?>
