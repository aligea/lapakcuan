<?php /* Smarty version Smarty-3.0.8, created on 2016-04-13 14:09:07
         compiled from "E:\xampp-php5.4\htdocs\lapakcuan\super/modules/menu/edit-menu.tpl" */ ?>
<?php /*%%SmartyHeaderCode:28543570df093ead292-92672886%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '4b57c53779fd1fe091e91e8bf654e37f6533a263' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\lapakcuan\\super/modules/menu/edit-menu.tpl',
      1 => 1451281898,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '28543570df093ead292-92672886',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="page-header">
  <h3>Edit Menu</h3>
</div>

<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/menu/validate">
  <input type="hidden" id="id" name="id" value="<?php echo $_smarty_tpl->getVariable('data')->value['id'];?>
" />
  <div class="row">
    <div class="col-md-6">

      <div class="form-group">
        <label for="parentid" class="col-md-4 control-label">Sub-menu</label>
        <div class="col-md-8">
          <select name="parentid" id="parentid" class="form-control">
            <option value="">--Pilih Submenu</option>
          <?php  $_smarty_tpl->tpl_vars['data_menu'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('dataparentmenu')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['data_menu']->key => $_smarty_tpl->tpl_vars['data_menu']->value){
?>  
            <option  <?php if ($_smarty_tpl->getVariable('data')->value['parent_id']==$_smarty_tpl->tpl_vars['data_menu']->value['id']){?> selected="selected" <?php }?> value="<?php echo $_smarty_tpl->tpl_vars['data_menu']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['data_menu']->value['name'];?>
</option>
          <?php }} ?>
          </select>
        </div>
      </div>
      
      <div class="form-group">
        <label for="name" class="col-md-4 control-label">Nama Menu</label>
        <div class="col-md-8">
          <input type="text" id="name" name="name" value="<?php echo $_smarty_tpl->getVariable('data')->value['name'];?>
" class="form-control validate[required]" />
        </div>
      </div>

      <div class="form-group">
        <label for="url" class="col-md-4 control-label">url</label>
        <div class="col-md-8">
          <input type="text" id="url" name="url" value="<?php echo $_smarty_tpl->getVariable('data')->value['url'];?>
" class="form-control" />
        </div>
      </div>

      <div class="form-group">
        <label for="urutan" class="col-md-4 control-label">Urutan</label>
        <div class="col-md-8">
          <input type="text" id="urutan" name="urutan" value="<?php echo $_smarty_tpl->getVariable('data')->value['urut'];?>
" class="form-control" />
        </div>
      </div>
      
      <div class="form-group">
        <label for="status" class="col-md-4 control-label">Status</label>
        <div class="col-md-8">
          <select name="status" id="status" class="form-control validate[required]">
            <option <?php if ($_smarty_tpl->getVariable('data')->value['status']==1){?> selected="selected" <?php }?> value="1">Aktif</option>
            <option <?php if ($_smarty_tpl->getVariable('data')->value['status']==0){?> selected="selected" <?php }?> value="0">Tidak Aktif</option>
          </select>
        </div>
      </div>
      
    </div>
  </div>
  <div class="row">
    <div class="col-md-12">
      <div class="box-footer" align="right">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn btn-default" onclick="ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/menu', 'Data Menu')" title="View Data"><i class="fa fa-list"></i></button>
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
/menu/query-update',	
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
</script>

