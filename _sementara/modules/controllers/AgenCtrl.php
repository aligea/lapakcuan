<?php
class AgenCtrl{
 
	static function profile_update(){
	  $app = \Slim\Slim::getInstance();
	  $request = $app->request();

	  // if(empty($_SESSION['login_customer'])){
			// $smarty->display(basepath."/templates/$smarty->path_user/login_warning.tpl");
			// die();
	  // }



	  $obj = izy::load('tb_agen',$request->params('id'));
	  $obj->nama = $request->params('nama');
	  $obj->username = $request->params('email');
	  $obj->email = $obj->username;
	  $obj->alamat = $request->params('alamat');
	  $obj->kecamatan  = $request->params('kecamatan');
	  $obj->kelurahan = $request->params('kelurahan');
	  $obj->kodepos = $request->params('kodepos');
	  $obj->telp = $request->params('telp');
	  // $obj->gambar = $request->params('gambar');
	  // $obj->deskripsi = $request->params('keterangan');
	  $obj->nama_rekening = $request->params('nama_rekening');
	  $obj->no_rekening = $request->params('no_rekening');
	  $obj->password = $request->params('password');

	  izy::begin();
	  try {
	    $data_id = izy::store($obj);
	    izy::commit();
	    $result = 'berhasil';
	  } catch(Exception $e) {
	    $result = $e->getMessage();
	  }


	  echo $result;
	}

	static function registration_agen(){
	  $app = \Slim\Slim::getInstance();
	  $request = $app->request();


	  $obj = izy::dispense('tb_agen');
	  $obj->nama = $request->params('nama');
	  $obj->username = $request->params('email');
	  $obj->email = $obj->username;
	  $obj->alamat = $request->params('alamat');
	  $obj->kecamatan  = $request->params('kecamatan');
	  $obj->kelurahan = $request->params('kelurahan');
	  $obj->kodepos = $request->params('kodepos');
	  $obj->telp = $request->params('telp');
	  // $obj->gambar = $request->params('gambar');
	  // $obj->deskripsi = $request->params('keterangan');
	  $obj->nama_rekening = $request->params('nama_rekening');
	  $obj->no_rekening = $request->params('no_rekening');
	  $obj->password = $request->params('password');
	  $obj->banner = str_replace(baseurlroot, '[baseurlroot]', $request->params('banner'));

	  izy::begin();
  	  try {
	    $data_id = izy::store($obj);
	    $result = "berhasil";
	  } catch(Exception $e) {
	    $result = $e->getMessage();
	  }

	  	echo $result;
	}

	static function get_view(){
		$smarty = AppModules::init_smarty();

		$smarty->display(basepath."/templates/$smarty->path_user/agen-registration.tpl");
	}

	static function validate(){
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
		// d($arrayToJs,0);
		echo json_encode($arrayToJs);	
	}

	static function agen_edit($id){
		$smarty = AppModules::init_smarty();

		$data_agen = izy::findOne('tb_agen', 'id=?', array($id));

		$smarty->assign('agen',$data_agen);
		$smarty->display(basepath."/templates/$smarty->path_user/agen-edit.tpl");
	}
}
?>