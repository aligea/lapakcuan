<?php /* Smarty version Smarty-3.0.8, created on 2016-03-18 19:26:53
         compiled from "E:\xampp-php5.4\htdocs\lapakcuan/templates/lapakcuan-responsive/product-list.tpl" */ ?>
<?php /*%%SmartyHeaderCode:638656ebf40d9677d3-35218691%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '35525ea0f1a284e8f1b98f486341b28dd0e92c18' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\lapakcuan/templates/lapakcuan-responsive/product-list.tpl',
      1 => 1457091551,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '638656ebf40d9677d3-35218691',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>

<section class="container" id="">
    <div class="">
        <ol class="breadcrumb">
          <li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/">Home</a></li>
          <li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product-list">Product List</a></li>
        </ol>
	</div>

	<div class="row">
      <div class="col-xs-12" align="right">
            <form id="order" class="form-inline" method="get" action="<?php echo $_smarty_tpl->getVariable('_SERVER')->value['PHP_SELF'];?>
">
              <div class="form-group">
                <label>Urutkan</label>
                <select name="order" class="form-control order_custom" id="dd_order" onchange='this.form.submit()'>
                    <option <?php if (($_GET['order']=='name')){?> selected="selected" <?php }?> value="name" >Alphabet (A-Z)</option>
                    <option <?php if (($_GET['order']=='dname')){?> selected="selected" <?php }?> value="dname" >Alphabet (Z-A)</option>
                    <option <?php if (($_GET['order']=='newest')){?> selected="selected" <?php }?> value="newest" >Newest Products</option>
                    <option <?php if (($_GET['order']=='oldest')){?> selected="selected" <?php }?> value="oldest" >Oldest Products</option>
                    <option <?php if (($_GET['order']=='highest')){?> selected="selected" <?php }?> value="highest" >Highest Price</option>
                    <option <?php if (($_GET['order']=='lowest')){?> selected="selected" <?php }?> value="lowest" >Lowest Price</option>
                </select>
                <input type="hidden" name="q" value="<?php echo $_GET['q'];?>
">
              </div>
            </form>
      </div>
    </div>
    
    <div class="row">
	  <div class="col-xs-3" id="sidekiriproduk">
  <div class="panel">
    <button type="button" onclick="$('#sidekiriproduk').toggle();">TOggle</button>
    <div class="panel-group category-products" id="accordian"><!--category-productsr--> 
      <?php  $_smarty_tpl->tpl_vars['catproduct'] = new Smarty_Variable;
 $_smarty_tpl->tpl_vars['myId'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datacatproduct')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['catproduct']->key => $_smarty_tpl->tpl_vars['catproduct']->value){
 $_smarty_tpl->tpl_vars['myId']->value = $_smarty_tpl->tpl_vars['catproduct']->key;
?>
      <?php if ($_smarty_tpl->tpl_vars['catproduct']->value['jumlahsubcat']>0){?>
      <div class="panel panel-default">
        <div class="panel-heading">
          <h4 class="panel-title"> 
          	<a data-toggle="collapse" data-parent="#accordian" href="#cat-<?php echo $_smarty_tpl->tpl_vars['catproduct']->value['id'];?>
"> <span class="badge pull-right"><i class="fa fa-plus"></i></span> <?php echo $_smarty_tpl->tpl_vars['catproduct']->value['name'];?>
 </a> </h4>
        </div>
        <div id="cat-<?php echo $_smarty_tpl->tpl_vars['catproduct']->value['id'];?>
" class="panel-collapse collapse">
          <div class="panel-body">
            <ul class="nav ">
              <?php  $_smarty_tpl->tpl_vars['subcat'] = new Smarty_Variable;
 $_smarty_tpl->tpl_vars['myId'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['catproduct']->value['datasubcat']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['subcat']->key => $_smarty_tpl->tpl_vars['subcat']->value){
 $_smarty_tpl->tpl_vars['myId']->value = $_smarty_tpl->tpl_vars['subcat']->key;
?>
              <li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product-list/<?php echo $_smarty_tpl->tpl_vars['subcat']->value['alias'];?>
"><?php echo $_smarty_tpl->tpl_vars['subcat']->value['name'];?>
</a></li>
              <?php }} ?>
            </ul>
          </div>
        </div>
      </div>
      <?php }else{ ?>
      <div class="panel panel-default">
        <div class="panel-heading">
          <h4 class="panel-title"><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product-list/<?php echo $_smarty_tpl->tpl_vars['catproduct']->value['alias'];?>
"><?php echo $_smarty_tpl->tpl_vars['catproduct']->value['name'];?>
</a></h4>
        </div>
      </div>
      <?php }?>
      <?php }} ?> </div>
    <!--/category-products--> 
  </div>
      </div>
      <div class="col-xs-9">
        <div class="row">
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
                <a class="btn btn-rating" title="Klik untuk memberikan rating pada produk ini." href="#"><i class="glyphicon glyphicon-star-empty"></i> <i class="glyphicon glyphicon-star-empty"></i> <i class="glyphicon glyphicon-star-empty"></i> <i class="glyphicon glyphicon-star-empty"></i> <i class="glyphicon glyphicon-star-empty"></i> <i class="glyphicon glyphicon-star-empty"></i></a>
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
      </div>
    </div>
</section>


<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>