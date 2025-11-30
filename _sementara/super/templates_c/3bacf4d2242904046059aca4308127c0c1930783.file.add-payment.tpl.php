<?php /* Smarty version Smarty-3.0.8, created on 2016-03-11 17:56:16
         compiled from "E:\xampp-php5.4\htdocs\lapakcuan\super/modules/payment/add-payment.tpl" */ ?>
<?php /*%%SmartyHeaderCode:2844256e2a4509337d8-19904113%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '3bacf4d2242904046059aca4308127c0c1930783' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\lapakcuan\\super/modules/payment/add-payment.tpl',
      1 => 1450679018,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '2844256e2a4509337d8-19904113',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="page-header">
  <h3>Add Payment Method</h3>
</div>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/payment/validate">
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
"><?php echo $_smarty_tpl->tpl_vars['obj']->value['text'];?>
</option>
          <?php }} ?>  
          </select>
        </div>
      </div>

       <div class="form-group">
        <label class="col-md-4 control-label" for="nama">Nama</label>
        <div class="col-md-8">
          <input type="text" name="nama" id="nama" placeholder="" class="form-control validate[required]" />
        </div>
      </div>
      
      <div class="form-group">
        <label class="col-md-4 control-label" for="rekening">No.Rekening</label>
        <div class="col-md-8">
          <input type="text" name="rekening" id="rekening" placeholder="" class="form-control validate[required]" />
        </div>
      </div>
      
      <div class="form-group">
        <label class="col-md-4 control-label" for="atas_nama">Atas Nama</label>
        <div class="col-md-8">
          <input type="text" name="atas_nama" id="atas_nama" placeholder="" class="form-control validate[required]" />
        </div>
      </div>

    </div>

    <div class="col-md-6">

      <div class="form-group">
        <label class="col-md-4 control-label" for="logo">Logo</label>
        <div class="col-md-8">
         <div class="input-group">
            <input type="text" class="form-control validate[]" id="logo" placeholder="url gambar" name="logo" onchange="document.getElementById('view-logo').src = this.value;">
            <span class="input-group-btn">
              <a href="javascript:browseImage('logo');" class="btn btn-default" title="browse"><i class="fa fa-folder-open"></i></a>
            </span>
          </div>
          <img id="view-logo" class="img-responsive img-thumbnail thumbnail" style="width:150px;height:120px;" />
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
/payment/query-insert',	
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

