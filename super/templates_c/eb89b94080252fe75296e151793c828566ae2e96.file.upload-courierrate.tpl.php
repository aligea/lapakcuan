<?php /* Smarty version Smarty-3.0.8, created on 2016-04-01 19:07:30
         compiled from "E:\xampp-php5.4\htdocs\lapakcuan\super/modules/courierrate/upload-courierrate.tpl" */ ?>
<?php /*%%SmartyHeaderCode:168256fe6482ba5424-81027457%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'eb89b94080252fe75296e151793c828566ae2e96' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\lapakcuan\\super/modules/courierrate/upload-courierrate.tpl',
      1 => 1450418228,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '168256fe6482ba5424-81027457',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="page-header">
  <h3>Upload data tarif</h3>
</div>

<form class="form-horizontal" id="inputform" name="inputform" method="post" action="javascript:submitForm($('#inputform'))" enctype="multipart/form-data">
  <div class="row">
    <div class="col-md-6">

      <div class="form-group">
        <label class="col-md-4 control-label" for="idKurir">Pilih Kurir</label>
        <div class="col-md-8">
          <select id="idKurir" name="idKurir" class="form-control">
          <?php  $_smarty_tpl->tpl_vars['kurir'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datakurir')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['kurir']->key => $_smarty_tpl->tpl_vars['kurir']->value){
?>
            <option value="<?php echo $_smarty_tpl->tpl_vars['kurir']->value['id'];?>
" <?php if ($_smarty_tpl->tpl_vars['kurir']->value['id']==$_smarty_tpl->getVariable('data')->value['idkurir']){?> selected="selected" <?php }?>><?php echo $_smarty_tpl->tpl_vars['kurir']->value['nama'];?>
</option>
          <?php }} ?>  
          </select>
        </div>
      </div>
      
      <div class="form-group">
        <label class="col-md-4 control-label" for="nama">Pilih file</label>
        <div class="col-md-8">
          <input type="file" id="myfile" class="file" name="myfile" accept=".xls,.csv" >
        </div>
      </div>

    </div>
    <div class="col-md-6">
      <p>
        Instruksi : 
        <ul>
          <li>Dowload contoh file <a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/uploads/temp-tarif.xls">disini</a>.</li>
        </ul>
      </p>
    </div>
   </div>

   <div class="row">
    <div class="col-md-12">
      <div class="box-footer" align="right">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn btn-default" onclick="ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/courierrate', 'Data kurir')" title="View Data"><i class="fa fa-list"></i></button>
      </div>
    </div>
  </div>

</form>

<div class="row">
<div class="col-md-12">
<table id="table-data" class="table table-responsive table-bordered table-striped">
  <thead>
  	<tr>
    	<th width="1">No.</th>
        <th>Provinsi/Kota</th>
        <th>Daerah</th>
        <th>Harga</th>
    </tr>
  </thead>
  <tbody>
  </tbody>
  <tfoot>
  </tfoot>
</table>
</div>
</div>



<link rel="stylesheet" type="text/css" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/plugins/DataTables-1.10.7/media/css/jquery.dataTables.min.css">
<script type="text/javascript" charset="utf8" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/assets/plugins/DataTables-1.10.7/media/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function(){
		$('#table-data').dataTable({
			'destroy' : true,
			'data' : {}
		});

	$('#myfile').change(handleFileSelect);
});

function handleFileSelect(event) {
  var selectedFile = event.target.files[0];
  //console.log(selectedFile);
  if(selectedFile.type != 'application/vnd.ms-excel'){
  	$('#inputform')[0].reset();
    alert('File harus ber ekstensi .xls (Ms.Excel 97-2003)');
	return false;
  }
  
	var formData = new FormData();
	formData.append("myfile", selectedFile);
	
	$.ajax({
	  url: "<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/courierrate/query-upload",
	  type: "POST",
	  data: formData,
	  processData: false,  // tell jQuery not to process the data
	  contentType: false,   // tell jQuery not to set contentType
	  beforeSend : function(){
	    $('#loader-upload').show();
	  },
	  complete: function(){
	    $('#loader-upload').hide();
	  },
	  success: function(response){
	  	var result = $.trim(response);
		if(result == 'berhasil'){
		  showUploadedFile();
		}else{
		  toastr["error"](response);
		}
	  }
	});
}
function showUploadedFile(){
  $.ajax({
    url: "<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/courierrate/uploadedfile",
	type: "GET",
	beforeSend: function(){
	  $('#loader-form').show();
	},
	complete: function(){
	  $('#loader-form').hide();
	},
	error: function(){
	  toastr["error"]('Error when loading data.');
	},
	success: function(response){
	  var result = JSON.parse(response);
	  var objects = [];
	  for (index in result){
		var obj = result[index];
		var row = [obj.no, obj.provinsi, obj.daerah, obj.harga];
		objects.push(row);
	  }
	 
	  $('#table-data').dataTable({
		'destroy' : true,
		'data' : objects
	  });
	}	
  });
}
</script>

<script>
$(document).ready(function(){
  $("#inputform").validationEngine({
    ajaxFormValidation : false,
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
  var konfirm = confirm('Yakin simpan data ini ('+$("#idKurir option:selected").text()+') ?');
  if(!konfirm){
    return;
  }  
  $.ajax({
    url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/courierrate/query-saveuploaded',	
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
		$('#table-data').dataTable({
			'destroy' : true,
			'data' : {}
		});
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

