<?php /* Smarty version Smarty-3.0.8, created on 2016-03-15 20:31:35
         compiled from "/home/izywebhost/public_html/demo-lapakcuan/agen-admin/modules/profile/view-profile.tpl" */ ?>
<?php /*%%SmartyHeaderCode:6095145856e80eb7451d34-43966296%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '93137c78063b77f62a7c16df18314c79ae54645e' => 
    array (
      0 => '/home/izywebhost/public_html/demo-lapakcuan/agen-admin/modules/profile/view-profile.tpl',
      1 => 1456617116,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '6095145856e80eb7451d34-43966296',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
   <div class="page-header">
     <h3>EDIT PROFILE</h3>
   </div>

<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/user/validate">
<input type="hidden" id="id" name="id" value="<?php echo $_smarty_tpl->getVariable('data')->value['id'];?>
" />
  <div class="row">
    <div class="col-md-6">
        <div class="form-group">
          <label for="username" class="col-md-4 control-label">Username</label>
          <div class="col-md-8">
            <input type="text" id="username" name="username" class="validate[required] form-control" value="<?php echo $_smarty_tpl->getVariable('data')->value['username'];?>
" disabled="disabled" />
          </div>
        </div>

        <div class="form-group">
          <label for="password" class="col-md-4 control-label">Password</label>
          <div class="col-md-8">
            <input type="password" id="password" name="password" class="validate[required, minSize[6]] form-control" value="<?php echo $_smarty_tpl->getVariable('data')->value['password'];?>
" />
          </div>
        </div>
        
        <div class="form-group">
          <label for="password2" class="col-md-4 control-label">Re-type Password</label>
          <div class="col-md-8">
            <input type="password" id="password2" name="password2" class="validate[required, equals[password]] form-control" value="<?php echo $_smarty_tpl->getVariable('data')->value['password'];?>
" />
          </div>
        </div>

        <div class="form-group">
          <label for="nama" class="col-md-4 control-label">Nama</label>
          <div class="col-md-8">
            <input type="text" id="nama" name="nama" class="validate[] form-control" value="<?php echo $_smarty_tpl->getVariable('data')->value['nama'];?>
" />
          </div>
        </div>
        
        <div class="form-group">
          <label for="telp" class="col-md-4 control-label">Telp</label>
          <div class="col-md-8">
            <input type="text" id="telp" name="telp" class="validate[] form-control" value="<?php echo $_smarty_tpl->getVariable('data')->value['telp'];?>
" />
          </div>
        </div>

        <div class="form-group">
          <label for="nama" class="col-md-4 control-label">Alamat</label>
          <div class="col-md-8">
            <textarea class="form-control" id="alamat" name="alamat"><?php echo $_smarty_tpl->getVariable('data')->value['alamat'];?>
</textarea>
          </div>
        </div>
        <div class="form-group">
          <label for="nama" class="col-md-4 control-label">Deskripsi usaha</label>
          <div class="col-md-8">
            <textarea class="form-control" id="deskripsi" name="deskripsi"><?php echo $_smarty_tpl->getVariable('data')->value['deskripsi'];?>
</textarea>
            <span class="help-block">Max. 200 karakter</span>
          </div>
        </div>
    </div>
    <div class="col-md-6">
    
        <div class="form-group">
          <label for="nama" class="col-md-4 control-label">Logo Perusahaan</label>
          <div class="col-md-8">
            <input type="file" id="myfile" class="file" name="myfile" accept=".jpg,.png" >
            <input type="hidden" id="gambar" name="gambar" value="<?php echo Helper::fix_url($_smarty_tpl->getVariable('data')->value['gambar']);?>
" />
            <div class="preview_wrapper" id="preview_wrapper-1">
            	<button type="button" class="btn btn-danger btn-xs pull-right" onclick="showUploader()"><i class="fa fa-close"></i> Ganti</button>
            	<img src="<?php echo Helper::fix_url($_smarty_tpl->getVariable('data')->value['gambar']);?>
" class="img-responsive">
            </div>
          </div>
        </div>
        <div class="form-group">
          <label for="nama" class="col-md-4 control-label">Nama Bank</label>
          <div class="col-md-8">
            <select name="bankmaster_id" id="bankmaster_id" class="validate[required] form-control">
            	<option value="">--Pilih bank--</option>
              <?php  $_smarty_tpl->tpl_vars['bank'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('masterbank')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['bank']->key => $_smarty_tpl->tpl_vars['bank']->value){
?>    	
                <option value="<?php echo $_smarty_tpl->tpl_vars['bank']->value['id'];?>
" <?php if ($_smarty_tpl->tpl_vars['bank']->value['id']==$_smarty_tpl->getVariable('data')->value['bankmaster_id']){?> selected="selected" <?php }?>><?php echo strtoupper($_smarty_tpl->tpl_vars['bank']->value['nama']);?>
</option>
              <?php }} ?>  
            </select>
          </div>
        </div>
        <div class="form-group">
          <label for="nama" class="col-md-4 control-label">Nama di rekening</label>
          <div class="col-md-8">
            <input type="text" id="text" class="validare[required] form-control" name="nama_rekening" id="nama_rekening" value="<?php echo $_smarty_tpl->getVariable('data')->value['nama_rekening'];?>
" />
          </div>
        </div>
        <div class="form-group">
          <label for="nama" class="col-md-4 control-label">No. rekening</label>
          <div class="col-md-8">
            <input type="text" id="text" class="validare[required] form-control" name="no_rekening" id="no_rekening" value="<?php echo $_smarty_tpl->getVariable('data')->value['no_rekening'];?>
" />
          </div>
        </div>
    
    
      <div class="box-footer">
          <button type="submit" class="btn btn-primary pull-right" name="btnSubmit">Simpan</button>
          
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
  $('#myfile').change(handleFileSelect);
  $('#myfile').hide();
});
function showUploader(){
	$('#myfile').show();
	$('#preview_wrapper-1').hide();
}
function handleFileSelect(event) {
  var selectedFile = event.target.files[0];
  var formElm = $('#inputform');

  if(selectedFile.type != 'image/jpeg' && selectedFile.type != 'image/png'){
  	$('#inputform')[0].reset();
    alert('File harus berektensi gambar .jpg atau .png');
	return false;
  }
  	var showImage = function(image){
		$('#myfile').hide();
		$('#preview_wrapper-1').show();
		$('#preview_wrapper-1 img').remove();
		$('#gambar').val(image);
		$('#preview_wrapper-1').append('<img src="'+image+'" class="img-responsive">');
	}
	var formData = new FormData();
	formData.append("file", selectedFile);
	
	$.ajax({
	  url: "<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/uploadimage",
	  type: "POST",
	  data: formData,
	  processData: false,  // tell jQuery not to process the data
	  contentType: false,   // tell jQuery not to set contentType
	  beforeSend : function(){
	    disableThisForm(formElm);
	  },
	  complete: function(){
	    activateThisForm(formElm);
	  },
	  success: function(response){
	  	var result = $.parseJSON(response);
		if(result.status == 'OK'){
		  showImage(result.response);
		}else{
		  toastr["error"](result.response);
		}
	  }
	});
}

function submitForm(formElm){
  var konfirm = confirm('Yakin simpan data ini?');
  if(!konfirm){
    return false;
  }  
  $.ajax({
    url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/profile/query-update',	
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

