<?php /* Smarty version Smarty-3.0.8, created on 2016-03-01 11:39:28
         compiled from "E:\xampp-php5.4\htdocs\lapakcuan\agen-admin/modules/product/edit-product.tpl" */ ?>
<?php /*%%SmartyHeaderCode:2950356d51d001a1ce3-28403134%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'cd6782bb52bc0d6cc730cd19e40b4ff187318760' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\lapakcuan\\agen-admin/modules/product/edit-product.tpl',
      1 => 1456807163,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '2950356d51d001a1ce3-28403134',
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
              <label class="col-md-4" for="category">Category</label>
              <div class="col-md-8">
                <select name="category_id" id="category_id" class="select_chosen form-control">
                <?php  $_smarty_tpl->tpl_vars['category'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datacategory')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['category']->key => $_smarty_tpl->tpl_vars['category']->value){
?>
                  <option value="<?php echo $_smarty_tpl->tpl_vars['category']->value['id'];?>
"  <?php if ($_smarty_tpl->tpl_vars['category']->value['id']==$_smarty_tpl->getVariable('category_id')->value){?> selected="selected" <?php }?> ><?php echo $_smarty_tpl->tpl_vars['category']->value['parentcategory'];?>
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
                <input type="file" id="myfile" class="file form-control" name="myfile" accept="image/x-png, image/jpeg" >
                <input type="hidden" id="images" name="images" value="<?php echo Helper::fix_url($_smarty_tpl->getVariable('data')->value['images']);?>
" />
                <div class="preview_wrapper" id="preview_wrapper-1">
                    <button type="button" class="btn btn-danger btn-xs pull-right" onclick="showUploader()"><i class="fa fa-close"></i> Ganti</button>
                	<img class="img-responsive" src="<?php echo Helper::fix_url($_smarty_tpl->getVariable('data')->value['images']);?>
" />
                </div>
            
              </div>
            </div>

          </div>

          <div class="col-md-6">
            <div class="form-group">
              <label for="images_additional" class="col-md-4 control-label">Gambar tambahan</label>
              <div class="col-md-8">
                <div class="input-group">
                  <input type="file" id="myfile-2" class="file form-control" name="myfile" accept="image/x-png, image/jpeg">
                  <div class="row" id="preview_additional_image">
                  	<?php $_smarty_tpl->tpl_vars['images_additional'] = new Smarty_variable(json_decode($_smarty_tpl->getVariable('data')->value['images_additional'],true), null, null);?>
                    <?php $_smarty_tpl->tpl_vars['index'] = new Smarty_variable(1, null, null);?>
                    <?php  $_smarty_tpl->tpl_vars['image'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('images_additional')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['image']->key => $_smarty_tpl->tpl_vars['image']->value){
?>
                        <div class="col-sm-6" id="row_a<?php echo $_smarty_tpl->getVariable('index')->value;?>
">
                            <div class="preview_wrapper" id="preview_wrapper_add-a<?php echo $_smarty_tpl->getVariable('index')->value;?>
">
                                <button type="button" class="btn btn-danger btn-xs pull-right" onclick="hapusGambar('a<?php echo $_smarty_tpl->getVariable('index')->value;?>
')"><i class="fa fa-close"></i> Hapus</button>
                                <img class="img-responsive" src="<?php echo Helper::fix_url($_smarty_tpl->tpl_vars['image']->value);?>
" />
                                <input type="hidden" name="imgadd[a<?php echo $_smarty_tpl->getVariable('index')->value;?>
]" id="imgadd_a<?php echo $_smarty_tpl->getVariable('index')->value;?>
" value="<?php echo Helper::fix_url($_smarty_tpl->tpl_vars['image']->value);?>
" />
                            </div>
                        </div>
                        <?php $_smarty_tpl->tpl_vars['index'] = new Smarty_variable($_smarty_tpl->getVariable('index')->value+1, null, null);?>
                	<?php }} ?> 
                  </div>
                </div>
              </div>
            </div>
          </div>
          
        </div>
      </div>
      <div class="tab-pane" id="tabLainnya">
        <div class="row">

          <!-- <div class="col-md-6">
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
            
          </div> -->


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
              <label for="setadd" class="col-md-4">Tandai Status Sebagai</label>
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

<!-- =============================================== -->


<!-- <form class="form-horizontal" id="inputform" name="inputform" method="post" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product/validate">
<input type="hidden" id="id" name="id" value="<?php echo $_smarty_tpl->getVariable('data')->value['id'];?>
" />
  <fieldset class="well">
  <p class="f_legend">Edit Product</p>
  <div class="row-fluid">
    <ul class="nav nav-tabs" id="myTab">
      <li class="active"><a href="#tabUtama">Utama</a></li>
      <li><a href="#tabGambar">Gambar</a></li>
      <li><a href="#tabLainnya">Lainnya</a></li>
    </ul>
	<div class="tab-content">
      <div class="tab-pane active" id="tabUtama">
      <div class="row-fluid">
        <div class="span6">
          <div class="control-group">
            <label class="control-label" for="tanggal">Tanggal</label>
            <div class="controls">
              <input type="text" class="validate[] datepicker" name="tanggal" id="tanggal" placeholder="Format : dd-mm-yyyy" value="<?php echo date('d-m-Y',strtotime($_smarty_tpl->getVariable('data')->value['tanggal']));?>
"  />
              <a class="btn btn-small" onclick="$('#tanggal').focus();"><i class="splashy-calendar_day"></i></a>
            </div>
          </div>
        
          <div class="control-group">
            <label class="control-label" for="category">Category</label>
            <div class="controls">
              <select name="category_id" id="category_id" class="select_chosen">
              <?php  $_smarty_tpl->tpl_vars['category'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('datacategory')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['category']->key => $_smarty_tpl->tpl_vars['category']->value){
?>
                <option value="<?php echo $_smarty_tpl->tpl_vars['category']->value['id'];?>
" <?php if ($_smarty_tpl->tpl_vars['category']->value['id']==$_smarty_tpl->getVariable('category_id')->value){?> selected="selected" <?php }?>><?php echo $_smarty_tpl->tpl_vars['category']->value['parentcategory'];?>
<?php echo $_smarty_tpl->tpl_vars['category']->value['name'];?>
</option>
              <?php }} ?>
              </select>
            </div>
          </div>
          
          <div class="control-group">
            <label class="control-label" for="name">Nama Produk</label>
            <div class="controls">
              <input type="text" name="name" id="name" placeholder="" class="validate[required]" value="<?php echo $_smarty_tpl->getVariable('data')->value['name'];?>
" />
            </div>
          </div>
          
          <div class="control-group">
            <label class="control-label" for="merek">Merek</label>
            <div class="controls">
              <input type="text" name="merek" id="merek" placeholder="" class="validate[]" value="<?php echo $_smarty_tpl->getVariable('data')->value['merek'];?>
" />
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="simple">Ringkasan Produk</label>
            <div class="controls">
              <textarea id="simple" name="simple" class=""><?php echo $_smarty_tpl->getVariable('data')->value['simple'];?>
</textarea>
            </div>
          </div>
        
        </div>
        <div class="span6">
          <div class="control-group">
            <label class="control-label" for="price">Harga (Rp.)</label>
            <div class="controls">
              <input type="text" name="price" id="price" placeholder="" class="validate[] angka" value="<?php echo $_smarty_tpl->getVariable('data')->value['price'];?>
" />
            </div>
          </div>
          
          <div class="control-group">
            <label class="control-label" for="special">Harga Spesial (Rp.)</label>
            <div class="controls">
              <input type="text" name="special" id="special" placeholder="" class="validate[] angka" value="<?php echo $_smarty_tpl->getVariable('data')->value['spesial'];?>
" />
            </div>
          </div>
          
          <div class="control-group">
            <label class="control-label" for="berat">Berat (Kg)</label>
            <div class="controls">
              <input type="text" name="berat" id="berat" placeholder="" class="validate[] angkakoma" value="<?php echo $_smarty_tpl->getVariable('data')->value['berat'];?>
" />
            </div>
          </div>
          
          <div class="control-group">
            <label class="control-label" for="disc">Diskon (%)</label>
            <div class="controls">
              <input type="text" name="disc" id="disc" placeholder="" class="validate[min[0], max[100]] angka" value="<?php echo $_smarty_tpl->getVariable('data')->value['disc'];?>
" />
            </div>
          </div>
        
          <div class="control-group">
            <label class="control-label" for="qty">Qty (item)</label>
            <div class="controls">
              <input type="text" name="qty" id="qty" placeholder="" class="validate[] angka" value="<?php echo $_smarty_tpl->getVariable('data')->value['qty'];?>
" />
            </div>
          </div>
        </div>
      </div>
    
      <div class="row-fluid">
        <p><span class="label label-inverse">Tulis deskripsi produk disini : </span></p>
        <textarea name="description" id="description" cols="30" rows="3" class="summernote"><?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('data')->value['description']);?>
</textarea>
      </div>

      </div>
      
      <div class="tab-pane" id="tabGambar" title="Gambar">
      <div class="row-fluid">
        <div class="span6">
          <div class="control-group">
            <label class="control-label" for="images">Gambar utama</label>
            <div class="controls">
              <input type="text" class="form-control validate[required]" id="images" placeholder="url gambar" name="images" onchange="document.getElementById('view-images').src = this.value;" value="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('data')->value['images']);?>
">
              <a class="btn btn-small" href="javascript:browseImage('images')" title="Browse Image"><i class="splashy-image_cultured"></i></a>
              <img id="view-images" class="img-responsive img-thumbnail thumbnail" style="width:150px;height:120px;" src="<?php echo str_replace('[baseurlroot]',$_smarty_tpl->getVariable('baseurlroot')->value,$_smarty_tpl->getVariable('data')->value['images']);?>
" />
            </div>
          </div>
        </div>
        <div class="span6">
          <div class="control-group">
            <label class="control-label" for="images_additional">Gambar tambahan </label>
            <div class="controls">
              <input type="text" class="form-control validate[]" id="images_additional" placeholder="url gambar" >
              <a class="btn btn-small" href="javascript:browseImage('images_additional')" title="Browse Image"><i class="splashy-image_cultured"></i></a>
              <a id="addImages" href="javascript:tambahGambar();" class="btn btn" title="Tambahkan gambar ini"><i class="splashy-add"></i></a>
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
      
      <div class="tab-pane" id="tabLainnya" title="Lainnya">
      <div class="row-fluid">
        <div class="span6">
        <?php $_smarty_tpl->tpl_vars['atribut'] = new Smarty_variable(json_decode($_smarty_tpl->getVariable('data')->value['atribut'],true), null, null);?>
        <?php $_smarty_tpl->tpl_vars['atribut2'] = new Smarty_variable(json_decode($_smarty_tpl->getVariable('data')->value['atribut2'],true), null, null);?>
        <div class="control-group">
          <label for="atribut_name" class="control-label">Nama Atribut ke 1</label>
          <div class="controls">
            <select name="atribut_name" id="atribut_name">
              <option value="" selected="selected">Tidak ada atribut</option>
            <?php  $_smarty_tpl->tpl_vars['attr'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('dataatribut')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['attr']->key => $_smarty_tpl->tpl_vars['attr']->value){
?>  
              <option value="<?php echo ucfirst($_smarty_tpl->tpl_vars['attr']->value);?>
" <?php if ($_smarty_tpl->getVariable('atribut')->value['name']==$_smarty_tpl->tpl_vars['attr']->value){?> selected="selected" <?php }?>><?php echo $_smarty_tpl->tpl_vars['attr']->value;?>
</option>
            <?php }} ?>
            </select>
          </div>
        </div>
        <div class="control-group">
          <label for="atribut_data" class="control-label">Data Atribut ke 1</label>
          <div class="controls">
            <textarea name="atribut_data" id="atribut_data"><?php echo $_smarty_tpl->getVariable('atribut')->value['data'];?>
</textarea>
            <span class="help-block">Gunakan tanda ' ; ' (titik koma) sebagai pemisah </span>
          </div>
        </div>
        
        <div class="control-group">
          <label for="atribut2_name" class="control-label">Nama Atribut ke 2</label>
          <div class="controls">
            <select name="atribut2_name" id="atribut2_name">
              <option value="" selected="selected">Tidak ada atribut</option>
            <?php  $_smarty_tpl->tpl_vars['attr'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('dataatribut')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if ($_smarty_tpl->_count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['attr']->key => $_smarty_tpl->tpl_vars['attr']->value){
?>  
              <option value="<?php echo ucfirst($_smarty_tpl->tpl_vars['attr']->value);?>
" <?php if ($_smarty_tpl->getVariable('atribut2')->value['name']==$_smarty_tpl->tpl_vars['attr']->value){?> selected="selected" <?php }?>><?php echo $_smarty_tpl->tpl_vars['attr']->value;?>
</option>
            <?php }} ?>
            </select>
          </div>
        </div>
        
        <div class="control-group">
          <label for="atribut2_data" class="control-label">Data Atribut ke 2</label>
          <div class="controls">
            <textarea name="atribut2_data" id="atribut2_data"><?php echo $_smarty_tpl->getVariable('atribut2')->value['data'];?>
</textarea>
            <span class="help-block">Gunakan tanda ' ; ' (titik koma) sebagai pemisah </span>
          </div>
        </div>
        
        </div>
        <div class="span6">
        <div class="control-group">
          <label for="tag" class="control-label">Tag</label>
          <div class="controls">
            <textarea name="tag" id="tag"><?php echo $_smarty_tpl->getVariable('data')->value['tag'];?>
</textarea>
            <span class="help-block">Gunakan tanda ' ; ' (titik koma) sebagai pemisah </span>
          </div>
        </div>

        <div class="control-group">
          <label for="setadd" class="control-label">Status</label>
          <div class="controls">
            <select name="status" id="status">
              <option value="Y" <?php if ($_smarty_tpl->getVariable('data')->value['status']=='Y'){?> selected="selected" <?php }?>>Tampilkan produk ini</option>
              <option value="N" <?php if ($_smarty_tpl->getVariable('data')->value['status']=='N'){?> selected="selected" <?php }?>>Jangan tampilkan</option>
            </select>
          </div>
        </div>
        
            <div class="control-group">
              <label for="setadd" class="control-label"></label>
              <div class="controls">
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
  <div class="row-fluid">
      <div class="control-group">
        <div class="controls">
          <button type="submit" class="btn btn-primary" name="btnSubmit">Simpan</button>
          <button type="button" class="btn" onclick="ajaxpage('<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/product', 'Data Produk')" title="View Data"><i class="splashy-view_list"></i></button>
          <span id="loader-form" style="display:none;">Loading, please wait...</span>
        </div>
      </div>
  </div>
  </fieldset>
</form> -->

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


<!-- manipulasi gambar -->
<script>
var autoId = 1;
var jumlah_imgadd=0;
$(document).ready(function(){
  $('.file').change(handleFileSelect);
  $('#myfile').hide();
});

function hapusGambar(rowId){
  var konfirm = confirm("Yakin hapus gambar ini ?");
  if(!konfirm){
    return;
  }
  $('#row_'+rowId).remove();
}

function showUploader(){
	$('#myfile').show();
	$('#preview_wrapper-1').hide();
}

function handleFileSelect(event) {
  var selectedFile = event.target.files[0];
  var formElm = $('#inputform');
  var caller = this.id;
    
  if(selectedFile.type != 'image/jpeg' && selectedFile.type != 'image/png'){
  	$('#inputform')[0].reset();
    alert('File harus berektensi gambar .jpg atau .png');
	return false;
  }
  	var showImage = function(image){
		$('#myfile').hide();
		$('#preview_wrapper-1').show();
		$('#preview_wrapper-1 img').remove();
		$('#images').val(image);
		$('#preview_wrapper-1').append('<img src="'+image+'" class="img-responsive">');
		$('#myfile').val('');
	}
  var appendImage = function(image){	
	$('#preview_additional_image').append('<div class="col-sm-6" id="row_'+autoId+'"><div class="preview_wrapper" id="preview_wrapper_add-'+autoId+'"> <button type="button" class="btn btn-danger btn-xs pull-right" onclick="hapusGambar(\''+autoId+'\')"><i class="fa fa-close"></i>Hapus</button> <img class="img-responsive" src="'+image+'" /> <input type="hidden" name="imgadd['+autoId+']" id="imgadd_'+autoId+'" value="'+image+'" /></div></div>');
	$('#myfile-2').val('');
	autoId++;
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
		  if(caller == 'myfile-2'){
		    appendImage(result.response);
		  }else{
		 	showImage(result.response);  
		  }
		}else{
		  toastr["error"](result.response);
		}
	  }
	});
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
</script>

