<?php /* Smarty version Smarty-3.0.8, created on 2016-04-19 13:26:33
         compiled from "E:\xampp-php5.4\htdocs\lapakcuan\super/modules/product/upload-productsimple.tpl" */ ?>
<?php /*%%SmartyHeaderCode:206955715cf99e4e811-76173765%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '48bca1fdf9ee7442b257c847437d926afd7d1700' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\lapakcuan\\super/modules/product/upload-productsimple.tpl',
      1 => 1461047005,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '206955715cf99e4e811-76173765',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="page-header">
  <h3>Simple Upload data Product</h3>
</div>

<form class="form-horizontal" id="inputform" name="inputform" method="post" action="javascript:submitForm($('#inputform'))" enctype="multipart/form-data">
  <div class="row">
    <div class="col-md-6">
      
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
/uploads/simple-upload-product.xls">disini</a>.</li>
        </ul>
      </p>
    </div>
   </div>

   <div class="row">
    <div class="col-md-12">
      <div class="box-footer" align="right">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn btn-default" onclick="ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product', 'Data Produk')" title="View Data"><i class="fa fa-list"></i></button>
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
        <th>Kode Agen</th>
        <th>Kategori</th>
        <th>Nama Produk</th>
        <th>Merek</th>
        <th>Harga</th>
        <th>Berat</th>
        <th>Qty (item)</th>
        <th>Ringkasan Produk</th>
        <th>Deskripsi</th>
        <th>Gambar Utama</th>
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

<style type="text/css">
.dataTables_wrapper {
	overflow: auto !important;
}
	

</style>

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
/product/query-upload",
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
/product/uploadedfile-simple",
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
	  console.log(result);
	  var objects = [];
	  for (index in result){
		var obj = result[index];
		var row = [obj.no,obj.kode_agen,obj.category,obj.nama,obj.merek,obj.harga,obj.berat,obj.qty,obj.ringkasan,obj.deskripsi,obj.gambar_utama];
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
  var konfirm = confirm('Yakin simpan data ini ?');
  if(!konfirm){
    return;
  }  
  $.ajax({
    url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product/query-saveuploaded-simple',	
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

