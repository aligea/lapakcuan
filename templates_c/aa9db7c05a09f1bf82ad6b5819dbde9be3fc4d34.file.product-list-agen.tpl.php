<?php /* Smarty version Smarty-3.0.8, created on 2016-04-01 15:30:21
         compiled from "E:\xampp-php5.4\htdocs\lapakcuan/templates/lapakcuan-responsive/product-list-agen.tpl" */ ?>
<?php /*%%SmartyHeaderCode:380556fe319d183783-80882695%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'aa9db7c05a09f1bf82ad6b5819dbde9be3fc4d34' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\lapakcuan/templates/lapakcuan-responsive/product-list-agen.tpl',
      1 => 1459499416,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '380556fe319d183783-80882695',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>

<section class="container" id="">
    <!--<div class="">
        <ol class="breadcrumb">
          <li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/">Home</a></li>
          <li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product-list">Product List</a></li>
        </ol>
	</div>-->

	<div class="row">
      <div class="col-xs-12" align="right">
            <form id="order" class="form-inline" method="get" action="<?php echo $_smarty_tpl->getVariable('_SERVER')->value['PHP_SELF'];?>
">
              <div class="form-group">
                <label for="dd_order">Urut berdasarkan : </label>
                <select name="order" class="form-control order_custom" id="dd_order" onchange='this.form.submit()'>
                    <option <?php if (($_smarty_tpl->getVariable('order_product')->value=='newest')){?> selected="selected" <?php }?> value="newest" >Produk Terbaru</option>
                    <!--<option <?php if (($_smarty_tpl->getVariable('order_product')->value=='oldest')){?> selected="selected" <?php }?> value="oldest" >Oldest Products</option>-->
                    <option <?php if (($_smarty_tpl->getVariable('order_product')->value=='highest')){?> selected="selected" <?php }?> value="highest" >Harga termahal</option>
                    <option <?php if (($_smarty_tpl->getVariable('order_product')->value=='lowest')){?> selected="selected" <?php }?> value="lowest" >Harga termurah</option>
                	<option <?php if (($_smarty_tpl->getVariable('order_product')->value=='popularity')){?> selected="selected" <?php }?> value="popularity" >Popularitas</option>
                	<option <?php if (($_smarty_tpl->getVariable('order_product')->value=='rating')){?> selected="selected" <?php }?> value="rating" >Rating</option>
                    <option <?php if (($_smarty_tpl->getVariable('order_product')->value=='name')){?> selected="selected" <?php }?> value="name" >Alphabet (A-Z)</option>
                    <option <?php if (($_smarty_tpl->getVariable('order_product')->value=='dname')){?> selected="selected" <?php }?> value="dname" >Alphabet (Z-A)</option>
                </select>
                <input type="hidden" name="q" value="<?php echo $_GET['q'];?>
">
              </div>
            </form>
      </div>
    </div>
    
    <div class="row">
	  <div class="col-xs-3" id="sidekiriproduk">
      	<div class="row">
        	<img src="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('data_agen')->value['gambar']);?>
" class="img img-responsive"/>
        	<h3><?php echo $_smarty_tpl->getVariable('data_agen')->value['nama'];?>
</h3>
            <p><?php echo $_smarty_tpl->getVariable('data_agen')->value['alamat'];?>
</p>
        </div>
        <div class="row">
        	<h4style="padding:0;margin:0;">
            Kategori Produk :
            </h4>
            <ul class="nav nav-listing-produk">
              <?php  $_smarty_tpl->tpl_vars['catproduct'] = new Smarty_Variable;
 $_smarty_tpl->tpl_vars['myId'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datacatproductagen')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['catproduct']->key => $_smarty_tpl->tpl_vars['catproduct']->value){
 $_smarty_tpl->tpl_vars['myId']->value = $_smarty_tpl->tpl_vars['catproduct']->key;
?>
              <?php if ($_smarty_tpl->tpl_vars['catproduct']->value['jumlahsubcat']>0){?>
              <li class="dropdown"> <a data-toggle="collapse" data-parent="#accordian" href="#cat-<?php echo $_smarty_tpl->tpl_vars['catproduct']->value['id'];?>
"> <?php echo strtoupper($_smarty_tpl->tpl_vars['catproduct']->value['name']);?>
 <span class="caret"></span> </a>
                <ul class="nav collapse" id="cat-<?php echo $_smarty_tpl->tpl_vars['catproduct']->value['id'];?>
">
                  <?php  $_smarty_tpl->tpl_vars['subcat'] = new Smarty_Variable;
 $_smarty_tpl->tpl_vars['myId'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['catproduct']->value['datasubcat']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['subcat']->key => $_smarty_tpl->tpl_vars['subcat']->value){
 $_smarty_tpl->tpl_vars['myId']->value = $_smarty_tpl->tpl_vars['subcat']->key;
?>
                  <li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/toko-agen/<?php echo $_smarty_tpl->getVariable('kode_agen')->value;?>
/<?php echo $_smarty_tpl->tpl_vars['subcat']->value['alias'];?>
"><?php echo strtoupper($_smarty_tpl->tpl_vars['subcat']->value['name']);?>
</a></li>
                  <?php }} ?>
                </ul>
              </li>
              <?php }else{ ?>
              <li> <a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/toko-agen/<?php echo $_smarty_tpl->getVariable('kode_agen')->value;?>
/<?php echo $_smarty_tpl->tpl_vars['catproduct']->value['alias'];?>
"> 
                <!--<i class="glyphicon glyphicon-menu-right"></i>--> 
                <?php echo strtoupper($_smarty_tpl->tpl_vars['catproduct']->value['name']);?>
 </a> </li>
              <?php }?>
              <?php }} ?>
            </ul>
        </div>
      	
      </div>
      <div class="col-xs-9">
        <div class="row listing_product">
        <?php  $_smarty_tpl->tpl_vars['data'] = new Smarty_Variable;
 $_smarty_tpl->tpl_vars['myId'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('resultdata')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['data']->key => $_smarty_tpl->tpl_vars['data']->value){
 $_smarty_tpl->tpl_vars['myId']->value = $_smarty_tpl->tpl_vars['data']->key;
?>
        <?php $_smarty_tpl->tpl_vars['product'] = new Smarty_variable($_smarty_tpl->tpl_vars['data']->value, null, null);?>
          <div class="col-sm-6">
            <div class="row">
              <div class="col-xs-6">
              	<a title="Click to see detail" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product/<?php echo $_smarty_tpl->getVariable('product')->value['alias'];?>
.html">
		  			<?php $_smarty_tpl->tpl_vars['fakefile_url'] = new Smarty_variable(Helper::create_fake_filename($_smarty_tpl->getVariable('product')->value['images']), null, null);?>
      				<img class="img-responsive img-thumbnail" alt="<?php echo $_smarty_tpl->getVariable('product')->value['name'];?>
" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/img/resize?file=<?php echo $_smarty_tpl->getVariable('fakefile_url')->value;?>
&w=<?php echo $_smarty_tpl->getVariable('allsettings')->value['image_product_width'];?>
&h=<?php echo $_smarty_tpl->getVariable('allsettings')->value['image_product_height'];?>
">
        		</a>
              </div>
              <div class="col-xs-6">
            <span class="rating">
              <?php $_smarty_tpl->tpl_vars['counter'] = new Smarty_Variable;$_smarty_tpl->tpl_vars['counter']->step = 1;$_smarty_tpl->tpl_vars['counter']->total = (int)ceil(($_smarty_tpl->tpl_vars['counter']->step > 0 ? 5+1 - (1) : 1-(5)+1)/abs($_smarty_tpl->tpl_vars['counter']->step));
if ($_smarty_tpl->tpl_vars['counter']->total > 0){
for ($_smarty_tpl->tpl_vars['counter']->value = 1, $_smarty_tpl->tpl_vars['counter']->iteration = 1;$_smarty_tpl->tpl_vars['counter']->iteration <= $_smarty_tpl->tpl_vars['counter']->total;$_smarty_tpl->tpl_vars['counter']->value += $_smarty_tpl->tpl_vars['counter']->step, $_smarty_tpl->tpl_vars['counter']->iteration++){
$_smarty_tpl->tpl_vars['counter']->first = $_smarty_tpl->tpl_vars['counter']->iteration == 1;$_smarty_tpl->tpl_vars['counter']->last = $_smarty_tpl->tpl_vars['counter']->iteration == $_smarty_tpl->tpl_vars['counter']->total;?>
                <i class="glyphicon glyphicon-star <?php if ($_smarty_tpl->tpl_vars['counter']->value<=$_smarty_tpl->getVariable('product')->value['rating_hasil']){?> rated <?php }?>"></i>
              <?php }} ?>
            </span>
                
                <?php if ($_smarty_tpl->tpl_vars['data']->value['disc']>0){?>
                  <div class="disc-box"><span>DISC<br> <?php echo $_smarty_tpl->tpl_vars['data']->value['disc'];?>
%</span></div>
                <?php }?>
                <div class="product-name"><?php echo $_smarty_tpl->getVariable('product')->value['name'];?>
</div>
                <div class="row">
                  <div class="col-xs-3"></div>
                  <div class="col-xs-9"></div>
                </div>
              </div>
            </div>
          </div>
        <?php }} ?>
        </div>
      <?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/pagination.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?> 
      </div>
    </div>
</section>


<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>