<?php /* Smarty version Smarty-3.0.8, created on 2016-04-15 14:38:26
         compiled from "E:\xampp-php5.4\htdocs\lapakcuan\super/modules/payment/edit-payment.tpl" */ ?>
<?php /*%%SmartyHeaderCode:3008757109a72d31327-60143549%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'f99a5bb169783425a6e73e248d917d15b0232564' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\lapakcuan\\super/modules/payment/edit-payment.tpl',
      1 => 1450678988,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '3008757109a72d31327-60143549',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="page-header">
  <h3>Edit Payment Method</h3>
</div>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/payment/validate">
<input type="hidden" id="id" name="id" value="<?php echo $_smarty_tpl->getVariable('data')->value['id'];?>
" />
  <div class="row">
    <div class="col-md-6">

      <div class="form-group">
        <label class="col-md-4 control-label" for="jenis">Pilih Jenis</label>
        <div class="col-md-8">
          <select id="jenis" name="jenis" class="form-control">
          <?php  $_smarty_tpl->tpl_vars['obj'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datajenis')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['obj']->key => $_smarty_tpl->tpl_vars['obj']->value){
?>
            <option value="<?php echo $_smarty_tpl->tpl_vars['obj']->value['value'];?>
" <?php if ($_smarty_tpl->tpl_vars['obj']->value['value']==$_smarty_tpl->getVariable('data')->value['jenis']){?> selected="selected" <?php }?>><?php echo $_smarty_tpl->tpl_vars['obj']->value['text'];?>
</option>
          <?php }} ?>  
          </select>
        </div>
      </div>

       <div class="form-group">
        <label class="col-md-4 control-label" for="nama">Nama</label>
        <div class="col-md-8">
          <input type="text" name="nama" id="nama" placeholder=""  value="<?php echo $_smarty_tpl->getVariable('data')->value['nama'];?>
" class="form-control validate[required]" />
        </div>
      </div>
      
      <div class="form-group">
        <label class="col-md-4 control-label" for="rekening">No.Rekening</label>
        <div class="col-md-8">
          <input type="text" name="rekening" id="rekening" placeholder="" value="<?php echo $_smarty_tpl->getVariable('data')->value['rekening'];?>
" class="form-control validate[required]" />
        </div>
      </div>
      
      <div class="form-group">
        <label class="col-md-4 control-label" for="atas_nama">Atas Nama</label>
        <div class="col-md-8">
          <input type="text" name="atas_nama" id="atas_nama" placeholder="" value="<?php echo $_smarty_tpl->getVariable('data')->value['atas_nama'];?>
" class="form-control validate[required]" />
        </div>
      </div>

    </div>

    <div class="col-md-6">

      <div class="form-group">
        <label class="col-md-4 control-label" for="logo">Logo</label>
        <div class="col-md-8">
         <div class="input-group">
            <input type="text" class="form-control validate[]" id="logo" value="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('data')->value['logo']);?>
" placeholder="url gambar" name="logo" onchange="document.getElementById('view-logo').src = this.value;">
            <span class="input-group-btn">
              <a href="javascript:browseImage('logo');" class="btn btn-default" title="browse"><i class="fa fa-folder-open"></i></a>
            </span>
          </div>
          <img id="view-logo" class="img-responsive img-thumbnail thumbnail" style="width:150px;height:120px;" src="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('data')->value['logo']);?>
" />
        </div>
      </div>

    </div>

    <div class="row">
      <div class="col-md-12">
        <div class="box-footer" align="right">
            <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
            <button type="button" class="btn btn-default" onclick="ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/payment', 'Data Payment')" title="View Data"><i class="fa fa-list"></i></button>
        </div>
      </div>
    </div>

  </div>
</form>


<!-- ===================================== -->
<!-- <form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/payment/validate">
<input type="hidden" id="id" name="id" value="<?php echo $_smarty_tpl->getVariable('data')->value['id'];?>
" />
  <fieldset class="well">
  <p class="f_legend">Edit Payment Methode</p>
  <div class="row-fluid">
    <div class="span6">
    
      <div class="control-group">
        <label class="control-label" for="jenis">Pilih Jenis</label>
        <div class="controls">
          <select id="jenis" name="jenis">
          <?php  $_smarty_tpl->tpl_vars['obj'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datajenis')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['obj']->key => $_smarty_tpl->tpl_vars['obj']->value){
?>
            <option value="<?php echo $_smarty_tpl->tpl_vars['obj']->value['value'];?>
" <?php if ($_smarty_tpl->tpl_vars['obj']->value['value']==$_smarty_tpl->getVariable('data')->value['jenis']){?> selected="selected" <?php }?>><?php echo $_smarty_tpl->tpl_vars['obj']->value['text'];?>
</option>
          <?php }} ?>  
          </select>
        </div>
      </div>
      
      <div class="control-group">
        <label class="control-label" for="nama">Nama</label>
        <div class="controls">
          <input type="text" name="nama" id="nama" placeholder="" class="validate[required]" value="<?php echo $_smarty_tpl->getVariable('data')->value['nama'];?>
" />
        </div>
      </div>
      
      <div class="control-group">
        <label class="control-label" for="rekening">No.Rekening</label>
        <div class="controls">
          <input type="text" name="rekening" id="rekening" placeholder="" class="validate[required]" value="<?php echo $_smarty_tpl->getVariable('data')->value['rekening'];?>
" />
        </div>
      </div>
      
      <div class="control-group">
        <label class="control-label" for="atas_nama">Atas Nama</label>
        <div class="controls">
          <input type="text" name="atas_nama" id="atas_nama" placeholder="" class="validate[required]" value="<?php echo $_smarty_tpl->getVariable('data')->value['atas_nama'];?>
" />
        </div>
      </div>

    </div>
    
    
    <div class="span6">
      <div class="control-group">
        <label class="control-label" for="logo">Logo</label>
        <div class="controls">
          <input type="text" class="form-control validate[]" id="logo" placeholder="url gambar" name="logo" onchange="document.getElementById('view-logo').src = this.value;" value="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('data')->value['logo']);?>
">
          <a class="btn btn-small" href="javascript:browseImage('logo')" title="Browse Image"><i class="splashy-image_cultured"></i></a>
          <img id="view-logo" class="img-responsive img-thumbnail thumbnail" style="width:150px;height:120px;" src="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('data')->value['logo']);?>
" />
        </div>
      </div>
      
      <div class="control-group">
        <div class="controls">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn" onclick="ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/payment', 'Data Payment Methode')" title="View Data"><i class="splashy-view_list"></i></button>
          <span id="loader-form" style="display:none;">Loading, please wait...</span>
        </div>
      </div>
    </div>
  </div>
  
  
  </fieldset>
</form> -->
<script>
function browseImage(field_id){
	var url = "<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/responsive_filemanager/filemanager/dialog.php?type=1&popup=1&field_id=" + field_id;
	var browseWindow = window.open(url, 'Browse Gambar','toolbar=0,scrollbars=1,location=0,statusbar=0,menubar=0,resizable=0,width=900,height=500');
	browseWindow.focus();
}
</script>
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
});

function submitForm(formElm){
  var konfirm = confirm('Yakin simpan data ini?');
  if(!konfirm){
    return false;
  }  
  $.ajax({
    url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/payment/query-update',	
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

