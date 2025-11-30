<?php /* Smarty version Smarty-3.0.8, created on 2016-03-31 11:05:20
         compiled from "E:\xampp-php5.4\htdocs\lapakcuan/templates/lapakcuan-responsive/login_warning.tpl" */ ?>
<?php /*%%SmartyHeaderCode:649756fca20073a433-15649527%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'f69b5e26d388107819df3dcf1cc10cd8a848f760' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\lapakcuan/templates/lapakcuan-responsive/login_warning.tpl',
      1 => 1459396704,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '649756fca20073a433-15649527',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>
      <section class="container" id="maincontent">
        <div class="page-header">
            <h3>Silahkan Login terlebih dahulu!</h3>
        </div>
        <div style="min-height:250px">
          <p>Anda harus <a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/customer/signin.html?redirect=<?php echo $_smarty_tpl->getVariable('redirect')->value;?>
" title="">login</a> terlebih dahulu untuk melanjutkan. Jika bukan member , silahkan mendaftar terlebih dahulu.</p>
        </div>
    </section>
<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>

