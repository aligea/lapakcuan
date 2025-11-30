<?php /* Smarty version Smarty-3.0.8, created on 2016-03-22 13:12:30
         compiled from "/home/izywebhost/public_html/demo-lapakcuan/super/modules/wishlist/add-wishlist.tpl" */ ?>
<?php /*%%SmartyHeaderCode:82795191856f0e24ee3f126-47574149%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '5a729ca9ba8a08c3653ef8b063ebc2470e587b8a' => 
    array (
      0 => '/home/izywebhost/public_html/demo-lapakcuan/super/modules/wishlist/add-wishlist.tpl',
      1 => 1458626982,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '82795191856f0e24ee3f126-47574149',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="page-header">
  <h3>Add Wishlist</h3>
</div>

<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/wishlist/validate">
  <div class="row">
    <div class="col-md-6">

      <div class="form-group">
        <label class="col-md-4 control-label" for="username">Username</label>
        <div class="col-md-8">

          <div class="input-group">
            <input type="text" class="favico form-control validate[required]" id="username" placeholder="username" name="username" disabled>
            <span class="input-group-btn">
              <a onclick="browseCustomer()" class="btn btn-default"><i class="fa fa-folder-open"></i></a>
              <input type="hidden" id="kodecustomer" name="kodecustomer" />
            </span>
          </div>
        </div>
      </div>

      <div class="form-group">
        <label class="col-md-4 control-label" for="produk">Produk</label>
        <div class="col-md-8">

          <div class="input-group">
            <input type="text" class="favico form-control validate[required]" id="produk" placeholder="produk" name="produk" disabled>
            <span class="input-group-btn">
              <a onclick="browseProduct()" class="btn btn-default"><i class="fa fa-folder-open"></i></a>
              <input type="hidden" id="kodeproduk" name="kodeproduk" />
              <a id="addProduct" href="javascript:tambahProduct();" class="btn btn-default" title="Tambahkan Product ini"><i class="fa fa-plus"></i></a>
            </span>
          </div>
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-4 control-label" for="produk"></label>
        <div class="col-md-8">
          <table class="table table-hover table-condensed ">
            <tbody id="tabelproduct">
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </div>
  <div class="row">
    <div class="col-md-12">
      <div class="box-footer" align="right">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn btn-default" onclick="ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/wishlist', 'Data wishlist')" title="View Data"><i class="fa fa-list"></i></button>
      </div>
    </div>
  </div>
</form>


<script>
var browsewindow;
var autoId = 1;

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
/wishlist/query-insert',	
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
    $("#tabelproduct").empty();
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

function tambahProduct(){
  var nama_product = $('#produk').val();
  var product_id = $('#kodeproduk').val();
  var tr = document.createElement('tr');
  
  if(product_id == ""){
    toastr["error"]("Harap isi produk terlebih dahulu.");
  return;
  }
  
  tr.id = 'row_' + autoId;
  tr.innerHTML += '<td>'+nama_product+'<input type="hidden" name="products['+autoId+']" id="product_'+autoId+'" value="'+product_id+'" /></td>';
  tr.innerHTML += '<td><a href="javascript:hapusProduct(\''+autoId+'\');" class="btn btn-mini" title="Hapus gambar ini"><i class="fa fa-remove"></i></a></td>';
  autoId++;
  $('#tabelproduct').append(tr);
  $('#produk').val(null);
  $('#kodeproduk').val(null);
}

function hapusProduct(rowId){
  var konfirm = confirm("Yakin hapus gambar ini ?");
  if(!konfirm){
    return;
  }
  $('#row_'+rowId).remove();
}

</script>

