<?php
class ProductCtrl{
	static function view_productlist($alias = false){
		require_once basepath.'/libraries/class/classpage.php';

	    $smarty = AppModules::init_smarty();

	    $allsettings = $smarty->getTemplateVars('allsettings');
	    $smarty->assign('meta_title', 'Product List | ' . $allsettings['metatitle']);

	    //-- dibuat gini menangkap variabel untuk mencegah sql injection 
	    $app = \Slim\Slim::getInstance();
		$request = $app->request();
		$searchq = $request->params('q');
		$orderq = $request->params('order');
		//-- ./

		//-- ini nanti untuk manipulasi penambahan filter, var diambil dari url
		$url_tambahan = "";
		//-- ./

		$sqlfilter = (!$alias)? "" :  " AND C.alias = '$alias' ";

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
		// d($query_order);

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

		$sql = "SELECT A.id, A.alias, A.name, A.simple, A.images, A.price, A.spesial, A.new, A.terlaris, A.featured, A.disc,
			C.id as category_id, C.name as category_name, C.alias as category_alias
			FROM tb_products A INNER JOIN tb_products_catproducts B ON A.id = B.product_id
			INNER JOIN tb_catproducts C ON B.category_id = C.id
			WHERE A.status = 'Y' $sqlfilter
			$query_order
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
	    $smarty->display(basepath."/templates/$smarty->path_user/product-list.tpl");
	}
	static function view_searchproduct(){
	    require_once basepath.'/libraries/class/classpage.php';
	    
	    $smarty = AppModules::init_smarty();

	    $allsettings = $smarty->getTemplateVars('allsettings');
	    $smarty->assign('meta_title', 'Search Products | ' . $allsettings['metatitle']);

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
		$Paging->LinksPerPage = 6;
		$Paging->PageVarName = "page";

		$url_tambahan="&q=".($searchq)."&order=".($orderq);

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
		
		$page = $request->params('page');
		$endoffset = 0;
		if($page > 1){
			$endoffset = ($page - 1) * $Paging->ResultsPerPage;
		}

		$sql = "SELECT A.id, A.alias, A.name, A.simple, A.images, A.price, A.spesial, A.new, A.terlaris, A.featured, A.disc,
			C.id as category_id, C.name as category_name, C.alias as category_alias
			FROM tb_products A INNER JOIN tb_products_catproducts B ON A.id = B.product_id
			INNER JOIN tb_catproducts C ON B.category_id = C.id
			WHERE A.status = 'Y' AND A.name LIKE '%$searchq%'
			$query_order
			-- ORDER BY C.name ASC, A.name ASC
			";
		$sql_limit = sprintf("%s LIMIT %d, %d", $sql,  $endoffset, $Paging->ResultsPerPage);

		$db = mysqliConnection();
		$rs = $db->query($sql) or die($db->error);
		$Paging->TotalResults = $rs->num_rows;
		$InfoArray = $Paging->InfoArray();
		$db = $rs = null;

		$resultdata = izy::getAll($sql_limit);


		$smarty->assign("statuspagination", 1);
		$smarty->assign("InfoArray", $InfoArray);
		$smarty->assign("halaman", $halaman);
		$smarty->assign("jlhcari", $Paging->TotalResults);
		$smarty->assign("url_tambahan", $url_tambahan);
		$smarty->assign("resultdata", $resultdata);

	    $smarty->assign('searchq', $searchq);
	    $smarty->display(basepath."/templates/$smarty->path_user/search.tpl");	
	}
	static function view_detailproduct($alias){
		require_once basepath.'/libraries/class/classpage.php';
	    
	    $smarty = AppModules::init_smarty();

	    $allsettings = $smarty->getTemplateVars('allsettings');

	  	$alias = str_replace('.html', '', $alias);

	  	$product = izy::getRow("SELECT A.*, C.id as category_id, C.name as category_name, C.alias as category_alias
		  FROM tb_products A INNER JOIN tb_products_catproducts B ON A.id = B.product_id
		  INNER JOIN tb_catproducts C ON B.category_id = C.id
		  WHERE A.status = 'Y' AND A.alias =? ", array($alias));

	  	if(!$product['id']){
	    	$app = \Slim\Slim::getInstance();
	    	$app->notFound();
	  	}
	  	$product['atribut'] = json_decode($product['atribut']);
	  	$product['atribut2'] = json_decode($product['atribut2']);


	  	$datatag = (!empty($product['tag'])) ? explode(';', $product['tag']) : array();
	  	$atribut = (!empty($product['atribut']->data)) ? array('name' =>$product['atribut']->name ,'data' => explode(';', $product['atribut']->data)) : array();
	  	$atribut2 = (!empty($product['atribut2']->data)) ? array('name' =>$product['atribut2']->name ,'data' => explode(';', $product['atribut2']->data)) : array();
	  
	  	$smarty->assign('atribut', $atribut);
	  	$smarty->assign('atribut2', $atribut2);
	  	$smarty->assign('datatag', $datatag);
	  	$smarty->assign('product', $product);
	  	$smarty->assign('detproduct', $product);

	  	$smarty->assign('meta_title', $product['name']. ' | ' . $allsettings['metatitle'] );
	  	$smarty->assign("meta_keyword", $product['name']);
	  	$smarty->assign("meta_description", $product['simple']);

	  $smarty->display(basepath."/templates/$smarty->path_user/product.tpl");
	}
	static function view_productbytag($tag){
		require_once basepath.'/libraries/class/classpage.php';
	    
	    $smarty = AppModules::init_smarty();

	    $allsettings = $smarty->getTemplateVars('allsettings');
	    $smarty->assign('meta_title', "Product List $tag | " . $allsettings['metatitle']);

	    //-- dibuat gini menangkap variabel untuk mencegah sql injection 
	    $app = \Slim\Slim::getInstance();
		$request = $app->request();
		$searchq = $request->params('q');
		//-- ./

		//-- ini nanti untuk manipulasi penambahan filter, var diambil dari url
		$url_tambahan = "";
		//-- ./

		$sqlfilter = (!$tag)? "" :  " AND A.tag like '%$tag%' ";

		$Paging = new PagedResults();
		$Paging->ResultsPerPage = $allsettings['row_per_page'];;
		$Paging->LinksPerPage = 6;
		$Paging->PageVarName = "page";
		
		$url_tambahan="&search=".($_GET['search']);
		
		$page = $request->params('page');
		$endoffset = 0;
		if($page > 1){
			$endoffset = ($page - 1) * $Paging->ResultsPerPage;
		}

		$sql = "SELECT A.id, A.alias, A.name, A.simple, A.images, A.price, A.spesial, C.id as category_id, C.name as category_name, C.alias as category_alias
			FROM tb_products A INNER JOIN tb_products_catproducts B ON A.id = B.product_id
			INNER JOIN tb_catproducts C ON B.category_id = C.id
			WHERE A.status = 'Y' $sqlfilter
			ORDER BY A.name ASC
			";
		$sql_limit = sprintf("%s LIMIT %d, %d", $sql,  $endoffset, $Paging->ResultsPerPage);

		$db = mysqliConnection();
		$rs = $db->query($sql) or die($db->error);
		$Paging->TotalResults = $rs->num_rows;
		$db = $rs = null;
		$InfoArray = $Paging->InfoArray();
		

		$resultdata = izy::getAll($sql_limit);
		$category_name = "Tag ".$tag." ";


		$smarty->assign("statuspagination", 1);
		$smarty->assign("InfoArray", $InfoArray);
		$smarty->assign("halaman", $halaman);
		$smarty->assign("jlhdata", $Paging->TotalResults);
		$smarty->assign("url_tambahan", $url_tambahan);
		$smarty->assign("resultdata", $resultdata);

	    $smarty->assign('category_name', $category_name);
	    $smarty->display(basepath."/templates/$smarty->path_user/product-list.tpl");
	}
	static function check_wislist_product_customer($product_id){
		if(count($_SESSION['login_customer']['wishlist']) == 0){
			return false;
		}
		foreach ($_SESSION['login_customer']['wishlist'] as $key => $value) {
			$wishlist = (object)$value;
			if($wishlist->product_id == $product_id){
				return true;
			}
		}
		return false;
	}
}
?>