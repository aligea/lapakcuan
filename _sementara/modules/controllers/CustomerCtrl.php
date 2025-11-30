<?php
class CustomerCtrl{
	static function member_area(){
		$smarty = AppModules::init_smarty();
	  	
		if(empty($_SESSION['login_customer'])){
			$smarty->display(basepath."/templates/$smarty->path_user/login_warning.tpl");
			die();
		}
		$profile = izy::findOne('tb_customer', 'email=?', array($_SESSION['login_customer']['email']));
		$smarty->assign('profile',$profile);
		$smarty->display(basepath."/templates/$smarty->path_user/memberarea.tpl");
	}

	static function validate_customer(){
		$app = \Slim\Slim::getInstance();
		$request = $app->request();

		$customer = izy::findOne('tb_customer', 'email=?', 
			array($request->params('username')));
		$i = 0;
		if($customer->id > 0){
			$arrayToJs[$i][0] = 'username';
			$arrayToJs[$i][1] = false;
			$arrayToJs[$i][2] = "Email sudah pernah terdaftar sebelumnya.!";
		}else{
			$arrayToJs[$i][0] = 'username';
			$arrayToJs[$i][1] = true;
		}

		echo json_encode($arrayToJs);
	}
	static function insert_customer(){
		$app = \Slim\Slim::getInstance();
	  	$request = $app->request();

	  	$obj = izy::dispense('tb_customer');
	  	$obj->nama = $request->params('nama');
	  	$obj->username = $request->params('username');
	  	$obj->email = $obj->username;
	  	$obj->alamat = $request->params('alamat');
	  	$obj->kota = $request->params('kota');
	  	$obj->kodepos = $request->params('kodepos');
	  	$obj->telpon = $request->params('phone');
	  	$obj->password = $request->params('password');

	  	$result = 'OK';
	  	izy::begin();

	  	try{
	  		izy::store($obj);
	  		self::kirim_email_registrasi($obj);
	  		izy::commit();
	  		$result = 'OK';
	  	}catch(Exception $e) {
	  		izy::rollback();
			$result = $e->getMessage();
	  	}
	  	echo $result;
	}
	static function forgotpassword(){
		$app = \Slim\Slim::getInstance();
		$request = $app->request();

		$customer = izy::findOne('tb_customer', 'email=?', array($request->params('forgot_username')));

		if($customer->id > 0){
			$setting = izy::findOne('tb_setting');
			$to = $customer->email;
			$subject = "Forgot Password - ".$setting->nama;
			$message = "<h1>Lupa Password</h1> <p>Password anda adalah <strong>$customer->password</strong><br/><br/><br/>$setting->nama</p>";


			$headers = "MIME-Version: 1.0" . "\r\n";
			$headers .= "Content-type:text/html;charset=iso-8859-1" . "\r\n";
			$headers .= "From: $setting->nama" . "\r\n";
			
			mail($to, $subject, $message, $headers);	
		}

		$i = 0;
		if($customer->id > 0){	
			$arrayToJs[$i][0] = 'forgot_username';
			$arrayToJs[$i][1] = true;
		}else{
			$arrayToJs[$i][0] = 'forgot_username';
			$arrayToJs[$i][1] = false;
			$arrayToJs[$i][2] = "Email tersebut tidak terdaftar.!";
		}
		echo json_encode($arrayToJs);
	}

	static function logout(){
		unset($_SESSION['login_customer']);
		$app = \Slim\Slim::getInstance();
		$app->redirect(baseurl);
	}

	static function customer_profile(){
		$smarty = AppModules::init_smarty();

		if(empty($_SESSION['login_customer'])){
			$smarty->display(basepath."/templates/$smarty->path_user/login_warning.tpl");
			die();
		}
		$profile = izy::findOne('tb_customer', 'email=?', 
			array($_SESSION['login_customer']['email']));
		$smarty->assign('profile',$profile);
		$smarty->display(basepath."/templates/$smarty->path_user/profile.tpl");
	}

	static function profile_update(){
	  $app = \Slim\Slim::getInstance();
	  $request = $app->request();

	  $obj = izy::load('tb_customer',$_SESSION['login_customer']['id']);
	  $obj->nama = $request->params('nama');
	  $obj->alamat = $request->params('alamat');
	  $obj->kota = $request->params('kota');
	  $obj->kodepos = $request->params('kodepos');
	  $obj->telpon = $request->params('phone');
	  $obj->password = $request->params('password');

	  izy::begin();
	  try {
	    $data_id = izy::store($obj);
	    izy::commit();
	  } catch(Exception $e) {
	    $result = $e->getMessage();

	  }

	  $i = 0;
		if(!empty($customer)){
			$arrayToJs[$i][0] = 'username';
			$arrayToJs[$i][1] = false;
			$arrayToJs[$i][2] = "Username sudah pernah terdaftar sebelumnya.!";
		}else{
			$arrayToJs[$i][0] = 'username';
			$arrayToJs[$i][1] = true;
		}

		echo json_encode($arrayToJs);
	}

	static function customer_invoice(){
		$smarty = AppModules::init_smarty();

	  	if($_SESSION['login_customer']['username']==""){
	  		$smarty->assign("previous_link", baseurl.'/cart.html');
			$smarty->display(basepath."/templates/$smarty->path_user/login_warning.tpl");
			die();
		}

		$invoice = izy::getAll("SELECT *, DATE_FORMAT(tanggal,'%d/%m/%Y') as tanggal 
			FROM tb_headtrans WHERE username=?", 
			array($_SESSION['login_customer']['username']));

		$smarty->assign('invoice',$invoice);
		$smarty->display(basepath."/templates/$smarty->path_user/invoice.tpl");
	}

	static function detail_invoice($nofak = false){
		$smarty = AppModules::init_smarty();

	  	if(empty($_SESSION['login_customer']['username'])){
	  		$smarty->assign("previous_link", baseurl.'/cart.html');
			$smarty->display(basepath."/templates/$smarty->path_user/login_warning.tpl");
			die();
		}

		$headtrans = izy::getRow("SELECT *, DATE_FORMAT(tanggal,'%d/%m/%Y') as tanggal 
								FROM tb_headtrans 
								WHERE nofak=? AND email= ? ",
							 array($nofak, $_SESSION['login_customer']['email']));
		$detailtrans = izy::getAll("SELECT A.*, B.name as product_name, B.images 
									FROM tb_detailtrans A INNER JOIN tb_products B ON A.barang = B.id
									WHERE A.nofak = ? AND A.email = ?
									ORDER BY B.name ASC" , array($nofak,$_SESSION['login_customer']['username']));

		foreach ($detailtrans as $key => $value) $detailtrans[$key]['info'] = json_decode($value['info']);

		$smarty->assign('detailtrans', $detailtrans);
		$smarty->assign('headtrans', $headtrans);
		$smarty->display(basepath."/templates/$smarty->path_user/detailinvoice.tpl");
	}

	static function confirm_payment($nofak = false){
		$app = \Slim\Slim::getInstance();
		$smarty = AppModules::init_smarty();


	  	if(empty($_SESSION['login_customer']['username'])){
	  		$smarty->assign("previous_link", baseurl.'/cart.html');
			$smarty->display(basepath."/templates/$smarty->path_user/login_warning.tpl");
			die();
		}

		$headtrans = izy::getRow("SELECT *, DATE_FORMAT(tanggal,'%W, %d/%m/%Y') as tanggal 
			FROM tb_headtrans 
			WHERE nofak=? AND email=?",array($nofak, $_SESSION['login_customer']['username']));
		if(!$headtrans['id']){
			$app->notFound();
		}


		$detailtrans = izy::getAll("SELECT A.*, B.name as product_name, B.images 
									FROM tb_detailtrans A 
									INNER JOIN tb_products B ON A.barang = B.id 
									WHERE A.nofak = ? AND A.email = ?
									ORDER BY B.name ASC" , 
									array($nofak,$_SESSION['login_customer']['username']));
		$databank = izy::getAll("SELECT * FROM tb_bank", array());
		$data_customer = izy::getRow("SELECT * FROM tb_customer WHERE username = ? ", array($_SESSION['login_customer']['username']));
		$row_confirm = izy::getRow("SELECT * FROM tb_confirm WHERE inv_no = ? ORDER BY id DESC LIMIT 1", array($nofak));

		$basket = "";
		foreach ($detailtrans as $key => $value) {
			$detailtrans[$key]['info'] = json_decode($value['info']);
			$barang = (object)$value;
			$basket .= 
				$barang->product_name
				.","
				.number_format($barang->harga, 2, '.', '')
				.","
				.$barang->qty
				.","
				.number_format($barang->totalharga, 2, '.', '')
				.";";
		}
		$basket .= "Total ongkir "
				.","
				.number_format($headtrans['ongkir'], 2, '.', '')
				.","
				."1"
				.","
				.number_format($headtrans['ongkir'], 2, '.', '')
				.";";

		$smarty->assign('basket', $basket);
		$smarty->assign('databank', $databank);
		$smarty->assign('count_confirm', count($row_confirm));
		$smarty->assign('data_confirm', $row_confirm);
		// $smarty->assign('bank_tujuan', $bank_tujuan);
		$smarty->assign('data_customer', $data_customer);
		$smarty->assign('data_detailtrans', $detailtrans);
		$smarty->assign('data_headtrans', $headtrans);

		$smarty->display(basepath."/templates/$smarty->path_user/confirminvoice.tpl");
	}

	static function confirm_validate_invoice(){
		require_once basepath.'/libraries/securimage/securimage.php';

		$app = \Slim\Slim::getInstance();
		$request = $app->request();
		
		$arrayToJs = array();
		$i = 0;		
		$txtcaptcha = $request->params('txtcaptcha');
		
	  	$obj = izy::dispense('tb_confirm');
	  	$obj->bank_tujuan = $request->params('bank_tujuan');
	  	$obj->email = $_SESSION['login_customer']['username'];
	  	$obj->bank = $request->params('bank');
	  	$obj->name = $request->params('name');
	  	$obj->inv_no = $request->params('nofak');
	  	$obj->tanggal = $request->params('tanggal');
	  	$obj->total = $request->params('total');
	  	$obj->keterangan = $request->params('keterangan');
	  	$obj->no_rekening = $request->params('no_rekening');


		if (strtolower($_SESSION['securimage_code_value'] == strtolower($_REQUEST['txtcaptcha']))) {

		  	izy::begin();
		  	try {
		    	$data_id = izy::store($obj);
		    	izy::commit();
		  	} catch(Exception $e) {
		    	$result = $e->getMessage();

		  	}

			$arrayToJs[$i][0] = 'txtcaptcha';
			$arrayToJs[$i][1] = true;

		} else {
			$arrayToJs[$i][0] = 'txtcaptcha';
			$arrayToJs[$i][1] = false;
			$arrayToJs[$i][2] = "Wrong Captcha";
		}

		// kirim email
		self::kirim_email_payment_validation($obj);

		echo json_encode($arrayToJs);
	}

	static function customer_login(){
		$app = \Slim\Slim::getInstance();
		$request = $app->request();

		$customer = izy::getRow("SELECT * FROM tb_customer WHERE username=?", 
			array($request->params('login_username')));

		$customer = izy::findOne('tb_customer', 'username=?', 
			array($request->params('login_username')));

		if($customer->password === $request->params('login_password')){
			$customer->token = session_id();
			izy::store($customer);

			$_SESSION['login_customer'] = $customer->export();
			$_SESSION['login_customer']['is_login'] = true;
		}

		$i = 0;
		if(!$customer){
			$arrayToJs[$i][0] = 'login_username';
			$arrayToJs[$i][1] = false;
			$arrayToJs[$i][2] = "Username  belum terdaftar.!";
		}else{
			$arrayToJs[$i][0] = 'login_username';
			$arrayToJs[$i][1] = true;
		}
		$i++;
		if($customer->password !== $request->params('login_password')){
			$arrayToJs[$i][0] = 'login_password';
			$arrayToJs[$i][1] = false;
			$arrayToJs[$i][2] = "Password yang anda masukkan salah.!";
		}else{
			$arrayToJs[$i][0] = 'login_password';
			$arrayToJs[$i][1] = true;
		}

		echo json_encode($arrayToJs);
	}

	static function registration_customer(){
	  $app = \Slim\Slim::getInstance();
	  $request = $app->request();

	  $obj = izy::dispense('tb_customer');
	  $obj->nama = $request->params('nama');
	  $obj->username = $request->params('username');
	  $obj->email = $obj->username;
	  $obj->alamat = $request->params('alamat');
	  $obj->kota = $request->params('kota');
	  $obj->kodepos = $request->params('kodepos');
	  $obj->telpon = $request->params('phone');
	  $obj->password = $request->params('password');

	  izy::begin();
	  try{
	  	izy::store($obj);
	  	self::kirim_email_registrasi($obj);
	  }catch(Exception $e) {
	  	izy::rollback();
		$result = $e->getMessage();
	  }
	  
	}

	static function signinController(){
		$smarty = AppModules::init_smarty();

		$allsettings = $smarty->getTemplateVars('allsettings');

	  	$smarty->assign('meta_title', 'Signin | ' . $allsettings['metatitle'] );
	  	$smarty->display(basepath."/templates/$smarty->path_user/signin.tpl");
	}

	static function kirim_email_registrasi($customer){
		$pageEmail = izy::findOne('tb_pages', 'page=?', array('regselesai'));
		$setting = izy::findOne('tb_setting');
		$to = $customer->email;
		$subject = $pageEmail->title." - ".$setting->nama;
		$message = $pageEmail->content;


		$headers = "MIME-Version: 1.0" . "\r\n";
		$headers .= "Content-type:text/html;charset=iso-8859-1" . "\r\n";

		mail($to, $subject, $message, $headers);	
	}

	static function kirim_email_payment_validation($customer){
		$pageEmail = izy::findOne('tb_pages', 'page=?', array('validasipembayaran'));
		$setting = izy::findOne('tb_setting');
		$to = $customer->email;
		$subject = "Konfirmasi Pembayaran via Transfer tanggal ".$customer->tanggal;
		$message = $pageEmail->content;

		// penggantian karakter 
		$ganti = array("nofak", "tanggalpembayaran", "totalpembayaran");
		$dengan   = array($customer->inv_no, $customer->tanggal, number_format($customer->total));
		$message = str_replace($ganti, $dengan, $message);


		$headers = "MIME-Version: 1.0" . "\r\n";
		$headers .= "Content-type:text/html;charset=iso-8859-1" . "\r\n";

		mail($to, $subject, $message, $headers);	
	}	
}
?>