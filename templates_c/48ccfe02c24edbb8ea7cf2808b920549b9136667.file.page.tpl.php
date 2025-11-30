<?php /* Smarty version Smarty-3.0.8, created on 2016-03-23 19:47:25
         compiled from "E:\xampp-php5.4\htdocs\lapakcuan/templates/lapakcuan-responsive/page.tpl" */ ?>
<?php /*%%SmartyHeaderCode:2542256f2905d4fe5d8-67545829%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '48ccfe02c24edbb8ea7cf2808b920549b9136667' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\lapakcuan/templates/lapakcuan-responsive/page.tpl',
      1 => 1456991112,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '2542256f2905d4fe5d8-67545829',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>

<section class="container" id="maincontent">
	<div class="page-header">
    	<h3><?php echo $_smarty_tpl->getVariable('detailpage')->value['title'];?>
</h3>
    </div>
    <div class="" align="justify">
    	<?php echo Helper::fix_content_url($_smarty_tpl->getVariable('detailpage')->value['content']);?>

    </div>
</section>


<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>