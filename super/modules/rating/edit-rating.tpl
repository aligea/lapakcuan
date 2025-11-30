<div class="page-header">
  <h3>Edit Rating</h3>
</div>

<form class="form-horizontal" id="inputform" name="inputform" method="post" action="{$baseurl}/rating/validate">
  <input type="hidden" id="id" name="id" value="{$data.id}" />
  <div class="row">
    <div class="col-md-6">

      <div class="form-group">
        <label class="col-md-4 control-label" for="produk">Produk</label>
        <div class="col-md-8">

          <div class="input-group">
            <input type="text" value="{$produk.name}" class="favico form-control validate[required]" id="produk" placeholder="produk" name="produk" disabled>
            <span class="input-group-btn">
              <a onclick="browseProduct()"  class="btn btn-default"><i class="fa fa-folder-open"></i></a>
              <input type="hidden" value="{$data.id_produk}" id="kodeproduk" name="kodeproduk" />
            </span>
          </div>
        </div>
      </div>


      <div class="form-group">
        <label class="col-md-4 control-label" for="username">Username</label>
        <div class="col-md-8">

          <div class="input-group">
            <input type="text" class="favico form-control validate[required]" value="{$customer.email}" id="username" placeholder="username" name="username" disabled>
            <span class="input-group-btn">
              <a onclick="browseCustomer()" class="btn btn-default"><i class="fa fa-folder-open"></i></a>
              <input type="hidden" id="kodecustomer" value="{$data.id_user}" name="kodecustomer" />
            </span>
          </div>
        </div>
      </div>
      

      <div class="form-group">
        <label for="rating" class="col-md-4 control-label">Rating</label>
        <div class="col-md-8 ">
          <select name="rating" id="rating" class="form-control validate[required]">
            <option value="">-Pilih-</option>
            <option value="1" {if $data.rating == 1 } selected {/if}>1 Star</option>
            <option value="2" {if $data.rating == 2 } selected {/if}>2 Star</option>
            <option value="3" {if $data.rating == 3 } selected {/if}>3 Star</option>
            <option value="4" {if $data.rating == 4 } selected {/if}>4 Star</option>
            <option value="5" {if $data.rating == 5 } selected {/if}>5 Star</option>
          </select>
        </div>
      </div>
      
      <div class="form-group">
        <label for="title" class="col-md-4 control-label">Title</label>
        <div class="col-md-8 ">
          <input type="text" id="title" name="title" value="{$data.title}" class="form-control validate[]" />
        </div>
      </div>

      <div class="form-group">
        <label for="description" class="col-md-4 control-label">Deskripsi</label>
        <div class="col-md-8 ">
          <textarea name="description" id="description" class="form-control">{$data.description}</textarea>
        </div>
      </div>
      
    </div>
  </div>
  <div class="row">
    <div class="col-md-12">
      <div class="box-footer" align="right">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn btn-default" onclick="ajaxpage('{$baseurl}/rating', 'Data Rating')" title="View Data"><i class="fa fa-list"></i></button>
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
    url : '{$baseurl}/rating/query-update',	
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
  var pageURL = '{$baseurl}/customer/browse';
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
  var pageURL = '{$baseurl}/product/browse';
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

