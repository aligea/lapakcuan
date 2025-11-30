<?php
class HomeCtrl{
	static function view(){
	    $smarty = AppModules::init_smarty();

	    $smarty->assign('dataproductwithcatproduct', Product_Model::get_all_product_with_catproduct());
	    $smarty->assign('topnewproducts', Product_Model::get_topnew_products());
	    $smarty->assign('featuredproducts', Product_Model::get_featured_products());
	    $smarty->assign('bestsellerproducts', Product_Model::get_bestseller_products());
	    $smarty->assign('allbanner', Banner_Model::get_all_banner());
	    $smarty->assign('dataagen', Agen_Model::get_agen_unggulan(6));

	    $smarty->display(basepath."/templates/$smarty->path_user/index.tpl");
	}
}
?>