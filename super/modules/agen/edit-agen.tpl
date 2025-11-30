<div class="page-header">
  <h3>Edit Data Agen</h3>
</div>

<form class="form-horizontal" id="inputform" name="inputform" method="post" action="{$baseurl}/agen/validate">
  <input type="hidden" name="id" id="id" value="{$data.id}" />
   <div class="nav-tabs-custom">  
    <ul class="nav nav-tabs" id="myTab">
      <li class="active"><a href="#tab-utama">Informasi Toko</a></li>
      <li><a href="#tab-kontak">Kontak</a></li>
      <li><a href="#tab-lainnya">Lainnya</a></li>
    </ul>
    
    <div class="tab-content">
      <div class="tab-pane active" id="tab-utama">
        <div class="row">
            <div class="col-md-6">

              <div class="form-group">
                <label class="col-md-4" for="nama">Nama Toko</label>
                <div class="col-md-8">
                  <input name="nama" type="text" id="nama" value="{$data.nama}" class="validate[required] form-control" />
                </div>
              </div>

              <div class="form-group">
                <label for="nama" class="col-md-4">Deskripsi usaha</label>
                <div class="col-md-8">
                  <textarea class="form-control" id="deskripsi" name="deskripsi">{$data.deskripsi}</textarea>
                  <span class="help-block">Max. 200 karakter</span>
                </div>
              </div>
              
              <div class="form-group">
                <label class="col-md-4" for="">Password</label>
                <div class="col-md-8">
                  <input type="password" class="validate[required, minSize[6]] form-control" value="{$data.password}" id="password" name="password">
                </div>
              </div>
              <div class="form-group">
                <label class="col-md-4" for="">Confirm Password</label>
                <div class="col-md-8">
                  <input type="password" class="validate[required,equals[password]] form-control" value="{$data.password}" id="password2" name="password2">
                </div>
              </div>

            </div>

            <div class="col-md-6">

              <div class="form-group">
                <label class="col-md-4 control-label" for="gambar">Gambar Toko</label>
                <div class="col-md-8">

                  <div class="input-group">
                    <input type="text" class="favico form-control validate[]" id="gambar" placeholder="url gambar" value="{str_replace('[baseurlroot]', $baseurlroot, $data.gambar)}" name="gambar" onchange="document.getElementById('view-gambar').src = this.value;">
                    <span class="input-group-btn">
                      <a href="javascript:browseImage('gambar');" class="btn btn-default" title="browse"><i class="fa fa-folder-open"></i></a>
                    </span>
                  </div>
                  <img id="view-gambar" class="img-responsive img-thumbnail thumbnail" src="{str_replace('[baseurlroot]', $baseurlroot, $data.gambar)}"  style="width:113px;height:113px;" />
                </div>
              </div>

              <div class="form-group">
                <label class="col-md-4 control-label" for="status_agen">Status Agen</label>
                <div class="col-md-8">
                  <select name="status_agen" class="form-control" disabled>
                    <option value="pending" {if ($data.status_approval == 'pending')} selected="selected" {/if}>Pending</option>
                    <option value="approve" {if ($data.status_approval == 'approve')} selected="selected" {/if}>Approve</option>
                    <option value="reject" {if ($data.status_approval == 'reject')} selected="selected" {/if}>Reject</option>
                  </select>
                </div>
              </div>

              <div class="form-group">
                <label class="col-md-4 control-label">Approve By </label>
                <div class="col-md-8">
                  <!-- data dummy -->
                  {if $data.approveby != ""}
                    <p>{$data.approveby} on {$data.approve_date}</p>
                  {else}
                    <p>-</p>
                  {/if}
                </div>
              </div>



            </div>

        </div>
      </div>
      <div class="tab-pane" id="tab-kontak">
        <div class="row">
          <div class="col-md-6">

            <div class="form-group">
              <label class="col-md-4" for="email">Email</label>
              <div class="col-md-8">
                <input name="email" id="email" type="text" value="{$data.username}" class="validate[required, custom[email]] form-control" disabled="disabled" />
              </div>
            </div>
            <div class="form-group">
              <label class="col-md-4" for="telp">Telpon</label>
              <div class="col-md-8">
                <input name="telp" type="text" id="telp" value="{$data.telp}" class="validate[required] form-control" />
              </div>
            </div>

            <div class="form-group">
              <label class="col-md-4" for="kota">Kota</label>
              <div class="col-md-8">
                <input name="kota" type="text" id="kota" value="{$data.kota}" class="validate[required] form-control" />
              </div>
            </div>
            
            <div class="form-group">
              <label class="col-md-4" for="alamat">Alamat</label>
              <div class="col-md-8">
                <textarea name="alamat" id="alamat" type="text" class="form-control" >{$data.alamat}</textarea>
              </div>
            </div>

          </div>
          <div class="col-md-6">


              <div class="form-group">
                <label class="col-md-4 control-label" for="kodepos">Kode Pos</label>
                <div class="col-md-8">
                  <input name="kodepos" type="text" id="kodepos" class="form-control" value="{$data.kodepos}" />
                </div>
              </div>

              <div class="form-group">
                <label class="col-md-4 control-label" for="ktp">KTP</label>
                <div class="col-md-8">

                  <div class="input-group">
                    <input type="text" class="favico form-control validate[]" id="ktp" placeholder="url ktp" value="{str_replace('[baseurlroot]', $baseurlroot, $data.ktp)}" name="ktp" onchange="document.getElementById('view-ktp').src = this.value;">
                    <span class="input-group-btn">
                      <a href="javascript:browseImage('ktp');" class="btn btn-default" title="browse"><i class="fa fa-folder-open"></i></a>
                    </span>
                  </div>
                  <img id="view-ktp" class="img-responsive img-thumbnail thumbnail" src="{str_replace('[baseurlroot]', $baseurlroot, $data.ktp)}"  style="width:113px;height:113px;" />
                </div>
              </div>

          </div>
        </div>
      </div>
      <div class="tab-pane" id="tab-lainnya">
        <div class="row">
          <div class="col-md-6">

            <div class="form-group">
                <label class="col-md-4" for="bank_master">Nama Bank</label>
                <div class="col-md-8">
                  <select name="bank_master" id="bank_master" class="validate[required] form-control">
                      <option value="">-Pilih Bank-</option>
                    {foreach from=$databank item=bank}
                      <option {if $data.bankmaster_id == $bank.id}  selected="selected" {/if} value="{$bank.id}">{$bank.nama}</option>
                    {/foreach}
                  </select>
                </div>
              </div>

             <div class="form-group">
              <label class="col-md-4" for="nama_rekening">Nama Rekening</label>
              <div class="col-md-8">
                <input name="nama_rekening" type="text" id="nama_rekening" value="{$data.nama_rekening}" class="validate[required] form-control" />
              </div>
            </div>
            <div class="form-group">
              <label class="col-md-4" for="no_rekening">No Rekening</label>
              <div class="col-md-8">
                <input name="no_rekening" type="text" id="no_rekening" value="{$data.no_rekening}" class="validate[required] form-control" />
              </div>
            </div>

          </div>
          <div class="col-md-6">
          
          	<div class="form-group">
              <label class="col-md-4 control-label" for="gambar_rekening">Gambar Rekening</label>
              <div class="col-md-8">

                <div class="input-group">
                  <input type="text" class="favico form-control validate[]" id="gambar_rekening" placeholder="url gambar rekening" value="{str_replace('[baseurlroot]', $baseurlroot, $data.gambar_rekening)}" name="gambar_rekening" onchange="document.getElementById('view-gambar_rekening').src = this.value;">
                  <span class="input-group-btn">
                    <a href="javascript:browseImage('gambar_rekening');" class="btn btn-default" title="browse"><i class="fa fa-folder-open"></i></a>
                  </span>
                </div>
                <img id="view-gambar_rekening" class="img-responsive img-thumbnail thumbnail" src="{str_replace('[baseurlroot]', $baseurlroot, $data.gambar_rekening)}"  style="width:113px;height:113px;" />
              </div>
            </div>
          
          </div>
        </div>
      </div>
    </div>
   </div>

   <div class="box-footer" align="right">
    <div class="form-group">
      <div class="controls">
        <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
        <button type="button" class="btn btn-default" onclick="ajaxpage('{$baseurl}/agen', 'Data Kategori Produk')" title="View Data"><i class="fa fa-list"></i></button>
      </div>
    </div>        
   </div>
  
</form>

<script>
  $('#myTab a').click(function(e) {
  e.preventDefault();
  $(this).tab('show');
  });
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
    url : '{$baseurl}/agen/query-update',	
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

