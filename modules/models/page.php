<?php
class Page_Model {

  static function get_page($alias){
    return izy::getRow("SELECT * 
      FROM tb_pages 
      WHERE page=? ", array($alias));
  }
  
}
?>