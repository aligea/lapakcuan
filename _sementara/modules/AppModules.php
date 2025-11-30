<?php
class AppModules {
	function __construct(){
		$this->init_controllers();
		$this->init_routers();
	}

	static function init_controllers(){
		$folderpath = basepath.'/modules/controllers'; 
		$controller_folder = scandir($folderpath);
		foreach ($controller_folder as $file_controller) {
		  if(pathinfo($file_controller, PATHINFO_EXTENSION) == 'php'){
		    include_once $folderpath.DIRECTORY_SEPARATOR.$file_controller;
		  }
		}		
	}

	static function init_models(){
		$folderpath = basepath.'/modules/models'; 
		$foldertarget = scandir($folderpath);
		foreach ($foldertarget as $file) {
		  if(pathinfo($file, PATHINFO_EXTENSION) == 'php'){
		    include_once $folderpath.DIRECTORY_SEPARATOR.$file;
		  }
		}		
	}
	static function init_helpers(){
		$folderpath = basepath.'/modules/helpers'; 
		$foldertarget = scandir($folderpath);
		foreach ($foldertarget as $file) {
		  if(pathinfo($file, PATHINFO_EXTENSION) == 'php'){
		    include_once $folderpath.DIRECTORY_SEPARATOR.$file;
		  }
		}		
	}

	static function init_routers(){
		include basepath.'/modules/AppRouters.php';
	}

	static function init_smarty(){
		require_once basepath.'/libraries/smarty/Smarty.class.php';	

		$smarty = new Smarty;
	    //$smarty->caching = FALSE;

	    $smarty->assign("config", $_SESSION['config']); 

	    $smarty->assign('waktu_server', date("F d, Y H:i:s", time()));
	    $smarty->assign('basepath', basepath);
	    $smarty->assign('baseurl', baseurl);
	    $smarty->assign('baseurlroot', baseurlroot);
	    $smarty->assign('config', $_SESSION['config']);

	    //-- ambil data setting
	    $setting = izy::getRow('SELECT * FROM tb_setting');
	    
	    $allsettings = json_decode($setting['allsettings'], true);

	    //-- penyesuaian set default setting
	    if(!isset($allsettings['row_per_page'])){
	    	$allsettings['row_per_page'] = 12;
	    }
	    if(!isset($allsettings['show_price'])){
	    	$allsettings['show_price'] = true;
	    }
	    if(!isset($allsettings['setadd'])){
	    	$allsettings['setadd'] = true;
	    }



	    $path_user = $allsettings['path_user'];
	    

	    $smarty->path_user = $path_user;

	    $login_customer = Helper::init_login_customer();

	    $smarty->assign("login_customer", $login_customer);     
	    $smarty->assign("allsettings", $allsettings);
	    $smarty->assign("path_user", $path_user);
	    $smarty->assign("favico", Helper::fix_url($setting['favico']));
	    $smarty->assign("meta_keyword", $setting['metakey']);
	    $smarty->assign("meta_description", $setting['metadesc']);
	    $smarty->assign("meta_title", $setting['metatitle']);
	    $smarty->assign("google_analytics", stripcslashes($setting['google_analytics']));
	    $smarty->assign("datasetting", $setting);
	    $smarty->assign("setting", $setting);
	    $smarty->assign("runningtext", $setting["pengumuman"]);
	    $smarty->assign("logo", Helper::fix_url($setting['logo']));

		if(isset($_SESSION['login_admin'])){
	        $smarty->assign('login_admin', $_SESSION['login_admin']);
	    }

	    //-- sisip data cart
	    $carts = ($_SESSION['carts'])? $_SESSION['carts'] : array();
	    $smarty->assign("carts", $carts);

	     //-- sisip data user / login_user ada di file modules/includes/app-module.php
	    $login_customer = Helper::cekLoginCustomer();
	    $smarty->assign("login_customer", $login_customer);
	    $smarty->assign('datacatproduct', Product_Model::get_catproducts());

	    $smarty->assign('og', array(
	    	'type'=>'website',
	    	'title'=>$setting['metatitle'],
	    	'url'=>Helper::selfURL(),
	    	'image'=>Helper::fix_url($setting['logo']),
	    	'site_name'=>$_SESSION['config']['namaperusahaan'],
	    	'description'=>$setting['metadesc']
	    ));
	
	    //-- matikan sistem kalo offline
	    if($allsettings['maintenance'] == 'offline'){
	       $app = \Slim\Slim::getInstance();
	       $app->halt('204', 'offline');
	    }


	    return $smarty;
	}
}
?>