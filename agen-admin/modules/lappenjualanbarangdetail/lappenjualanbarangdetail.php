<?php
//-- router
$app->get('/lappenjualanbarangdetail', 'get_lappenjualanbarangdetail')->name('lappenjualanbarangdetail-view');
$app->post('/lappenjualanbarangdetail', 'post_lappenjualanbarangdetail')->name('lappenjualanbarangdetail-view');
$app->map('/lappenjualanbarangdetail/fetch', 'fetch_lappenjualanbarangdetail')->name('lappenjualanbarangdetail-view')->via('POST', "GET");
$app->map('/lappenjualanbarangdetail/print', 'print_lappenjualanbarangdetail')->name('lappenjualanbarangdetail-view')->via('POST', "GET");
$app->map('/lappenjualanbarangdetail/export', 'export_lappenjualanbarangdetail')->name('lappenjualanbarangdetail-view')->via('POST', "GET");

//-- controller
function post_lappenjualanbarangdetail(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();

	$smarty->display(basepath.'/modules/lappenjualanbarangdetail/view-lappenjualanbarangdetail.tpl');
}
function get_lappenjualanbarangdetail(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	
	$smarty = newSmarty();
	$smarty->assign('content', basepath.'/modules/lappenjualanbarangdetail/view-lappenjualanbarangdetail.tpl');
	$smarty->display(basepath."/modules/main.tpl");
}
function export_lappenjualanbarangdetail(){
	require_once basepath.'/libraries/class/export-xls.class.php';
	require_once basepath.'/libraries/smarty/Smarty.class.php';

	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$jenis_status = $request->params('jenis_status');
	$tglakhir = $request->params('tglakhir');
	$tglmulai = $request->params('tglmulai');
	$type = $request->params('type');

	$where_between = "";
	if ($tglmulai != "" && $tglakhir != "") {
		$temp = explode("-", $tglmulai);
		$tglmulai = $temp[2]."-".$temp[1]."-".$temp[0];
		$temp = explode("-", $tglakhir);
		$tglakhir = $temp[2]."-".$temp[1]."-".$temp[0];
		
		$where_between = " AND B.tanggal BETWEEN '$tglmulai' AND '$tglakhir' ";
	}

	$where_status = "";
	if($jenis_status == "1") {
		$where_status = " AND B.status = 'done' ";
	}elseif ($jenis_status == "0") {
		$where_status = " AND B.status != 'done' ";
	}

	
	$smarty = newSmarty();
	$db = mysqliConnection();
	$sql = "SELECT A.barang, C.name , sum(A.qty) as jumlah, sum(A.totalharga) as total  
			FROM tb_detailtrans A 
			INNER JOIN tb_headtrans B ON B.nofak = A.nofak INNER JOIN tb_products C ON A.barang=C.id 
			WHERE A.barang IS NOT NULL $where_between $where_status
			GROUP BY A.barang
			ORDER BY C.name";

	$rs = $db->query($sql) or die($db->error);

	$filename = $request->params('namafile');
	$filename = ($filename == "") ? "export.xls" : $filename.'.xls';
	$xls = new ExportXLS($filename);
	$kolom = array();

	$i = 0;
	while ($rowfield = $rs->fetch_field()) {
		$kolom[$i] = $rowfield->name;
		$i++;
	}

	//-- head
	$xls -> addHeader($kolom);

	//-- body/data
	$data = array();
	$i = $j = 0;
	while ($rowdata = $rs->fetch_assoc()) {
		for ($i = 0; $i < count($kolom); $i++) {
			$data[$j][$kolom[$i]] = $rowdata[$kolom[$i]];
		}
		

		$xls-> addRow($data[$j]);
		$j++;
	}

	$db = $rs = null;

	//-- output
	$xls -> sendFile();
}
function fetch_lappenjualanbarangdetail(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';

	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$jenis_status = $request->params('jenis_status');
	$tglakhir = $request->params('tglakhir');
	$tglmulai = $request->params('tglmulai');
	$type = $request->params('type');

	$where_between = "";
	if ($tglmulai != "" && $tglakhir != "") {
		$temp = explode("-", $tglmulai);
		$tglmulai = $temp[2]."-".$temp[1]."-".$temp[0];
		$temp = explode("-", $tglakhir);
		$tglakhir = $temp[2]."-".$temp[1]."-".$temp[0];
		
		$where_between = " AND B.tanggal BETWEEN '$tglmulai' AND '$tglakhir' ";
	}

	$where_status = "";
	if($jenis_status == "1") {
		$where_status = " AND B.status = 'done' ";
	}elseif ($jenis_status == "0") {
		$where_status = " AND B.status != 'rejected' ";
	}

	
	$smarty = newSmarty();
	
	$filter_agen = " AND C.agen_id = '".$_SESSION['login_agen']['id']."' ";
	$sql = "SELECT A.tanggal, A.nofak, A.email, A.status, 
		B.qty, B.harga, B.disc, B.totalharga, B.barang, A.id, 
		C.name as nama_barang
		FROM tb_headtrans A INNER JOIN tb_detailtrans B ON A.nofak = B.nofak
		INNER JOIN tb_products C ON B.barang = C.id
		WHERE A.id IS NOT NULL $where_status $where_between $filter_agen
		ORDER BY A.tanggal DESC, A.nofak DESC, C.name ASC ";

	$datalaporan = izy::getAll($sql);

	$smarty->assign('datalaporan', $datalaporan);
	$smarty->display(basepath.'/modules/lappenjualanbarangdetail/post-lappenjualanbarangdetail.tpl');
}
function print_lappenjualanbarangdetail(){
	require_once basepath.'/libraries/smarty/Smarty.class.php';
	$smarty = newSmarty();

	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	$jenis_status = $request->params('jenis_status');
	$tglakhir = $request->params('tglakhir');
	$tglmulai = $request->params('tglmulai');
	$type = $request->params('type');

	$where_between = "";
	if ($tglmulai != "" && $tglakhir != "") {
		$temp = explode("-", $tglmulai);
		$tglmulai_query = $temp[2]."-".$temp[1]."-".$temp[0];
		$temp = explode("-", $tglakhir);
		$tglakhir_query = $temp[2]."-".$temp[1]."-".$temp[0];
		
		$where_between = " AND B.tanggal BETWEEN '$tglmulai_query' AND '$tglakhir_query' ";
	}

	$where_status = "";
	if($jenis_status == "1") {
		$where_status = " AND B.status = 'done' ";
	}elseif ($jenis_status == "0") {
		$where_status = " AND B.status != 'done' ";
	}

	
	$smarty = newSmarty();
	
	$filter_agen = " AND C.agen_id = '".$_SESSION['login_agen']['id']."' ";
	$sql = "SELECT A.barang, C.name , sum(A.qty) as jumlah, sum(A.totalharga) as total  
			FROM tb_detailtrans A 
			INNER JOIN tb_headtrans B ON B.nofak = A.nofak INNER JOIN tb_products C ON A.barang=C.id 
			WHERE A.barang IS NOT NULL $where_between $where_status $filter_agen
			GROUP BY A.barang
			ORDER BY C.name";

	$datalaporan = izy::getAll($sql);


	 //-- ambil data setting
    $setting = izy::getRow('SELECT * FROM tb_setting');
    $allsettings = json_decode($setting['allsettings'], true);

	$smarty->assign("tglmulai", $tglmulai);
	$smarty->assign("tglakhir", $tglakhir);
	$smarty->assign("allsettings", $allsettings);
	$smarty->assign('datalaporan', $datalaporan);
	$smarty->display(basepath.'/modules/lappenjualanbarangdetail/print-lappenjualanbarangdetail.tpl');
}
?>