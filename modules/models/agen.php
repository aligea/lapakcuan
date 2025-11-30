<?php
class Agen_Model {
	static function get_all_agen(){
		$data = izy::getAll("SELECT * 
			FROM tb_agen 
			WHERE id IS NOT NULL  
			ORDER by id DESC");
		return $data;
	}
	static function get_agen_unggulan($limit = 0){
		$sql_limit = ($limit > 0) ? "LIMIT $limit" : ""; 
		$data = izy::getAll("SELECT * 
			FROM tb_agen 
			WHERE id IS NOT NULL AND status = 1
			ORDER by id DESC
			$sql_limit ");
		return $data;
	}
	static function get_catproducts($agen_id){
		//-- listing data category product

		$datacatproduct = izy::getAll("SELECT A.id, A.name, A.alias 
			FROM tb_catproducts A 
				INNER JOIN tb_products_catproducts B ON B.category_id = A.id 
				INNER JOIN tb_products C ON C.id = B.product_id
			WHERE A.parent_id = 0 AND C.agen_id = ?
			GROUP BY A.id 
			ORDER BY A.name ASC, A.id ASC",array($agen_id));


		foreach ($datacatproduct as $key => $catproduct) {
			$datasubcatproduct = izy::getAll("SELECT A.id, A.name, A.alias 
			FROM tb_catproducts A 
				INNER JOIN tb_products_catproducts B ON B.category_id = A.id 
				INNER JOIN tb_products C ON C.id = B.product_id
			WHERE A.parent_id = ? AND C.agen_id = ?
			GROUP BY A.id 
			ORDER BY A.name ASC", array($catproduct['id'],$agen_id));


			$datacatproduct[$key]['jumlahsubcat'] = count($datasubcatproduct);
			$datacatproduct[$key]['datasubcat'] = $datasubcatproduct;
			$i++;
		}
		return $datacatproduct;
	}
}
?>