<?php
class AgenCtrl{
 
	static function profile_update(){
	  $app = \Slim\Slim::getInstance();
	  $request = $app->request();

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
	  $obj->kodepos = $request->params('kodepos');
	  $obj->telp = $request->params('telp');
	  $obj->kota = $request->params('kota');
	  $obj->nama_rekening = $request->params('nama_rekening');
	  $obj->no_rekening = $request->params('no_rekening');
	  $obj->ktp = str_replace(baseurlroot, "[baseurlroot]", $request->params('ktp'));
	  $obj->gambar_rekening = str_replace(baseurlroot, "[baseurlroot]", $request->params('rekening'));
	  $obj->status_approval = "pending";
	  $obj->bankmaster_id = $request->params('bank_master');
	  $obj->tgldaftar = date('Y-m-d');
	  
	  // $obj->kecamatan  = $request->params('kecamatan');
	  // $obj->kelurahan = $request->params('kelurahan');
	  // $obj->gambar = $request->params('gambar');
	  // $obj->deskripsi = $request->params('keterangan');
	  // $obj->password = $request->params('password');
	  // $obj->banner = str_replace(baseurlroot, '[baseurlroot]', $request->params('banner'));

	  // -- Tambahan : jika password tidak diisi seharusnya password di generate dari sistem


	  izy::begin();
  	  try {
	    $data_id = izy::store($obj);
	    izy::commit();
	    $result = "berhasil";
	  } catch(Exception $e) {
	    $result = $e->getMessage();
	  }

	  	echo $result;
	}

	static function uploadFile($jenis = ''){
		$target_dir = basepath.DIRECTORY_SEPARATOR."images".DIRECTORY_SEPARATOR.$jenis."-agen";
		if(!is_dir($target_dir)){
			mkdir($target_dir);
		}
		$last_row = izy::getRow('SELECT id FROM tb_agen ORDER BY id DESC LIMIT 1');
		$new_id = ($last_row['id']!="")?$last_row['id']+1:1;
		$ekstensi = substr($_FILES["myfile"]['name'], strpos($_FILES["myfile"]['name'], ".") + 1); 


		$target_file = $target_dir.DIRECTORY_SEPARATOR."$new_id.$ekstensi";
		$url_file = str_replace(DIRECTORY_SEPARATOR, '/', str_replace(basepath,baseurlroot, $target_file));
		if(move_uploaded_file($_FILES["myfile"]["tmp_name"], $target_file)){
			echo $url_file;
		}else{
			echo "gagal";
		}
	}

	static function get_view(){
		$smarty = AppModules::init_smarty();


		$master_bank =  izy::getAll("SELECT * 
			FROM tb_bank_master
			WHERE id IS NOT NULL 
			ORDER BY id ASC");

		$smarty->assign('databank',$master_bank);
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

		echo json_encode($arrayToJs);	
	}

	static function agen_edit($id){
		$smarty = AppModules::init_smarty();

		$data_agen = izy::findOne('tb_agen', 'id=?', array($id));

		$smarty->assign('agen',$data_agen);
		$smarty->display(basepath."/templates/$smarty->path_user/agen-edit.tpl");
	}

	static function allproduct_agen($id,$alias_cat = false){
		require_once basepath.'/libraries/class/classpage.php';
		$smarty = AppModules::init_smarty();
		
		$allsettings = $smarty->getTemplateVars('allsettings');
	    $smarty->assign('meta_title', 'Product List | ' . $allsettings['metatitle']);

	    $app = \Slim\Slim::getInstance();
		$request = $app->request();
		$searchq = $request->params('q');
		$orderq = $request->params('order');

		$filter_agen = " AND A.agen_id = '".$id."' ";
		$sqlfilter = (!$alias_cat)? "$filter_agen" :  "$filter_agen AND C.alias = '$alias_cat' ";
		$query_order = " ORDER BY A.name ASC "; 
		if(!empty($orderq)){
			if ($orderq == 'name') {
				$query_order = "ORDER BY A.name ASC ";
			}elseif ($orderq == 'dname') {
				$query_order = "ORDER BY A.name DESC ";
			}elseif ($orderq == 'newest') {
				$query_order = "ORDER BY A.id DESC ";
			}elseif ($orderq == 'oldest') {
				$query_order = "ORDER BY A.id ASC ";
			}elseif ($orderq == 'highest') {
				$query_order = "ORDER BY A.price DESC ";
			}elseif ($orderq == 'lowest') {
				$query_order = "ORDER BY A.price ASC ";
			}
		}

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

		$sql = "SELECT A.* ,C.id as category_id, C.name as category_name, C.alias as category_alias
							 FROM tb_products A 
							 	INNER JOIN tb_products_catproducts B ON A.id = B.product_id
							 	INNER JOIN tb_catproducts C ON B.category_id = C.id
							 WHERE A.status = 'Y' $sqlfilter 
							 $query_order ";	

		$sql_limit = sprintf("%s LIMIT %d, %d", $sql,  $endoffset, $Paging->ResultsPerPage);
		$Paging->TotalResults = Product_Model::count_row_products($sqlfilter, $query_order);

		$resultdata = izy::getAll($sql_limit);
		$category_name = (!$alias_cat)? "" : $resultdata[0]['category_name'];

		$smarty->assign('order_product', $orderq);
	    $smarty->assign("statuspagination", 1);
		$smarty->assign("InfoArray", $Paging->InfoArray());
		$smarty->assign("halaman", $halaman);
		$smarty->assign("jlhdata", $Paging->TotalResults);
		$smarty->assign("url_tambahan", $url_tambahan);
		$smarty->assign("resultdata", $resultdata);
	    $smarty->assign('category_name', $category_name);
	    $smarty->assign('datacatproductagen',Agen_Model::get_catproducts($id));
	    $smarty->assign('kode_agen', $id);
	    $smarty->assign('data_agen', izy::findOne('tb_agen', 'id=?', array($id)));

	    $smarty->display(basepath."/templates/$smarty->path_user/product-list-agen.tpl");
	}

	static function all_agen(){
		require_once basepath.'/libraries/class/classpage.php';

	    $smarty = AppModules::init_smarty();

	    $allsettings = $smarty->getTemplateVars('allsettings');
	    $smarty->assign('meta_title', 'List Agen | ' . $allsettings['metatitle']);

	    //-- dibuat gini menangkap variabel untuk mencegah sql injection 
	    $app = \Slim\Slim::getInstance();
		$request = $app->request();
		$searchq = $request->params('q');
		$orderq = $request->params('order');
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

		$sql = "SELECT id, nama, alamat, telp, gambar FROM tb_agen WHERE id IS NOT NULL";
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

	    $smarty->display(basepath."/templates/$smarty->path_user/all-agen.tpl");
	}

}
?>