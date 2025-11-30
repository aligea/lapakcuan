<?php /* Smarty version Smarty-3.0.8, created on 2016-03-26 14:10:04
         compiled from "E:\xampp-php5.4\htdocs\lapakcuan\super/modules/rating/edit-rating.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1644956f635ccb14553-81658673%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '05b1da3b62cd875867f79893fec070504454f2ff' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\lapakcuan\\super/modules/rating/edit-rating.tpl',
      1 => 1458976194,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1644956f635ccb14553-81658673',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="page-header">
  <h3>Edit Rating</h3>
</div>

<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/rating/validate">
  <input type="hidden" id="id" name="id" value="<?php echo $_smarty_tpl->getVariable('data')->value['id'];?>
" />
  <div class="row">
    <div class="col-md-6">

      <div class="form-group">
        <label class="col-md-4 control-label" for="produk">Produk</label>
        <div class="col-md-8">

          <div class="input-group">
            <input type="text" value="<?php echo $_smarty_tpl->getVariable('produk')->value['name'];?>
" class="favico form-control validate[required]" id="produk" placeholder="produk" name="produk" disabled>
            <span class="input-group-btn">
              <a onclick="browseProduct()"  class="btn btn-default"><i class="fa fa-folder-open"></i></a>
              <input type="hidden" value="<?php echo $_smarty_tpl->getVariable('data')->value['id_produk'];?>
" id="kodeproduk" name="kodeproduk" />
            </span>
          </div>
        </div>
      </div>


      <div class="form-group">
        <label class="col-md-4 control-label" for="username">Username</label>
        <div class="col-md-8">

          <div class="input-group">
            <input type="text" class="favico form-control validate[required]" value="<?php echo $_smarty_tpl->getVariable('customer')->value['email'];?>
" id="username" placeholder="username" name="username" disabled>
            <span class="input-group-btn">
              <a onclick="browseCustomer()" class="btn btn-default"><i class="fa fa-folder-open"></i></a>
              <input type="hidden" id="kodecustomer" value="<?php echo $_smarty_tpl->getVariable('data')->value['id_user'];?>
" name="kodecustomer" />
            </span>
          </div>
        </div>
      </div>
      

      <div class="form-group">
        <label for="rating" class="col-md-4 control-label">Rating</label>
        <div class="col-md-8 ">
          <select name="rating" id="rating" class="form-control validate[required]">
            <option value="">-Pilih-</option>
            <option value="1" <?php if ($_smarty_tpl->getVariable('data')->value['rating']==1){?> selected <?php }?>>1 Star</option>
            <option value="2" <?php if ($_smarty_tpl->getVariable('data')->value['rating']==2){?> selected <?php }?>>2 Star</option>
            <option value="3" <?php if ($_smarty_tpl->getVariable('data')->value['rating']==3){?> selected <?php }?>>3 Star</option>
            <option value="4" <?php if ($_smarty_tpl->getVariable('data')->value['rating']==4){?> selected <?php }?>>4 Star</option>
            <option value="5" <?php if ($_smarty_tpl->getVariable('data')->value['rating']==5){?> selected <?php }?>>5 Star</option>
          </select>
        </div>
      </div>
      
      <div class="form-group">
        <label for="title" class="col-md-4 control-label">Title</label>
        <div class="col-md-8 ">
          <input type="text" id="title" name="title" value="<?php echo $_smarty_tpl->getVariable('data')->value['title'];?>
" class="form-control validate[]" />
        </div>
      </div>

      <div class="form-group">
        <label for="description" class="col-md-4 control-label">Deskripsi</label>
        <div class="col-md-8 ">
          <textarea name="description" id="description" class="form-control"><?php echo $_smarty_tpl->getVariable('data')->value['description'];?>
</textarea>
        </div>
      </div>
      
    </div>
  </div>
  <div class="row">
    <div class="col-md-12">
      <div class="box-footer" align="right">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn btn-default" onclick="ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/rating', 'Data Rating')" title="View Data"><i class="fa fa-list"></i></button>
      </div>
    </div>
  </div>
</form>

<script>
$(document).ready(function(){
  $("#inputform").validationEngine({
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
  //$('#berat').number(true, 2);
  //$('#disc').number(true, 2);
});

function submitForm(formElm){
  var konfirm = confirm('Yakin simpan data ini?');
  if(!konfirm){
    return false;
  }  
  $.ajax({
    url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/rating/query-update',	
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
		//$(formElm)[0].reset();
	  }else{
	  	toastr["error"](response);
	  }
	}
  });
}
function disableThisForm(formElm){
	var btnsave = $(formElm).find("[type=submit]");
	btnsave.attr('disabled', 'disabled');
	$('#loader-form').show();
}
function activateThisForm(formElm){
	var btnsave = $(formElm).find("[type=submit]");
	btnsave.removeAttr('disabled', 'disabled');
	$('#loader-form').hide();
}

function browseCustomer() {
  var pageURL = '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/customer/browse';
  var title = 'Cetak Order';
  var w = 841;
  var h = 1189;
  var left = (screen.width / 2) - (w / 2);
  var top = (screen.height / 2) - (h / 2);

  browsewindow = window.open(pageURL, title, 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=no, copyhistory=no, width=' + w + ', height=' + h + ', top=' + top + ', left=' + left);
  browsewindow.pilihCustomer = function(idCustomer,usernameCustomer){
    $("#username").val(usernameCustomer);
    $("#kodecustomer").val(idCustomer);
    browsewindow.close();
  };
  browsewindow.focus();
}

function browseProduct() {
  var pageURL = '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product/browse';
  var title = 'Cetak Order';
  var w = 841;
  var h = 1189;
  var left = (screen.width / 2) - (w / 2);
  var top = (screen.height / 2) - (h / 2);
  browsewindow = window.open(pageURL, title, 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=no, copyhistory=no, width=' + w + ', height=' + h + ', top=' + top + ', left=' + left);
  browsewindow.pilihProduct = function(idProduct,productName){
    $("#produk").val(productName);
    $("#kodeproduk").val(idProduct);
    browsewindow.close();
  };
  browsewindow.focus();
}

</script>

