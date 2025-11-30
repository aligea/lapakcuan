<?php /* Smarty version Smarty-3.0.8, created on 2016-02-26 17:25:44
         compiled from "E:\xampp-php5.4\htdocs\lapakcuan\agen-admin/modules/article/add-article.tpl" */ ?>
<?php /*%%SmartyHeaderCode:754156d02828445417-76403737%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '5b49ef81185560338cc3f681aa8fee0b8e810296' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\lapakcuan\\agen-admin/modules/article/add-article.tpl',
      1 => 1450680059,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '754156d02828445417-76403737',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="page-header">
  <h3>Add Article</h3>
</div>

<form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/article/validate">
  <div class="row">
    <div class="col-md-6">

      <div class="form-group">
        <label class="col-md-4 control-label" for="tanggal">Tanggal</label>
        <div class="col-md-8 ">
          <input type="text" class="form-control validate[] datepicker" name="tanggal" id="tanggal" placeholder="Format : dd-mm-yyyy" value="<?php echo date('d-m-Y');?>
"  />
          <a class="btn btn-small" onclick="$('#tanggal').focus();"><i class="splashy-calendar_day"></i></a>
        </div>
      </div>
    
      <div class="form-group">
        <label class="col-md-4 control-label" for="category">Category</label>
        <div class="col-md-8 ">
          <select name="category_id" id="category_id" class="form-control">
          <?php  $_smarty_tpl->tpl_vars['category'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datacategory')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['category']->key => $_smarty_tpl->tpl_vars['category']->value){
?>
            <option value="<?php echo $_smarty_tpl->tpl_vars['category']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['category']->value['parentcategory'];?>
<?php echo $_smarty_tpl->tpl_vars['category']->value['name'];?>
</option>
          <?php }} ?>
          </select>
        </div>
      </div>
      
      <div class="form-group">
        <label class="col-md-4 control-label" for="name">Judul Artikel</label>
        <div class="col-md-8 ">
          <input type="text" name="name" id="name" placeholder="" class="form-control validate[required]" />
        </div>
      </div>    

      <div class="form-group">
        <label class="col-md-4 control-label" for="simple">Ringkasan</label>
        <div class="col-md-8 ">
          <textarea id="simple" name="simple" class="form-control "></textarea>
        </div>
      </div>
      
      <div class="form-group">
        <label class="col-md-4 control-label" for="keyword">Seo Meta Keyword</label>
        <div class="col-md-8 ">
          <textarea id="keyword" name="keyword" class="form-control "></textarea>
        </div>
      </div>
      
      <div class="form-group">
        <label class="col-md-4 control-label" for="metadesc">SEO Meta Description</label>
        <div class="col-md-8 ">
          <textarea id="metadesc" name="metadesc" class="form-control "></textarea>
        </div>
      </div>

    </div>

    <div class="col-md-6">

      <div class="form-group">
        <label for="setadd" class="col-md-4 control-label">Status</label>
        <div class="col-md-8 ">
          <select name="status" id="status" class="form-control ">
            <option value="1">Publikasikan</option>
            <option value="0">Jangan dipublikasi</option>
          </select>
        </div>
      </div>
    

      <div class="form-group">
        <label class="col-md-4 control-label" for="images">Gambar</label>
        <div class="col-md-8">

          <div class="input-group">
            <input type="text" class="favico form-control validate[required]" id="images" placeholder="url images" name="images" onchange="document.getElementById('view-images').src = this.value;">
            <span class="input-group-btn">
              <a href="javascript:browseImage('images');" class="btn btn-default" title="browse images"><i class="fa fa-folder-open"></i></a>
            </span>
          </div>
          <img id="view-images" class="img-responsive img-thumbnail thumbnail" style="width:150px;height:120px;" />
        </div>
      </div>

    </div>


  </div>
  <div class="row">
    <div class="col-md-12">
      <div class="box-footer" align="right">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn btn-default" onclick="ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/article', 'Data article')" title="View Data"><i class="fa fa-list"></i></button>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-md-12">
      <p><span class="black">Tulis deskripsi disini : </span></p>
      <textarea name="description" id="description" cols="30" rows="10" class="summernote"></textarea>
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
  initEditor();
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
    url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/article/query-insert',	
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
		$('.summernote').code('');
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

