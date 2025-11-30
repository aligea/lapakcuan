<?php /* Smarty version Smarty-3.0.8, created on 2016-04-01 19:07:11
         compiled from "E:\xampp-php5.4\htdocs\lapakcuan\super/modules/courier/add-courier.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1743756fe646fa4bfd2-61007585%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'bafb16e14dc26e3ac640c9595dc5cb6164ac0500' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\lapakcuan\\super/modules/courier/add-courier.tpl',
      1 => 1450679120,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1743756fe646fa4bfd2-61007585',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="page-header">
  <h3>Add Courier</h3>
</div>

<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/courier/validate">
  <div class="row">
    <div class="col-md-6">

      <div class="form-group">
        <label class="col-md-4 control-label" for="nama">Nama</label>
        <div class="col-md-8">
          <input type="text" name="nama" id="nama" class="form-control" placeholder="" class="validate[required]" />
        </div>
      </div>
      
      <div class="form-group">
        <label class="col-md-4 control-label" for="status">Status</label>
        <div class="col-md-8">
          <select name="status" class="form-control" id="status">
            <option value="Y">Aktif</option>
            <option value="N">Nonaktif</option>            
          </select>
        </div>
      </div>

      <div class="form-group">
        <label class="col-md-4 control-label" for="keterangan">Keterangan</label>
        <div class="col-md-8">
          <textarea name="keterangan" class="form-control" id="keterangan" class=""></textarea>
        </div>
      </div>

    </div>
  </div>
  <div class="row">
    <div class="col-md-12">
      <div class="box-footer" align="right">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn btn-default" onclick="ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/courier', 'Data kurir')" title="View Data"><i class="fa fa-list"></i></button>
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
});

function submitForm(formElm){
  var konfirm = confirm('Yakin simpan data ini?');
  if(!konfirm){
    return false;
  }  
  $.ajax({
    url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/courier/query-insert',	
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

