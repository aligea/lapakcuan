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

		$orderq = ($request->params('order') == "")? 'popularity' : $request->params('order');
		switch ($orderq) {
			case 'name':
				$query_order = " ORDER BY A.name ASC ";
				break;
			case 'dname':
				$query_order = " ORDER BY  A.name DESC ";
				break;
			case 'newest':
				$query_order = " ORDER BY A.id DESC ";
				break;
			case 'oldest':
				$query_order = " ORDER BY  A.id ASC ";
				break;
			case 'highest':
				$query_order = " ORDER BY A.price DESC ";
				break;
			case 'lowest':
				$query_order = " ORDER BY A.price ASC ";
				break;
			case 'popularity':
				$query_order = " ORDER BY A.dilihat DESC ";
				break;
			case 'rating':
				$query_order = " ORDER BY A.rating_hasil DESC ";
				break;					
			default:
				$query_order = " ORDER BY A.id DESC ";
				break;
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
		$Paging->TotalResults = Product_Model::count_row_products(
			$sqlfilter, 
			$query_order);

		$resultdata = Product_Model::fetch_products(
			$endoffset, 
			$Paging->ResultsPerPage, 
			$sqlfilter,
			$query_order);
		//-- untuk masukan wishlist benyamin 20160406
		foreach ($resultdata as $key => $data) $resultdata[$key]['wishlist'] = Product_Model::check_wislist_product_customer($data['id']);

		$category_name = (!$alias)? "" : $resultdata[0]['category_name'];
		$wishlist = Product_Model::get_wishlist_product();
		

		$smarty->assign('order_product', $orderq);
	    $smarty->assign("statuspagination", 1);
		$smarty->assign("InfoArray", $Paging->InfoArray());
		$smarty->assign("halaman", $halaman);
		$smarty->assign("jlhdata", $Paging->TotalResults);
		$smarty->assign("url_tambahan", $url_tambahan);
		$smarty->assign("resultdata", $resultdata);
	    $smarty->assign('category_name', $category_name);
	    $smarty->assign('wishlist', $wishlist);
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

	  	$product_obj = Product_Model::get_product($alias);
	  	$product = get_object_vars($product_obj);

	  	if(!$product['id']){
	    	$app = \Slim\Slim::getInstance();
	    	$app->notFound();
	    	return;
	  	}
	  	$product['atribut'] = json_decode($product['atribut']);
	  	$product['atribut2'] = json_decode($product['atribut2']);

	  	$rating_product = Product_Model::get_ratingproduct($alias);

	  	$datatag = (!empty($product['tag'])) ? explode(';', $product['tag']) : array();
	  	$atribut = (!empty($product['atribut']->data)) ? array('name' =>$product['atribut']->name ,'data' => explode(';', $product['atribut']->data)) : array();
	  	$atribut2 = (!empty($product['atribut2']->data)) ? array('name' =>$product['atribut2']->name ,'data' => explode(';', $product['atribut2']->data)) : array();
	  
	  	$smarty->assign('atribut', $atribut);
	  	$smarty->assign('atribut2', $atribut2);
	  	$smarty->assign('datatag', $datatag);
	  	$smarty->assign('product', $product);
	  	$smarty->assign('detproduct', $product);
	  	//rating product
	  	$smarty->assign('ratingproduct', $rating_product);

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

	static function add_rating(){
	  $app = \Slim\Slim::getInstance();
	  $request = $app->request();

	  $obj = izy::dispense('tb_rating');
	  $obj->id_produk = $request->params('id_produk');
	  $obj->id_user = $_SESSION['login_customer']['id'];
	  $obj->rating = $request->params('rating');
	  $obj->title = $request->params('judul');
	  $obj->description = $request->params('deskripsi');
	  $obj->time = date('Y-m-d H:i:s');

	  izy::begin();
	  try {
	    $data_id = izy::store($obj);
	    Product_Model::hitung_rating($obj);
	    izy::commit();
	    $result = "berhasil";
	  } catch(Exception $e) {
	    $result = $e->getMessage();

	  }

	  echo $result;
	}

	static function validate_rating(){
		$app = \Slim\Slim::getInstance();
		$request = $app->request();

		$produk = $request->params('id_produk');
		$user = $_SESSION['login_customer']['id'];

		$arrayToJs = array();
		$i = 0;
		$row = izy::findOne('tb_rating', 'id_produk=? AND id_user=?', array($produk,$user));

		if($row->id >0 && $user !=""){
			$arrayToJs[$i][0] = 'judul';
			$arrayToJs[$i][1] = false;
			$arrayToJs[$i][2] = "Sebelumnya anda sudah pernah memberikan rating pada produk ini.";
		}else{
			$arrayToJs[$i][0] = 'judul';
			$arrayToJs[$i][1] = true;
		}
		
		echo json_encode($arrayToJs);	
	}
}
?>