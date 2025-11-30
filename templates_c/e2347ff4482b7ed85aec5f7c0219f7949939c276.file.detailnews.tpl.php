<?php /* Smarty version Smarty-3.0.8, created on 2016-03-26 15:03:19
         compiled from "E:\xampp-php5.4\htdocs\lapakcuan/templates/lapakcuan-responsive/detailnews.tpl" */ ?>
<?php /*%%SmartyHeaderCode:2776956f642474d59b7-15762144%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'e2347ff4482b7ed85aec5f7c0219f7949939c276' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\lapakcuan/templates/lapakcuan-responsive/detailnews.tpl',
      1 => 1456991492,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '2776956f642474d59b7-15762144',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>

<section class="container" id="maincontent">
    <div class="">
        <ol class="breadcrumb">
          <li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/">Home</a></li>
          <li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/content/news">Berita</a></li>
          <li class="active"><?php echo $_smarty_tpl->getVariable('content')->value['name'];?>
</li>
        </ol>
	</div>
    
    <div class="page-header">
    	<h3><?php echo $_smarty_tpl->getVariable('content')->value['name'];?>
</h3>
    </div>
    <div class="">
    	<i class="glyphicon glyphicon-calendar"></i>
    	<?php echo Helper::namahari_indo($_smarty_tpl->getVariable('content')->value['tanggal']);?>
, 
        <?php echo date('d',strtotime($_smarty_tpl->getVariable('content')->value['tanggal']));?>

        <?php echo Helper::namabulan_indo($_smarty_tpl->getVariable('content')->value['tanggal']);?>

        <?php echo date('Y',strtotime($_smarty_tpl->getVariable('content')->value['tanggal']));?>

    </div>
    
    <div class="" align="justify">
      <?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/sharebutton.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>
   	  <?php echo Helper::fix_content_url($_smarty_tpl->getVariable('content')->value['description']);?>
	
    </div>
</section>


<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>