<?php /* Smarty version Smarty-3.0.8, created on 2016-04-13 14:09:23
         compiled from "templates/lapakcuan-responsive/common/footer.tpl" */ ?>
<?php /*%%SmartyHeaderCode:11912570df0a3072925-47408841%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '4596a72c25143461f31ebb009f34bdece017d708' => 
    array (
      0 => 'templates/lapakcuan-responsive/common/footer.tpl',
      1 => 1460531231,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '11912570df0a3072925-47408841',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>

<section class="bgmerahmuda" id="socialmedia_wrapper">
  <div class="container">
    <div class="row">
        <div class="col-sm-6"><img class="img-responsive animated fadeIn logo" src="<?php echo $_smarty_tpl->getVariable('logo')->value;?>
" alt="logo of <?php echo $_smarty_tpl->getVariable('allsettings')->value['nama'];?>
"></div>
        <div class="col-sm-6">
            <div class="">Temukan kami di jejaring sosial :</div>
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-6">
                    <?php if (($_smarty_tpl->getVariable('datasetting')->value['facebook']!='')){?><a href="<?php echo $_smarty_tpl->getVariable('datasetting')->value['facebook'];?>
" title="facebook" target="_blank"><img src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/social/fb.png" alt="facebook"></a><?php }?>
                    <?php if (($_smarty_tpl->getVariable('datasetting')->value['twitter']!='')){?><a href="<?php echo $_smarty_tpl->getVariable('datasetting')->value['twitter'];?>
" title="twitter" target="_blank"><img src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/social/tw.png"  alt="twitter"></a><?php }?>
                    <?php if (($_smarty_tpl->getVariable('datasetting')->value['google']!='')){?><a href="<?php echo $_smarty_tpl->getVariable('datasetting')->value['google'];?>
" title="google" target="_blank"><img src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/social/gg.png" alt="google" ></a><?php }?>
                    <?php if (($_smarty_tpl->getVariable('allsettings')->value['instagram']!='')){?><a href="<?php echo $_smarty_tpl->getVariable('allsettings')->value['instagram'];?>
" title="instagram" target="_blank"><img src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/social/in.png" alt="instagram"></a><?php }?>
                </div>
               
                <!-- <img class="img-responsive" usemap="#sosiallapak" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/social/fb.png" /> -->
            </div>
            
        </div>
  	</div>
  </div>
</section>

<section class="container">
  <div class="row" id="">
    <div class="col-md-3">
    	<a href="#form-contact"  class="btn btn-block btn-danger">
    		<i class="glyphicon glyphicon-envelope"></i> Kontak Kami
        </a>
    	<a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/page/panduan-lapak-cuan" title="Klik untuk melihat panduan" class="btn btn-block btn-default">
    		<i class="glyphicon glyphicon-book"></i> Panduan <?php echo $_smarty_tpl->getVariable('setting')->value['nama'];?>

        </a>
    	<a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/page/panduan-keamanan" title="Klik untuk melihat tips keamanan " class="btn btn-block btn-default">
    		<i class="glyphicon glyphicon-globe"></i> Panduan Keamanan
        </a>
    </div>
    <div class="col-md-6">
    	<div class="row" id="wrapper_navlinkbawah">
        	<div class="col-xs-4">
            	<div class="judul"><?php echo $_smarty_tpl->getVariable('setting')->value['nama'];?>
</div>
                <ul>
                	<li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/page/about">Tentang Kami</a></li>
                    <li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/page/aturan-penggunaan">Aturan Penggunaan</a></li>
                    <li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/page/kebijakan-privasi">Kebijakan Privasi</a></li>
                    <li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/page/berita-dan-pengunguman">Berita &amp; Pengumuman</a></li>
                </ul>
            </div>
            <div class="col-xs-4">
            	<div class="judul">Pembeli</div>
                <ul>
                	<li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/page/cara-belanja">Cara Belanja</a></li>
                    <li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/page/pembayaran">Pembayaran</a></li>
                    <li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/page/jaminan-aman">Jaminan Aman</a></li>
                    <li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/page/tips-belanja">Tips Belanja</a></li>
                </ul>
            
            </div>
            <div class="col-xs-4">
            	<div class="judul">Mitra Kami</div>
                <ul>
                	<li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/page/cara-berjualan">Cara Berjualan</a></li>
                    <li><a href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/page/tips-berjualan">Tips Berjualan</a></li>
                </ul>
            </div>
        </div>
    </div>
    <div class="col-md-3">
      <div class="row" id="callcenter_wrapper">
      	<div class="col-xs-2 text-right"><div class="glyphicon glyphicon-earphone"></div></div>
        <div class="col-xs-10">
            <div class="phone"><?php echo $_smarty_tpl->getVariable('setting')->value['telpon'];?>
</div>
            <div class="">Call center kami siap membantu Anda 24 jam</div>
        </div>
        <div align="center"><img class="img-responsive" src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/img/meme-callcenter.png" /></div>
      </div>
    </div>
  </div>
</section>

<footer class="bgmerahmuda" id="footer">
    <div class="container">
      <div class="row">
        <div class="col-xs-6">Copyright &copy; <?php echo date('Y');?>
 <?php echo $_smarty_tpl->getVariable('setting')->value['nama'];?>
. All rights reserved.</div>
        <div class="col-xs-6 text-right">Powered  by <span><a target="_blank" href="http://izywebstore.com">IzywebStore.com</a></span></div>
      </div>
    </div>
</footer>

<?php echo $_smarty_tpl->getVariable('allsettings')->value['script_body'];?>

</body>
</html>
