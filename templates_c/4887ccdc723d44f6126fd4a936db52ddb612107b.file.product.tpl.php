<?php /* Smarty version Smarty-3.0.8, created on 2016-04-15 12:57:46
         compiled from "E:\xampp-php5.4\htdocs\lapakcuan/templates/lapakcuan-responsive/product.tpl" */ ?>
<?php /*%%SmartyHeaderCode:25687571082dac325f5-32288574%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '4887ccdc723d44f6126fd4a936db52ddb612107b' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\lapakcuan/templates/lapakcuan-responsive/product.tpl',
      1 => 1460699863,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '25687571082dac325f5-32288574',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>

<section class="container" id="maincontent">
	<div class="page-header">
    	<h3><?php echo $_smarty_tpl->getVariable('product')->value['name'];?>
</h3>
    </div>
           <div class="breadcrumbs">
           <ol class="breadcrumb">
              <!--<li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
">Home</a></li>-->
              <li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product-list">Products</a></li>
              <li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product-list/<?php echo $_smarty_tpl->getVariable('product')->value['category_alias'];?>
"><?php echo $_smarty_tpl->getVariable('product')->value['category_name'];?>
</a></li>
              <li class="active"><?php echo $_smarty_tpl->getVariable('product')->value['name'];?>
</li>
          </ol>
       	  </div>

    <div class="" align="justify">
    	<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/jcarousel/jquery.jcarousel.min.js"></script>
<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/jcarousel/jcarousel.responsive.js"></script>
<link type="text/css" rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/jcarousel/jcarousel.responsive.css" />

  <!-- Add fancyBox -->
  <link rel="stylesheet" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/fancyapps-fancyBox-18d1712/source/jquery.fancybox.css?v=2.1.5" type="text/css" media="screen" />
  <script type="text/javascript" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/fancyapps-fancyBox-18d1712/source/jquery.fancybox.pack.js?v=2.1.5"></script> 
  
  <!-- validation engine -->
  <script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/validation/js/jquery.validationEngine.js"></script>
  <script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/validation/js/languages/jquery.validationEngine-en.js"></script>
  <link rel="stylesheet" type="text/css" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/validation/css/validationEngine.jquery.css">


  <script>
$(document).ready(function() {
	$(".fancybox").fancybox({
		padding : 0
	});
});
</script> 
<script>
$(document).ready(function(){
  $('.swapToPreview').click(function(){
	  var thumb = $(this).attr('thumb');
	  var original = $(this).attr('original');
	  
	  var thumb2 = $('#preview-image').attr('thumb');
	  var original2 = $('#preview-image').attr('original');
	 
	 $(this).attr('thumb', thumb2);
	 $(this).attr('src', thumb2); 
	 $(this).attr('original', original2); 
	 
	 $('#preview-image').attr('thumb', thumb);
	 $('#preview-image').attr('src', original); 
	 $('#preview-image').attr('original', original); 
	 
	 $('#preview-image').parent().attr('href', original);
  });

    var text_max = 99;
    $('#textarea_deskripsi').html(text_max + ' characters remaining');
    $('#deskripsi').keyup(function() {
        var text_length = $('#deskripsi').val().length;
        var text_remaining = text_max - text_length;
        // $('#textarea_deskripsi').html(text_remaining + ' characters remaining');
    });

  $("#frmrating").validationEngine({
    ajaxFormValidation : true,
  onBeforeAjaxFormValidation : function(formElm){
    disableThisForm(formElm);
  },
  onAjaxFormComplete : function(status, form, json, options){
    activateThisForm(form);
    if(status === true){
      submitForm(form);
    }
  }
  });

  function submitForm(formElm){
    var konfirm = confirm('Yakin simpan data ini?');
    if(!konfirm){
      return false;
    }
    $.ajax({
      url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/rating/add', 
      type:'POST',
      data : $(formElm).serialize(),
    beforeSend : function(){
      disableThisForm(formElm);
    },
    complete : function(){
      activateThisForm(formElm);
    },
    error : function(response){
      toastr["error"](response.statusText);
    },
    success: function(response){
      var result = $.trim(response);
      if(result == 'berhasil'){
        toastr["success"]("Berhasil disimpan.");
        $(formElm)[0].reset();
        $('#sectiom-rating').hide();
      }else{
        toastr["error"](response);
      }
    }
    });
  }

});
</script>      

       <div class="row">
         <div class="col-md-6">
           <?php $_smarty_tpl->tpl_vars['fakefile_url'] = new Smarty_variable(Helper::create_fake_filename($_smarty_tpl->getVariable('product')->value['images']), null, null);?>
           <a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/img/<?php echo $_smarty_tpl->getVariable('fakefile_url')->value;?>
" class="fancybox"  title="<?php echo $_smarty_tpl->getVariable('product')->value['name'];?>
">
         	<img id="preview-image" class="img-responsive img-thumbnail" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/img/<?php echo $_smarty_tpl->getVariable('fakefile_url')->value;?>
" thumb="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/img/resize?file=<?php echo $_smarty_tpl->getVariable('fakefile_url')->value;?>
&w=<?php echo $_smarty_tpl->getVariable('allsettings')->value['image_product_width'];?>
&h=<?php echo $_smarty_tpl->getVariable('allsettings')->value['image_product_height'];?>
" original="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/img/<?php echo $_smarty_tpl->getVariable('fakefile_url')->value;?>
" />
           </a>
         </div>
         <div class="col-md-6">
            <div class="product-information">
            <?php if (!empty($_smarty_tpl->getVariable('product',null,true,false)->value['merek'])){?>
              <h5>Merek : <?php echo $_smarty_tpl->getVariable('product')->value['merek'];?>
</h5>
            <?php }?>
            
            <h5>Stok tersedia (<?php echo $_smarty_tpl->getVariable('product')->value['qty'];?>
)</h5>
            
            <div class="row">
            <?php if (!empty($_smarty_tpl->getVariable('atribut',null,true,false)->value)||!empty($_smarty_tpl->getVariable('atribut2',null,true,false)->value)){?>
              <div class="col-md-6">
                <?php if (!empty($_smarty_tpl->getVariable('atribut',null,true,false)->value)){?>
                <div class="control-group inline">
                  <label for="value_atribut" class="control-label"><?php echo strtoupper($_smarty_tpl->getVariable('atribut')->value['name']);?>
</label>
                  <div class="controls">
                    <input type="hidden" name="nama_atribut" id="nama_atribut" value="<?php echo $_smarty_tpl->getVariable('atribut')->value['name'];?>
" />
                    <select name="value_atribut" class="form-control" id="value_atribut">
                    <?php  $_smarty_tpl->tpl_vars['atr'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('atribut')->value['data']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['atr']->key => $_smarty_tpl->tpl_vars['atr']->value){
?>
                        <option value="<?php echo ($_smarty_tpl->tpl_vars['atr']->value);?>
"><?php echo strtoupper($_smarty_tpl->tpl_vars['atr']->value);?>
</option>
                    <?php }} ?>
                    </select>
                  </div>
                </div>
                <?php }?>
			  </div>
              <div class="col-md-6">
                <?php if (!empty($_smarty_tpl->getVariable('atribut',null,true,false)->value)){?>
                <div class="control-group inline">
                  <label for="value_atribut2" class="control-label"><?php echo strtoupper($_smarty_tpl->getVariable('atribut2')->value['name']);?>
</label>
                  <div class="controls">
                    <input type="hidden" name="nama_atribut2" id="nama_atribut2" value="<?php echo $_smarty_tpl->getVariable('atribut2')->value['name'];?>
" />
                    <select name="value_atribut2" class="form-control" id="value_atribut2">
                    <?php  $_smarty_tpl->tpl_vars['atr'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('atribut2')->value['data']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['atr']->key => $_smarty_tpl->tpl_vars['atr']->value){
?>
                        <option value="<?php echo ($_smarty_tpl->tpl_vars['atr']->value);?>
"><?php echo strtoupper($_smarty_tpl->tpl_vars['atr']->value);?>
</option>
                    <?php }} ?>
                    </select>
                  </div>
                </div>
                <?php }?>
              </div>
            <?php }?>
            </div>
            
            <div class="">
        <h4 class="price">
          <?php if ($_smarty_tpl->getVariable('product')->value['spesial']>0){?>
            <del>Rp. <?php echo number_format($_smarty_tpl->getVariable('product')->value['price']);?>
</del>
            <ins>Rp. <?php echo number_format($_smarty_tpl->getVariable('product')->value['spesial']);?>
</ins>
          <?php }else{ ?>
            Rp. <?php echo number_format($_smarty_tpl->getVariable('product')->value['price']);?>
  
          <?php }?>
        </h4>
          
              <div class="form-group">
            <button onClick="addItemToCart(<?php echo $_smarty_tpl->getVariable('product')->value['id'];?>
)" class="btn btn-default cart" type="button"> <i class="glyphicon glyphicon-shopping-cart"></i> Tambahkan ke keranjang </button>
            <?php if ($_smarty_tpl->getVariable('login_customer')->value['is_login']){?>
                <a href="javascript:wishlist(<?php echo $_smarty_tpl->getVariable('product')->value['id'];?>
)" onclick="" id="wishlist_btn"  class="btn <?php if ($_smarty_tpl->getVariable('product')->value['wishlist']>0){?>btn-danger<?php }else{ ?>btn-default<?php }?> btn-circle btn-wishlist" title=""><i class="glyphicon glyphicon-heart-empty"></i></a>
            <?php }?>
            
            <span class="rating">
              <?php $_smarty_tpl->tpl_vars['counter'] = new Smarty_Variable;$_smarty_tpl->tpl_vars['counter']->step = 1;$_smarty_tpl->tpl_vars['counter']->total = (int)ceil(($_smarty_tpl->tpl_vars['counter']->step > 0 ? 5+1 - (1) : 1-(5)+1)/abs($_smarty_tpl->tpl_vars['counter']->step));
if ($_smarty_tpl->tpl_vars['counter']->total > 0){
for ($_smarty_tpl->tpl_vars['counter']->value = 1, $_smarty_tpl->tpl_vars['counter']->iteration = 1;$_smarty_tpl->tpl_vars['counter']->iteration <= $_smarty_tpl->tpl_vars['counter']->total;$_smarty_tpl->tpl_vars['counter']->value += $_smarty_tpl->tpl_vars['counter']->step, $_smarty_tpl->tpl_vars['counter']->iteration++){
$_smarty_tpl->tpl_vars['counter']->first = $_smarty_tpl->tpl_vars['counter']->iteration == 1;$_smarty_tpl->tpl_vars['counter']->last = $_smarty_tpl->tpl_vars['counter']->iteration == $_smarty_tpl->tpl_vars['counter']->total;?>
                <i class="glyphicon glyphicon-star <?php if ($_smarty_tpl->tpl_vars['counter']->value<=$_smarty_tpl->getVariable('product')->value['rating_hasil']){?> rated <?php }?>"></i>
              <?php }} ?>
            </span>

              </div>
            
            </div>

            <div class="">
              <?php if (!empty($_smarty_tpl->getVariable('datatag',null,true,false)->value)){?>tag :<?php }?>
              <?php  $_smarty_tpl->tpl_vars['tag'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datatag')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['tag']->key => $_smarty_tpl->tpl_vars['tag']->value){
?>
                <a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product-list/tag/<?php echo $_smarty_tpl->tpl_vars['tag']->value;?>
">#<?php echo $_smarty_tpl->tpl_vars['tag']->value;?>

                </a>
              <?php }} ?>
            </div>
            
            </div>
         
         
          <?php $_smarty_tpl->tpl_vars['add_images'] = new Smarty_variable(json_decode($_smarty_tpl->getVariable('product')->value['images_additional'],true), null, null);?>
          <?php $_smarty_tpl->tpl_vars['jumlah_add_img'] = new Smarty_variable(count($_smarty_tpl->getVariable('add_images')->value), null, null);?>
          <?php if ($_smarty_tpl->getVariable('allsettings')->value['setadd']==1&&$_smarty_tpl->getVariable('jumlah_add_img')->value>0){?>
            <div class="jcarousel-wrapper">
                <div class="jcarousel">
                    <ul>
                      <?php  $_smarty_tpl->tpl_vars['image'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('add_images')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['image']->key => $_smarty_tpl->tpl_vars['image']->value){
?>
						<li>
                        	<a href="javascript:;">
                            	<?php $_smarty_tpl->tpl_vars['fakefile_url'] = new Smarty_variable(Helper::create_fake_filename($_smarty_tpl->tpl_vars['image']->value), null, null);?>
                            	<img  class="img-thumbnail swapToPreview" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/img/<?php echo $_smarty_tpl->getVariable('fakefile_url')->value;?>
" thumb="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/img/resize?file=<?php echo $_smarty_tpl->getVariable('fakefile_url')->value;?>
&w=<?php echo $_smarty_tpl->getVariable('allsettings')->value['image_product_width'];?>
&h=<?php echo $_smarty_tpl->getVariable('allsettings')->value['image_product_height'];?>
" original="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/img/<?php echo $_smarty_tpl->getVariable('fakefile_url')->value;?>
" />
                            </a>
                        </li>
                      <?php }} ?>
                    </ul>
                </div>

                <a href="#" class="jcarousel-control-prev">&lsaquo;</a>
                <a href="#" class="jcarousel-control-next">&rsaquo;</a>
            </div>
          <?php }?>
          
          	<?php if ($_smarty_tpl->getVariable('product')->value['agen_id']>0){?>
         		<div class="">
                	<div class="">Disediakan oleh : </div>
                	<h4><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/toko-agen/<?php echo $_smarty_tpl->getVariable('product')->value['agen_info']['id'];?>
"><?php echo $_smarty_tpl->getVariable('product')->value['agen_info']['nama'];?>
</a></h4>
                </div>
            <?php }?>
         </div>
       </div>
    
      <div class="row">
        <div class="col-xs-12" align="justify" >
          <?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurl')->value,$_smarty_tpl->getVariable('product')->value['description']);?>

        </div>
      </div>


      <?php if (($_smarty_tpl->getVariable('product')->value['rating']&&$_smarty_tpl->getVariable('login_customer')->value['is_login'])){?> <!-- kalau nilainya true berati bisa membuat rating -->
      <div class="row" id="sectiom-rating">
       <form role="form" id="frmrating" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/rating/validate" method="POST">
       	  <div class="row">
         <input type="hidden" name="id_produk" value="<?php echo $_smarty_tpl->getVariable('product')->value['id'];?>
">
            <div class="col-md-4 col-xs-4">
                <div class="form-group">
                  <label for="rating">Rating</label>
                  <select name="rating" id="rating" class="validate[required] form-control">
                    <option value="">-Pilih rating-</option>
                    <option value="1">1 Star</option>
                    <option value="2">2 Star</option>
                    <option value="3">3 Star</option>
                    <option value="4">4 Star</option>
                    <option value="5">5 Star</option>
                  </select>
                </div>
            </div>
            
            <div class="col-md-4 col-xs-4">
                <div class="form-group">
                  <label for="judul">Judul</label>
                  <input class="validate[required] form-control" name="judul" id="judul">
                </div>
            </div>
            
            <div class="col-md-4 col-xs-4">
                <div class="form-group">
                  <label for="deskripsi">Deskripsi</label>
                  <input class="form-control" name="deskripsi" id="deskripsi">
                  <!-- <div id="textarea_deskripsi"></div> -->
                </div>
            </div>

           </div>

           <div class="row">
         		
            <div class="col-md-12" align="right">
            	<button class="btn btn-default">Kirim</button>
            </div>

           </div>

       </form>
      </div>
      <?php }?>

      <!-- bagian komentar yang pernah di post -->
      <section class="container" id="maincontent">
        <h3>Rating Produk</h3>
        <?php if (count($_smarty_tpl->getVariable('ratingproduct')->value)==0){?><p>Tidak ada rating pada produk ini</p> <?php }?>
        <!-- tempat semua ratingan , ada 5 rating terakhir yang ditampilkan -->
        <?php  $_smarty_tpl->tpl_vars['rating'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('ratingproduct')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['rating']->key => $_smarty_tpl->tpl_vars['rating']->value){
?>
          <div class="col-md-12">
            <h4><?php echo $_smarty_tpl->tpl_vars['rating']->value['nama'];?>
</h4>
            <span class="rating">
              <?php $_smarty_tpl->tpl_vars['counter'] = new Smarty_Variable;$_smarty_tpl->tpl_vars['counter']->step = 1;$_smarty_tpl->tpl_vars['counter']->total = (int)ceil(($_smarty_tpl->tpl_vars['counter']->step > 0 ? 5+1 - (1) : 1-(5)+1)/abs($_smarty_tpl->tpl_vars['counter']->step));
if ($_smarty_tpl->tpl_vars['counter']->total > 0){
for ($_smarty_tpl->tpl_vars['counter']->value = 1, $_smarty_tpl->tpl_vars['counter']->iteration = 1;$_smarty_tpl->tpl_vars['counter']->iteration <= $_smarty_tpl->tpl_vars['counter']->total;$_smarty_tpl->tpl_vars['counter']->value += $_smarty_tpl->tpl_vars['counter']->step, $_smarty_tpl->tpl_vars['counter']->iteration++){
$_smarty_tpl->tpl_vars['counter']->first = $_smarty_tpl->tpl_vars['counter']->iteration == 1;$_smarty_tpl->tpl_vars['counter']->last = $_smarty_tpl->tpl_vars['counter']->iteration == $_smarty_tpl->tpl_vars['counter']->total;?>
                <i class="glyphicon glyphicon-star <?php if ($_smarty_tpl->tpl_vars['counter']->value<=$_smarty_tpl->tpl_vars['rating']->value['rating']){?> rated <?php }?>"></i>
              <?php }} ?>
              on <?php echo $_smarty_tpl->tpl_vars['rating']->value['tanggal'];?>

            </span>
            <p><strong><?php echo $_smarty_tpl->tpl_vars['rating']->value['title'];?>
</strong></p>
            <p><?php echo $_smarty_tpl->tpl_vars['rating']->value['description'];?>
</p>
          </div>
        <?php }} ?>
      </section>

    </div>
</section>

  <script type="text/javascript">

  function wishlist(product_id){
    $.ajax({
      url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/customer/wishlist/set/'+product_id, 
      type:'GET',
    success: function(response){
      var result = $.trim(response);
      if(result == 'wish'){
        toastr["success"]("add to wishlist.");
        $("#wishlist_btn").attr('class', 'btn btn-danger btn-circle btn-wishlist');
      }else{
        toastr["success"]("remove from wishlist.");
        $("#wishlist_btn").attr('class', 'btn btn-default btn-circle btn-wishlist');
      }
    }
    });
  }
  </script>

<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>