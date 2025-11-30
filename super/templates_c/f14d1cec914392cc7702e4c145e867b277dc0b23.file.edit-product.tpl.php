<?php /* Smarty version Smarty-3.0.8, created on 2016-04-19 15:32:21
         compiled from "E:\xampp-php5.4\htdocs\lapakcuan\super/modules/product/edit-product.tpl" */ ?>
<?php /*%%SmartyHeaderCode:193585715ed15458045-53410056%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'f14d1cec914392cc7702e4c145e867b277dc0b23' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\lapakcuan\\super/modules/product/edit-product.tpl',
      1 => 1461054732,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '193585715ed15458045-53410056',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
 <div class="page-header">
   <h3>Edit Product</h3>
 </div>
<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product/validate">
<input type="hidden" id="id" name="id" value="<?php echo $_smarty_tpl->getVariable('data')->value['id'];?>
" />
  <div class="nav-tabs-custom">  
    <ul class="nav nav-tabs" id="myTab">
      <li class="active"><a href="#tabUtama">Utama</a></li>
      <li><a href="#tabGambar">Gambar</a></li>
      <li><a href="#tabLainnya">Lainnya</a></li>
    </ul>

    <div class="tab-content">
      <div class="tab-pane active" id="tabUtama">
        <div class="row">
          <div class="col-md-6">

            <div class="form-group">
              <label class="col-md-4" for="tanggal">Tanggal</label>
              <div class="col-md-8">
                <div class="input-group">
                  <input type="text" class="validate[] datepicker form-control" name="tanggal" id="tanggal" placeholder="Format : dd-mm-yyyy" value="<?php echo date('d-m-Y',strtotime($_smarty_tpl->getVariable('data')->value['tanggal']));?>
">
                  <span class="input-group-btn">
                    <a  class="btn btn-default" onclick="$('#tanggal').focus();"><i class="fa fa-calendar"></i></a>
                  </span>
                </div>
              </div>
            </div>

            <div class="form-group">
              <label class="col-md-4" for="agen">Agen</label>
              <div class="col-md-8">

                <div class="input-group">
                  <input type="text" class="favico form-control validate[required]" id="agen" value="<?php echo $_smarty_tpl->getVariable('data')->value['nama_agen'];?>
" placeholder="agen" name="agen" readonly>
                  <span class="input-group-btn">
                    <a onclick="browseAgen()" class="btn btn-default"><i class="fa fa-folder-open"></i></a>
                    <input type="hidden" id="kodeagen" name="kodeagen" value="<?php echo $_smarty_tpl->getVariable('data')->value['agen_id'];?>
" />
                  </span>
                </div>
              </div>
            </div>

            <div class="form-group">
              <label class="col-md-4" for="category">Category</label>
              <div class="col-md-8">
                <select name="category_id" id="category_id" class="select_chosen form-control">
                <?php  $_smarty_tpl->tpl_vars['category'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datacategory')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['category']->key => $_smarty_tpl->tpl_vars['category']->value){
?>
                  <option value="<?php echo $_smarty_tpl->tpl_vars['category']->value['id'];?>
"  <?php if ($_smarty_tpl->tpl_vars['category']->value['id']==$_smarty_tpl->getVariable('category_id')->value||$_smarty_tpl->tpl_vars['category']->value['parent_id']==$_smarty_tpl->getVariable('category_id')->value){?> selected <?php }?> ><?php echo $_smarty_tpl->tpl_vars['category']->value['parentcategory'];?>
<?php echo $_smarty_tpl->tpl_vars['category']->value['name'];?>
</option>
                <?php }} ?>
                </select>
              </div>
            </div>

            <div class="form-group">
              <label class="col-md-4" for="name">Nama Produk</label>
              <div class="col-md-8">
                <input type="text" name="name" id="name" placeholder=""  value="<?php echo $_smarty_tpl->getVariable('data')->value['name'];?>
" class="validate[required] form-control" />
              </div>
            </div>

            <div class="form-group">
              <label class="col-md-4" for="merek">Merek</label>
              <div class="col-md-8">
                <input type="text" name="merek" id="merek" placeholder=""  value="<?php echo $_smarty_tpl->getVariable('data')->value['merek'];?>
" class="validate[] form-control" />
              </div>
            </div>

            <div class="form-group">
              <label class="col-md-4" for="simple">Ringkasan Produk</label>
              <div class="col-md-8">
                <textarea id="simple" name="simple" class="form-control"><?php echo $_smarty_tpl->getVariable('data')->value['simple'];?>
</textarea>
              </div>
            </div>

          </div>

          <div class="col-md-6">

            <div class="form-group">
              <label class="col-md-4" for="price">Harga (Rp.)</label>
              <div class="col-md-8">
                <input type="text" name="price" id="price" placeholder="" value="<?php echo $_smarty_tpl->getVariable('data')->value['price'];?>
"  class="validate[] angka form-control" />
              </div>
            </div>

            <div class="form-group">
              <label class="col-md-4" for="special">Harga Spesial (Rp.)</label>
              <div class="col-md-8">
                <input type="text" name="special" id="special" placeholder="" value="<?php echo $_smarty_tpl->getVariable('data')->value['spesial'];?>
" class="validate[] angka form-control" />
              </div>
            </div>

            <div class="form-group">
              <label class="col-md-4" for="berat">Berat (Kg)</label>
              <div class="col-md-8">
                <input type="text" name="berat" id="berat" placeholder="" value="<?php echo $_smarty_tpl->getVariable('data')->value['berat'];?>
" class="validate[] angkakoma form-control" />
              </div>
            </div>

            <div class="form-group">
              <label class="col-md-4" for="disc">Diskon (%)</label>
              <div class="col-md-8">
                <input type="text" name="disc" id="disc" placeholder="" value="<?php echo $_smarty_tpl->getVariable('data')->value['disc'];?>
" class="validate[min[0], max[100]] angka form-control" value="0" />
              </div>
            </div>

            <div class="form-group">
              <label class="col-md-4" for="qty">Qty (item)</label>
              <div class="col-md-8">
                <input type="text" name="qty" id="qty" placeholder="" value="<?php echo $_smarty_tpl->getVariable('data')->value['qty'];?>
" class="validate[] angka form-control" value="10" />
              </div>
            </div>

          </div>


        </div>
          <div class="row">
            <div class="col-md-12">
              <p><kbd>Tulis deskripsi produk disini : </kbd></p>
              <textarea name="description" id="description" cols="30" rows="3" class="summernote"><?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('data')->value['description']);?>
</textarea>
            </div>
          </div>

      </div>
      <div class="tab-pane" id="tabGambar">
        <div class="row">
          <div class="col-md-6">


            <div class="form-group">
              <label for="images" class="col-md-4 control-label">Gambar Utama</label>
              <div class="col-md-8">
                <div class="input-group">
                  <input type="text" class="favico form-control validate[required]" id="images" placeholder="url gambar" name="images" onchange="document.getElementById('view-images').src = this.value;" value="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('data')->value['images']);?>
">
                  <span class="input-group-btn">
                    <a href="javascript:browseImage('images');" class="btn btn-default" title="browse"><i class="fa fa-folder-open"></i></a>
                  </span>
                </div>
                <img id="view-images" class="img-responsive img-thumbnail thumbnail" src="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('data')->value['images']);?>
"  style="width:150px;height:120px;" />
              </div>
            </div>

          </div>

          <div class="col-md-6">


            <div class="form-group">
              <label for="images_additional" class="col-md-4 control-label">Gambar tambahan</label>
              <div class="col-md-8">
                <div class="input-group">
                  <input type="text" class="favico form-control" id="images_additional" name="images_additional">
                  <span class="input-group-btn">
                    <a href="javascript:browseImage('images_additional');" class="btn btn-default" title="browse"><i class="fa fa-folder-open"></i></a>
                    <a id="addImages" href="javascript:tambahGambar();" class="btn btn" title="Tambahkan gambar ini"><i class="fa fa-plus"></i></a>
                  </span>
                </div>
              </div>
            </div>

            <table class="table table-hover table-condensed ">
              <tbody id="tabelgambar">
                <?php $_smarty_tpl->tpl_vars['images_additional'] = new Smarty_variable(json_decode($_smarty_tpl->getVariable('data')->value['images_additional'],true), null, null);?>
                <?php $_smarty_tpl->tpl_vars['index'] = new Smarty_variable(1, null, null);?>
                <?php  $_smarty_tpl->tpl_vars['image'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('images_additional')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['image']->key => $_smarty_tpl->tpl_vars['image']->value){
?>
                  <tr id="row_a<?php echo $_smarty_tpl->getVariable('index')->value;?>
">
                    <td>
                      <a class="cbox_single cboxElement" title="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->tpl_vars['image']->value);?>
" href="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->tpl_vars['image']->value);?>
"><?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->tpl_vars['image']->value);?>
</a>
                      <input type="hidden" name="imgadd[a<?php echo $_smarty_tpl->getVariable('index')->value;?>
]" id="imgadd_a<?php echo $_smarty_tpl->getVariable('index')->value;?>
" value="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->tpl_vars['image']->value);?>
" />
                    </td>
                    <td><a href="javascript:hapusGambar('a<?php echo $_smarty_tpl->getVariable('index')->value;?>
');" title="Hapus gambar ini"><i class="icon icon-remove"></i></a></td>
                  </tr>
                  <?php $_smarty_tpl->tpl_vars['index'] = new Smarty_variable($_smarty_tpl->getVariable('index')->value+1, null, null);?>
                <?php }} ?>  
              </tbody>
            </table>

          </div>
        </div>
      </div>
      <div class="tab-pane" id="tabLainnya">
        <div class="row">

          <div class="col-md-6">
            <?php $_smarty_tpl->tpl_vars['atribut'] = new Smarty_variable(json_decode($_smarty_tpl->getVariable('data')->value['atribut'],true), null, null);?>
            <?php $_smarty_tpl->tpl_vars['atribut2'] = new Smarty_variable(json_decode($_smarty_tpl->getVariable('data')->value['atribut2'],true), null, null);?>
            <div class="form-group">
              <label for="atribut_name" class="col-md-4">Nama Atribut ke 1</label>
              <div class="col-md-8">
                <select name="atribut_name" id="atribut_name" class="form-control">
                  <option value="" selected="selected">Tidak ada atribut</option>
                  <?php  $_smarty_tpl->tpl_vars['attr'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('dataatribut')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['attr']->key => $_smarty_tpl->tpl_vars['attr']->value){
?>  
                    <option value="<?php echo ucfirst($_smarty_tpl->tpl_vars['attr']->value);?>
" <?php if ($_smarty_tpl->getVariable('atribut')->value['name']==$_smarty_tpl->tpl_vars['attr']->value){?> selected="selected" <?php }?> ><?php echo $_smarty_tpl->tpl_vars['attr']->value;?>
</option>
                  <?php }} ?>
                </select>
              </div>
            </div>

            <div class="form-group">
              <label for="atribut_data" class="col-md-4">Data Atribut ke 1</label>
              <div class="col-md-8">
                <textarea name="atribut_data" id="atribut_data" class="form-control"><?php echo $_smarty_tpl->getVariable('atribut')->value['data'];?>
</textarea>
                <span class="help-block">Gunakan tanda ' ; ' (titik koma) sebagai pemisah </span>
              </div>
            </div>

            <div class="form-group">
              <label for="atribut2_name" class="col-md-4">Nama Atribut ke 2</label>
              <div class="col-md-8">
                <select name="atribut2_name" id="atribut2_name" class="form-control">
                  <option value="" selected="selected">Tidak ada atribut</option>
                  <?php  $_smarty_tpl->tpl_vars['attr'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('dataatribut')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['attr']->key => $_smarty_tpl->tpl_vars['attr']->value){
?>  
                    <option value="<?php echo ucfirst($_smarty_tpl->tpl_vars['attr']->value);?>
"  <?php if ($_smarty_tpl->getVariable('atribut2')->value['name']==$_smarty_tpl->tpl_vars['attr']->value){?> selected="selected" <?php }?> ><?php echo $_smarty_tpl->tpl_vars['attr']->value;?>
</option>
                  <?php }} ?>
                </select>
              </div>


            </div>

            <div class="form-group">
              <label for="atribut2_data" class="col-md-4">Data Atribut ke 2</label>
              <div class="col-md-8">
                <textarea name="atribut2_data" id="atribut2_data" class="form-control"><?php echo $_smarty_tpl->getVariable('atribut2')->value['data'];?>
</textarea>
                <span class="help-block">Gunakan tanda ' ; ' (titik koma) sebagai pemisah </span>
              </div>
            </div>
            
          </div>


          <div class="col-md-6">

            <div class="form-group">
              <label for="tag" class="col-md-4">Tag</label>
              <div class="col-md-8">
                <textarea name="tag" id="tag" class="form-control"><?php echo $_smarty_tpl->getVariable('data')->value['tag'];?>
</textarea>
                <span class="help-block">Gunakan tanda ' ; ' (titik koma) sebagai pemisah </span>
              </div>
            </div>

            <div class="form-group">
              <label for="setadd" class="col-md-4">Status</label>
              <div class="col-md-8">
                <select name="status" id="status" class="form-control">
                  <option value="Y" <?php if ($_smarty_tpl->getVariable('data')->value['status']=='Y'){?> selected="selected" <?php }?>>Tampilkan produk ini</option>
                  <option value="N" <?php if ($_smarty_tpl->getVariable('data')->value['status']=='N'){?> selected="selected" <?php }?>>Jangan tampilkan</option>
                </select>
              </div>
            </div>

            <div class="form-group">
              <label for="setadd" class="col-md-4"></label>
              <div class="col-md-4">
                <label for="new" class="radio"><input type="checkbox" name="new" id="new" value="Y" <?php if ($_smarty_tpl->getVariable('data')->value['new']=='Y'){?> checked="checked" <?php }?> /> New Product</label>
                <label for="featured" class="radio"><input type="checkbox" name="featured" id="featured" value="1" <?php if ($_smarty_tpl->getVariable('data')->value['featured']=='1'){?> checked="checked" <?php }?> /> Featured Product</label>
                <label for="terlaris" class="radio"><input type="checkbox" name="terlaris" id="terlaris" value="1" <?php if ($_smarty_tpl->getVariable('data')->value['terlaris']=='1'){?> checked="checked" <?php }?> /> Produk Terlaris</label>
              </div>
            </div>

          </div>

        </div>
      </div>
    </div>

  </div>
  <div class="row">
    <div class="col-md-12">
      <div class="box-footer" align="right">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn btn-default" onclick="ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product', 'Data Product')" title="View Data"><i class="fa fa-list"></i></button>
      </div>
    </div>
  </div>
</form>

<script>
var activeEditor = {};
$(document).ready(function(){
  
  $('.datepicker').datepicker({
    dateFormat : "dd-mm-yy",
    altFormat: "yy-mm-dd"
  });
  
  $('.summernote').summernote({
      height: 200,
	  onImageUpload: function(files) {
        sendFile(files[0], $(this));
      },
	  onFocus: function(event){
	    activeEditor = $(this);
	  }
  });
});
</script>

<style>
.tab-content{
overflow:hidden;
}
.nav-tabs{
border:1px thin #000;;
}
</style>
<script>
  $('#myTab a').click(function(e) {
	e.preventDefault();
	$(this).tab('show');
  });
</script>


<script>
var autoId = 1;

function hapusGambar(rowId){
  var konfirm = confirm("Yakin hapus gambar ini ?");
  if(!konfirm){
    return;
  }
  $('#row_'+rowId).remove();
}

function tambahGambar(){
  var urlgambar = $('#images_additional').val();
  var tr = document.createElement('tr');
  
  if(urlgambar == ""){
    toastr["error"]("Harap isi url gambar terlebih dahulu.");
	return;
  }
  
  tr.id = 'row_' + autoId;
  tr.innerHTML += '<td><a class="cbox_single cboxElement" title="'+urlgambar+'" href="'+urlgambar+'">'+urlgambar+'</a><input type="hidden" name="imgadd['+autoId+']" id="imgadd_'+autoId+'" value="'+urlgambar+'" /></td>';
  tr.innerHTML += '<td><a href="javascript:hapusGambar(\''+autoId+'\');" title="Hapus gambar ini"><i class="icon icon-remove"></i></a></td>';
  autoId++;
  $('#tabelgambar').append(tr);
  $('#images_additional').val(null);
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
/product/query-update',	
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

function browseAgen() {
  var pageURL = '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/agen/browse';
  var title = 'Cetak Order';
  var w = 841;
  var h = 1189;
  var left = (screen.width / 2) - (w / 2);
  var top = (screen.height / 2) - (h / 2);
  browsewindow = window.open(pageURL, title, 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=no, copyhistory=no, width=' + w + ', height=' + h + ', top=' + top + ', left=' + left);
  browsewindow.pilihAgen = function(idAgen,agenName){
    $("#agen").val(agenName);
    $("#kodeagen").val(idAgen);
    browsewindow.close();
  };
  browsewindow.focus();
}

</script>

