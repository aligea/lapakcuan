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
	  		$id_customer = izy::store($obj);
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

		$invoice = izy::getAll("SELECT *
			FROM tb_headtrans 
			WHERE username=?
			ORDER BY id DESC ", 
			array($_SESSION['login_customer']['username']));
		foreach ($invoice as $key => $value) {
			$invoice[$key]['dokuform'] = get_object_vars(self::create_doku_payment_data($value['nofak']));
		}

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
									array($nofak, $_SESSION['login_customer']['username']));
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
		$app = \Slim\Slim::getInstance();
		$request = $app->request();

		$allsettings = $smarty->getTemplateVars('allsettings');
		if($_SESSION['login_customer']['username']!=""){
			$app->redirect(baseurl);
		}

		$smarty->assign('redirect',$request->params('redirect'));
	  	$smarty->assign('meta_title', 'Signin | ' . $allsettings['metatitle'] );
	  	$smarty->display(basepath."/templates/$smarty->path_user/signin.tpl");
	}

	static function kirim_email_registrasi($customer){
	  	$kode = SecurityHelper::encrypt($customer->id."|".date("Y-m-d"));

		$pageEmail = izy::findOne('tb_pages', 'page=?', array('email-aktivasi-customer'));
		$setting = izy::findOne('tb_setting');

		$pageEmail->content = str_replace("[link_aktivasi]",baseurl."/customer/aktivasi?kode=".urlencode($kode), $pageEmail->content);

		$data_email['to'] = $customer->email;
		$data_email['subject'] = $pageEmail->title." - ".$setting->nama;
		$data_email['message'] = $pageEmail->content;

		MailerCtrl::kirim_email($data_email);	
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

	static function wishlist($product_id){
		$app = \Slim\Slim::getInstance();
	 	$request = $app->request();

	 	$customer_id = $_SESSION['login_customer']['id'];
	 	unset($_SESSION['login_customer']['wishlist']);

	 	//check apakah product sudah menjadi wishlist
	 	$is_wishlist = izy::getRow("SELECT COUNT(product_id) as wishlist FROM tb_wishlist 
	 								WHERE customer_id = ? AND product_id = ?
	 								",array($customer_id,$product_id));

	 	if ($is_wishlist['wishlist']) {
	 		$result = izy::exec('DELETE from tb_wishlist where product_id=? AND customer_id=?', array($product_id,$customer_id));
	 		echo "unwish";
	 	}else{
	 		$result = izy::exec("INSERT INTO tb_wishlist(product_id, customer_id) VALUES (:product_id, :customer_id)", 
				array('product_id'=>$product_id, 'customer_id'=>$customer_id));
	 		echo "wish";
	 	}
	}

	static function view_wishlist(){
		require_once basepath.'/libraries/class/classpage.php';

	    $smarty = AppModules::init_smarty();

	    $allsettings = $smarty->getTemplateVars('allsettings');
	    $smarty->assign('meta_title', 'Product List | ' . $allsettings['metatitle']);

	    if(empty($_SESSION['login_customer'])){
			$smarty->display(basepath."/templates/$smarty->path_user/login_warning.tpl");
			die();
		}
	    //-- dibuat gini menangkap variabel untuk mencegah sql injection 
	    $app = \Slim\Slim::getInstance();
		$request = $app->request();
		$searchq = $request->params('q');
		$orderq = $request->params('order');
		//-- ./

		//-- ini nanti untuk manipulasi penambahan filter, var diambil dari url
		$url_tambahan = "";
		//-- ./
		$Paging = new PagedResults();
		$Paging->ResultsPerPage = $allsettings['row_per_page'];
		$Paging->LinksPerPage = $allsettings['row_per_page'];
		$Paging->PageVarName = "page";
		
		$url_tambahan="&order=".$orderq;
		
		$page = $request->params('page');
		$endoffset = 0;
		if($page > 1){
			$endoffset = ($page - 1) * $Paging->ResultsPerPage;
		}

		$user_id = $_SESSION['login_customer']['id'];

		$sql = "SELECT A.*, C.id as category_id, C.name as category_name, C.alias as category_alias
			FROM tb_products A 
			INNER JOIN tb_products_catproducts B ON A.id = B.product_id
			INNER JOIN tb_catproducts C ON B.category_id = C.id
			INNER JOIN tb_wishlist D ON A.id = D.product_id
			WHERE A.status = 'Y' AND D.customer_id = '$user_id'
			";
		$sql_limit = sprintf("%s LIMIT %d, %d", $sql,  $endoffset, $Paging->ResultsPerPage);

		$db = mysqliConnection();
		$rs = $db->query($sql) or die($db->error);
		$Paging->TotalResults = $rs->num_rows;
		$db = $rs = null;
		$InfoArray = $Paging->InfoArray();
		

		$resultdata = izy::getAll($sql_limit);
		$category_name = (!$alias)? "" : $resultdata[0]['category_name'];

	    $smarty->assign("statuspagination", 1);
		$smarty->assign("InfoArray", $InfoArray);
		$smarty->assign("halaman", $halaman);
		$smarty->assign("jlhdata", $Paging->TotalResults);
		$smarty->assign("url_tambahan", $url_tambahan);
		$smarty->assign("resultdata", $resultdata);
	    $smarty->assign('category_name', $category_name);
	    $smarty->display(basepath."/templates/$smarty->path_user/wishlist.tpl");
	}

	static function aktivasi_customer(){
		$app = \Slim\Slim::getInstance();
	 	$request = $app->request();
	 	$kode = $request->params('kode');
	 	$decrypt = SecurityHelper::decrypt($kode);

	 	//cek apakah kode tidak valid atau tidak
	 	$data_decrypt = explode("|", $decrypt);

	 	if (count($data_decrypt)==2) {
	 		//cek apakah expired apa tidak
	 		$customer_id = $data_decrypt[0];
	 		$tanggal = $data_decrypt[1];
			
			$obj = izy::load('tb_customer',$customer_id);
			if ($obj->aktivasi == 1) {
				# sudah pernah aktivasi
			    PageCtrl::view('sudah-melakukan-aktivasi-sebelumnya');
			}
	 		// jarak sehari untuk expired
	 		$date_code = strtotime($tanggal);
	 		$date_now = strtotime(date('Y-m-d'));

	 		if ($date_code == $date_now) {
			 	// update pada tb_customer
				$obj->aktivasi = 1;
				izy::begin();
				try {
				    $data_id = izy::store($obj);
				    izy::commit();
				    #siahkan login kembali
				    PageCtrl::view('customer-teraktivasi');
				} catch(Exception $e) {
				    $result = $e->getMessage();
				    PageCtrl::view('error-aktivasi');
				}
	 		}else{
	 			# kode expired
			    PageCtrl::view('customer-aktivasi-link-expired');
	 		}
	 	}else{
	 		# tidak valid, masukan yang benar
		    PageCtrl::view('link-aktivasi-salah');
	 	}
	 	return true;
	}

	static function create_doku_payment_data($nofak){
		$dokuform = new stdClass;

		$row_headtrans =  izy::getRow("SELECT *
			FROM tb_headtrans
			WHERE email = ? AND nofak = ? ", array($_SESSION['login_customer']['username'], $nofak));
		$headtrans = (object)$row_headtrans;

		$detailtrans = izy::getAll("SELECT A.*, B.name as product_name, B.images 
			FROM tb_detailtrans A
			INNER JOIN tb_products B ON A.barang = B.id 
			WHERE A.nofak = ? AND A.email = ?
			ORDER BY B.name ASC ", 
			array($nofak, $_SESSION['login_customer']['username']));
		$customer = (object) $_SESSION['login_customer'];

		foreach ($detailtrans as $key => $value) {
			$barang = (object)$value;
			$dokuform->basket .= 
				$barang->product_name
				.","
				.number_format($barang->harga, 2, '.', '')
				.","
				.$barang->qty
				.","
				.number_format($barang->totalharga, 2, '.', '')
				.";";
		}

		$dokuform->basket .= "Total ongkir "
				.","
				.number_format($headtrans->ongkir, 2, '.', '')
				.","
				."1"
				.","
				.number_format($headtrans->ongkir, 2, '.', '')
				.";";
		
		$dokuform->storeid = $_SESSION['config']['doku']['storeid'];
		$dokuform->transidmerchant = $headtrans->nofak;
		$dokuform->amount = number_format($headtrans->grandtotal, 2,'.', '');
		$dokuform->url = baseurl;
		$dokuform->words = SecurityHelper::encrypt_doku_payment(
			$headtrans->grandtotal, 
			$headtrans->nofak
		);

		$dokuform->cname = $customer->nama;
		$dokuform->cemail = $customer->email;
		$dokuform->cwphone = $customer->telpon;
		$dokuform->chphone = $customer->telpon;
		$dokuform->cmphone = $customer->telpon;
		$dokuform->caddress = $customer->alamat;
		$dokuform->czipcode = $customer->kodepos;

		$dokuform->saddress = $headtrans->alamat;
		$dokuform->szipcode = $headtrans->kodepos;
		$dokuform->scity = $headtrans->kota;
		$dokuform->sstate = $headtrans->kota;
		$dokuform->scountry = '360';
		$dokuform->birthdate = $customer->tgllahir;

		return $dokuform;
	}	
}
?>