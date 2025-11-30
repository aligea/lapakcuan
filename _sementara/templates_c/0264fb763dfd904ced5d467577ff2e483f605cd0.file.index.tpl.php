<?php /* Smarty version Smarty-3.0.8, created on 2016-03-15 15:20:41
         compiled from "E:\xampp-php5.4\htdocs\lapakcuan/templates/lapakcuan-responsive/index.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1883856e7c5d9494877-37632010%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '0264fb763dfd904ced5d467577ff2e483f605cd0' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\lapakcuan/templates/lapakcuan-responsive/index.tpl',
      1 => 1457091253,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1883856e7c5d9494877-37632010',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>

<section class="container">
        <div id="slider-carousel" class="carousel slide" data-ride="carousel">
          <ol class="carousel-indicators">
            <?php $_smarty_tpl->tpl_vars['index'] = new Smarty_variable(0, null, null);?>
            <?php  $_smarty_tpl->tpl_vars['itemBanner'] = new Smarty_Variable;
 $_smarty_tpl->tpl_vars['myId'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('allbanner')->value['atas']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['itemBanner']->key => $_smarty_tpl->tpl_vars['itemBanner']->value){
 $_smarty_tpl->tpl_vars['myId']->value = $_smarty_tpl->tpl_vars['itemBanner']->key;
?>
            <li data-target="#slider-carousel" data-slide-to="<?php echo $_smarty_tpl->getVariable('index')->value;?>
" <?php if ($_smarty_tpl->getVariable('index')->value==0){?> class="active" <?php }?>></li>
            <?php $_smarty_tpl->tpl_vars['index'] = new Smarty_variable($_smarty_tpl->getVariable('index')->value+1, null, null);?>
            <?php }} ?>
          </ol>
          <div class="carousel-inner"> <?php $_smarty_tpl->tpl_vars['index'] = new Smarty_variable(0, null, null);?>
            <?php  $_smarty_tpl->tpl_vars['bannerobjek'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('allbanner')->value['atas']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['bannerobjek']->key => $_smarty_tpl->tpl_vars['bannerobjek']->value){
?>
            <div class="item <?php if ($_smarty_tpl->getVariable('index')->value==0){?> active <?php }?>" style="padding-left:0;" align="center"> 
            	<?php $_smarty_tpl->tpl_vars['fakefile_url'] = new Smarty_variable(Helper::create_fake_filename($_smarty_tpl->tpl_vars['bannerobjek']->value['banner']), null, null);?>
            	<a class="fancybox" rel="gallery1" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/img/<?php echo $_smarty_tpl->getVariable('fakefile_url')->value;?>
" title="<?php echo $_smarty_tpl->tpl_vars['bannerobjek']->value['title'];?>
"> 
                  <img class="img-responsive" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/img/resize?file=<?php echo $_smarty_tpl->getVariable('fakefile_url')->value;?>
&w=<?php echo $_smarty_tpl->getVariable('allsettings')->value['image_banner_width'];?>
&h=<?php echo $_smarty_tpl->getVariable('allsettings')->value['image_banner_height'];?>
" alt="<?php echo $_smarty_tpl->tpl_vars['bannerobjek']->value['title'];?>
" original="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/img/<?php echo $_smarty_tpl->getVariable('fakefile_url')->value;?>
"> 
                </a> 
            </div>
            <?php $_smarty_tpl->tpl_vars['index'] = new Smarty_variable($_smarty_tpl->getVariable('index')->value+1, null, null);?>
            <?php }} ?> </div>
          <a href="#slider-carousel" class="left control-carousel hidden-xs" data-slide="prev"> <i class="fa fa-angle-left"></i> </a> <a href="#slider-carousel" class="right control-carousel hidden-xs" data-slide="next"> <i class="fa fa-angle-right"></i> </a> </div>

<div class="product-list">
<?php  $_smarty_tpl->tpl_vars['catproduct'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('dataproductwithcatproduct')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['catproduct']->key => $_smarty_tpl->tpl_vars['catproduct']->value){
?>
<?php if (count($_smarty_tpl->tpl_vars['catproduct']->value['dataproduct'])==0){?>
	<?php continue 1?>
<?php }?>  
  <div class="catproduct">
  	<div class="page-header">
      <h3><?php echo $_smarty_tpl->tpl_vars['catproduct']->value['name'];?>
</h3>
    </div>
  	<div class="row">
    <?php  $_smarty_tpl->tpl_vars['product'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['catproduct']->value['dataproduct']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['product']->key => $_smarty_tpl->tpl_vars['product']->value){
?>  
      <div class="col-md-3 col-sm-3 col-xs-6">
        <div class="product-wrapper" title="<?php echo $_smarty_tpl->tpl_vars['product']->value['name'];?>
">
      	<a title="Click to see detail" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product/<?php echo $_smarty_tpl->tpl_vars['product']->value['alias'];?>
.html">
		  <?php $_smarty_tpl->tpl_vars['fakefile_url'] = new Smarty_variable(Helper::create_fake_filename($_smarty_tpl->tpl_vars['product']->value['images']), null, null);?>
      <img class="img-responsive img-thumbnail" alt="<?php echo $_smarty_tpl->tpl_vars['product']->value['name'];?>
" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/img/resize?file=<?php echo $_smarty_tpl->getVariable('fakefile_url')->value;?>
&w=<?php echo $_smarty_tpl->getVariable('allsettings')->value['image_product_width'];?>
&h=<?php echo $_smarty_tpl->getVariable('allsettings')->value['image_product_height'];?>
">
        </a>
        <h4 class="price">
          <?php if ($_smarty_tpl->tpl_vars['product']->value['spesial']>0){?>
            <del>Rp. <?php echo number_format($_smarty_tpl->tpl_vars['product']->value['price']);?>
</del>
            <ins>Rp. <?php echo number_format($_smarty_tpl->tpl_vars['product']->value['spesial']);?>
</ins>
          <?php }else{ ?>
            Rp. <?php echo number_format($_smarty_tpl->tpl_vars['product']->value['price']);?>
  
          <?php }?>
        </h4>
        <div class="product-name"><?php echo $_smarty_tpl->tpl_vars['product']->value['name'];?>
</div>
        <div class="action-product text-center">
        	<a href="javascript:void(0)" onClick="addItemToCart(<?php echo $_smarty_tpl->tpl_vars['product']->value['id'];?>
)"  class="btn btn-danger btn-circle add-to-cart btn-cart" title="Tambahkan ke keranjang belanja anda"><i class="glyphicon glyphicon-shopping-cart"></i></a>
            <a href="javascript:void(0)" onClick="addItemToCart(<?php echo $_smarty_tpl->tpl_vars['product']->value['id'];?>
)"  class="btn btn-default btn-circle btn-wishlist" title="Tambahkan produk ini ke daftar wishlist anda"><i class="glyphicon glyphicon-heart-empty"></i></a>
            <a class="btn btn-link btn-rating" title="Klik untuk memberikan rating pada produk ini." href="#"><i class="glyphicon glyphicon-star-empty"></i> <i class="glyphicon glyphicon-star-empty"></i> <i class="glyphicon glyphicon-star-empty"></i> <i class="glyphicon glyphicon-star-empty"></i> <i class="glyphicon glyphicon-star-empty"></i> <i class="glyphicon glyphicon-star-empty"></i></a>
        </div>
        
        </div>
      </div>
    <?php }} ?>  
    </div>
  	
    <div class="text-right"> <a class="btn btn-danger btn-merah" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product-list/<?php echo $_smarty_tpl->tpl_vars['catproduct']->value['alias'];?>
" title="Liat selengkapnya <?php echo $_smarty_tpl->tpl_vars['catproduct']->value['name'];?>
">Lihat Lainnya</a></div>
  </div>
<?php }} ?>  
</div>

</section>

<section class="bgmerahtua" id="benefit_wrapper">
  <div class="container" >
      <div class="row">
        <div class="col-md-2 col-sm-4 col-xs-6" align="center">
        	<img class="img-rounded img-responsive" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/benefit-1.png" alt="Benefit">
            <h4>Jaminan 100% Aman</h4>
            <p>Payment system <?php echo $_smarty_tpl->getVariable('setting')->value['nama'];?>
 menjamin keamanan uang Anda dalam bertransaksi.</p>
        </div>
        <div class="col-md-2 col-sm-4 col-xs-6" align="center">
        	<img class="img-rounded img-responsive" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/benefit-2.png" alt="Benefit">
            <h4>Kemudahan Pembayaran</h4>
            <p><?php echo $_smarty_tpl->getVariable('setting')->value['nama'];?>
 menyediakan berbagai metode pembayaran untuk bertransaksi.</p>
        </div>
        <div class="col-md-2 col-sm-4 col-xs-6" align="center">
        	<img class="img-rounded img-responsive" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/benefit-3.png" alt="Benefit">
            <h4>Customer Support yang Responsif</h4>
            <p>CS <?php echo $_smarty_tpl->getVariable('setting')->value['nama'];?>
 siap membantu Anda di Hubungi Bukalapak dan call center <?php echo $_smarty_tpl->getVariable('setting')->value['telpon'];?>
 selama 24 jam.</p>
        </div>
        <div class="col-md-2 col-sm-4 col-xs-6" align="center">
        	<img class="img-rounded img-responsive" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/benefit-4.png" alt="Benefit">
            <h4>Berbagai Jasa Pengiriman</h4>
            <p><?php echo $_smarty_tpl->getVariable('setting')->value['nama'];?>
 menyediakan berbagai pilihan jasa pengiriman dengan jangkauan nasional.</p>
        </div>
        <div class="col-md-2 col-sm-4 col-xs-6" align="center">
        	<img class="img-rounded img-responsive" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/benefit-5.png" alt="Benefit">
            <h4>Manfaat untuk Mitra</h4>
            <p>Dapatkan <a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/page/manfaat-mitra.html">keuntungan</a> seperti akses ke komunitas Bukalapak serta tips dan trik berjualan online </p>
        </div>
        <div class="col-md-2 col-sm-4 col-xs-6" align="center">
        	<img class="img-rounded img-responsive" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/benefit-6.png" alt="Benefit">
            <h4>Kemudahan Akses Mobile</h4>
            <p>Desain website yang responsive sehingga compatible dengan semua device layar. Nikmati kemudahan jual beli dari gadget Anda.</p>
        </div>
      </div>
  </div>  
</section>

<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/section-metodepembayaran.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>
<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/section-supplier.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>
<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>