<?php
include 'config.php';
?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    
    <link rel="icon" type="image/png" href="http://mjs/lapakcuan/images/favicon-lapkcuan.png" />
    <link rel='shortcut icon' type='image/vnd.microsoft.icon' href='http://mjs/lapakcuan/images/favicon-lapkcuan.png'/>
    <link rel="icon" href='http://mjs/lapakcuan/images/favicon-lapkcuan.png' type="image/x-icon" />
    <link rel="shortcut icon" href='http://mjs/lapakcuan/images/favicon-lapkcuan.png' type="image/x-icon" />

    <title>Lapak Cuan | Lapak Cuan</title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <!-- Bootstrap 3.3.5 -->
    <link rel="stylesheet" href="<?php echo baseurl; ?>/assets/bootstrap/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <!--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">-->
    <link rel="stylesheet" href="<?php echo baseurl; ?>/assets/font-awesome-4.4.0/css/font-awesome.min.css">
    
    <!-- Ionicons -->
    <!--<link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">-->
    <!-- Theme style -->
    <link rel="stylesheet" href="<?php echo baseurl; ?>/assets/dist/css/AdminLTE.min.css">
    <!-- AdminLTE Skins. Choose a skin from the css/skins
         folder instead of downloading all of them to reduce the load. -->
    <link rel="stylesheet" href="<?php echo baseurl; ?>/assets/dist/css/skins/_all-skins.min.css">


    <script src="<?php echo baseurl; ?>/assets/plugins/jQuery/jQuery-2.1.4.min.js"></script>
    <script src="<?php echo baseurl; ?>/assets/js/jquery-migrate-1.2.1.min.js"></script>
    <script src="<?php echo baseurl; ?>/assets/bootstrap/js/bootstrap.min.js"></script>
	<script src="<?php echo baseurl; ?>/assets/plugins/jQuery-Validation-Engine-master/js/jquery.validationEngine.js" type="text/javascript"></script>
<script src="<?php echo baseurl; ?>/assets/plugins/jQuery-Validation-Engine-master/js/languages/jquery.validationEngine-en.js" type="text/javascript"></script>
<script src="<?php echo baseurl; ?>/assets/plugins/toastr/toastr.min.js"></script>

<script src="<?php echo baseurl; ?>/assets/plugins/slimScroll/jquery.slimscroll.min.js"></script>
<script src="<?php echo baseurl; ?>/assets/plugins/fastclick/fastclick.min.js"></script>

<script src="<?php echo baseurl; ?>/assets/js/jquery.number.js"></script>

<script src="<?php echo baseurl; ?>/assets/js/numeral.min.js"></script>

<script src="<?php echo baseurl; ?>/assets/plugins/summernote-master/dist/summernote.custom.js"></script>

<script src="<?php echo baseurl; ?>/assets/plugins/jquery-ui/jquery-ui-1.8.20.custom.min.js"></script>

<script src="<?php echo baseurl; ?>/assets/plugins/chosen_v1.4.2/chosen.jquery.min.js"></script>
<!-- -->

<link rel="stylesheet" href="<?php echo baseurl; ?>/assets/plugins/jQuery-Validation-Engine-master/css/validationEngine.jquery.css" type="text/css"/>

    <!-- AdminLTE App -->
    <!--<script src="<?php echo baseurl; ?>/assets/dist/js/app.min.js"></script>-->
    <!-- AdminLTE for demo purposes -->
    <!--<script src="<?php echo baseurl; ?>/assets/dist/js/demo.js"></script>-->



<!-- toastr notification -->
<link rel="stylesheet" type="text/css" href="<?php echo baseurl; ?>/assets/plugins/toastr/toastr.min.css">


    <!-- SlimScroll -->
    
    <!-- FastClick -->
    


<link href="<?php echo baseurl; ?>/assets/plugins/summernote-master/dist/summernote.css" type="text/css" rel="stylesheet" />
<link href="<?php echo baseurl; ?>/assets/lib/font-awesome-4.4.0/css/font-awesome.min.css" type="text/css" rel="stylesheet" />

<link rel="stylesheet" href="<?php echo baseurl; ?>/assets/plugins/jquery-ui/css/Aristo/Aristo.css" />


<link rel="stylesheet" href="<?php echo baseurl; ?>/assets/plugins/chosen_v1.4.2/chosen.css" type="text/css"/>

<style>
.table thead th {
    background-color: #eaf5f8 !important;
}
.input-150{
width:150px;
display:inline-block;
}
.input-100{
width:100px;
display:inline-block;
}
.angka{
text-align:right;
}
.angka:focus{
text-align:left;
}
.fa-refresh{
animation-duration: 0.5s;
}
.ui-datepicker{
/* harus lebih tinggi dari z-index bootstrap = 1050 */
z-index:1051 !important;
}

</style>

<script>
  var jqxhr = null;
  var activeEditor = null;
  $(document).ready(function(){
    $('.ajaxpage').click(function(){
	  if($(this).parent().hasClass('active')){
	    return false;
	  }
	  $('.ajaxpage').parent().removeClass('active');
	  $(this).parent().addClass('active');
	  
	  var titlePage = $(this).attr('title') + ' - {$allsettings.metatitle}';
	  var urlPage = $(this).attr('href');
	  
	  ajaxpage(urlPage, titlePage)
	  
	  return false;
	});
	
	activateCurrentMenu();
	initEditor();
	initApp();
  });
  function activateCurrentMenu(){
	//-- reset active page then activate current
	$.each($('.ajaxpage'), function(key, value){
	   $(this).parent().removeClass('active');
	   if($(this).attr('href') == document.location.href){
	     $(this).parent().addClass('active');
	   }
	});
  }
  function ajaxpage(urlPage, titlePage){
    if(jqxhr != null){
	  jqxhr.abort();
	}
	$('.formError').remove();
	  jqxhr = $.ajax({
	    type : 'POST',
		url : urlPage,
		beforeSend: function(){
		  $('#contentpage').html('<div class="overlay"><i class="fa fa-refresh fa-spin"></i></div>');
		},
		success: function(response){
		  window.document.title = titlePage;
		  $('#title-page').html(titlePage);
		  window.history.pushState(response, titlePage, urlPage);
		   $('#contentpage').html(response);
		  $('html, body').animate({
		  	scrollTop:0
		  }, 'fast');
		  activateCurrentMenu();
		  initApp();
		  $(document).ready(initApp);
		},
		error: function(){
		  $('#contentpage').html('Error when loading page.');
		}
	  });
  }
/*
window.addEventListener('popstate', function(event) {
  window.location.reload();
  //updateContent(event.state);
});
*/

function initEditor(){
  $('.summernote').summernote({
	  height: 200,
  	  maxHeight: document.body.clientHeight,
	  onImageUpload: function(files) {
        sendFile(files[0], $(this));
      },
	  onFocus: function(event){
	    activeEditor = $(this);
	  }
  });
  $('[data-event="fullscreen"]').click(function(){
    $('.note-editable').css({
		//'height' : document.body.clientHeight+'px'  
	});
  });

}

function browseImage(field_id){
	var url = "{$baseurl}/assets/responsive_filemanager/filemanager/dialog.php?type=1&popup=1&field_id=" + field_id;
	var tinggi = 500;
	var lebar = 900;
	var left = (screen.width / 2) - (lebar / 2);
	var top = (screen.height / 2) - (tinggi / 2);
	var browseWindow = window.open(url, 'Browse Gambar','toolbar=0,scrollbars=1,location=0,statusbar=0,menubar=0,resizable=0,width='+lebar+',height='+tinggi+'top='+top+', left='+left);
	browseWindow.focus();
}
function responsive_filemanager_callback(field_id){
	var url = $('#'+field_id).val();	
	if(activeEditor == null){
	  return;
	}
	if($('.note-image-dialog').hasClass('in')){
		$(activeEditor).summernote("insertImage", url, 'filename');
		$('.modal').modal('hide');
	}
}
function sendFile(file, editor) {
    data = new FormData();
    data.append("file", file);
    $.ajax({
        data: data,
        type: "POST",
        url: "{$baseurl}/uploadimage",
        cache: false,
        contentType: false,
        processData: false,
        success: function(url) {
		  $(editor).summernote("insertImage", url, 'filename');
        }
    });
}  

function initApp(){
  $.validationEngine.defaults.promptPosition = 'topLeft';
  changeposition('topLeft');
 	
  $('.datepicker').datepicker({
    dateFormat : "dd-mm-yy"
  });
  $('.select_chosen').chosen({
	search_contains : true
  });
  $('.select_chosen').trigger('chosen:updated');
  $('.select_chosen').trigger('chzn:updated');	
  $('.angka').number(true, 0);
  $('.angkakoma').number(true, 2);
  $('input').on('click', function(){
    //$(this).select();
  });
  $('.cboxElement img').on('load', function(){
    $(this).parent().attr('title', $(this).attr('src')); 
	$(this).parent().attr('href', $(this).attr('src'));        
  });
}

//-- validation engine
function changeposition(wo) {
			jQuery('input').attr('data-prompt-position',wo);
			jQuery('input').data('promptPosition',wo);
			jQuery('textarea').attr('data-prompt-position',wo);
			jQuery('textarea').data('promptPosition',wo);
			jQuery('select').attr('data-prompt-position',wo);
			jQuery('select').data('promptPosition',wo);
}
</script>
  </head>
  <body class="hold-transition skin-blue sidebar-mini">
    <!-- Site wrapper -->
    <div class="wrapper">

      <header class="main-header">
        <!-- Logo -->
        <a href="<?php echo baseurl; ?>" class="logo">
          <!-- mini logo for sidebar mini 50x50 pixels -->
          <span class="logo-mini">Lap</span>
          <!-- logo for regular state and mobile devices -->
          <span class="logo-lg">Lapak Cuan</span>
        </a>
        <!-- Header Navbar: style can be found in header.less -->
        <nav class="navbar navbar-static-top" role="navigation">
          <!-- Sidebar toggle button-->
          <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
            <span class="sr-only">Toggle navigation</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
          </a>
          
          <div class="navbar-custom-menu">
            <ul class="nav navbar-nav">
              <!-- User Account: style can be found in dropdown.less -->
              <li class="dropdown user user-menu">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                  <img src="http://mjs/lapakcuan/images/logo-lapakcuan.png" class="user-image" alt="User Image">
                  <!-- <img src="<?php echo baseurl; ?>/assets/dist/img/user2-160x160.jpg" class="user-image" alt="User Image"> -->
                  <span class="hidden-xs">Hello, Administrator</span>
                </a>
                <ul class="dropdown-menu">
                  <!-- User image -->
                  <li class="user-header">
                    <img src="http://mjs/lapakcuan/images/logo-lapakcuan.png" class="img-circle img-responsive" alt="User Image">
                    <p>
                      Administrator - admin
                      <small>USERS</small>
                    </p>
                  </li>
                  <!-- Menu Footer-->
                  <li class="user-footer">
                    <div class="pull-left">
                      <a href="<?php echo baseurl; ?>/profile" class="btn btn-default btn-flat">Profile</a>
                    </div>
                    <div class="pull-right">
                      <a href="<?php echo baseurl; ?>/logout" class="btn btn-default btn-flat">Sign out</a>
                    </div>
                  </li>
                </ul>
              </li>
              <!-- Control Sidebar Toggle Button -->
              <li>
                <a href="#" data-toggle="control-sidebar"><i class="fa fa-gears"></i></a>
              </li>
            </ul>
          </div>
        </nav>
      </header>

  <input type="hidden" id="timestamp" name="timestamp" value="March 24, 2016 19:30:56" />
  <script type="text/javascript">
	var currenttime = $('#timestamp').val();
	var montharray = new Array('Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des');
	var serverdate = new Date(currenttime);
	var dayarray = new Array('Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu');

	function padlength(what) {
		var output = (what.toString().length == 1) ? "0" + what : what;
		return output;
	}

	function displaytime() {
		serverdate.setSeconds(serverdate.getSeconds() + 1);
		var hari = dayarray[serverdate.getDay()];
		var tanggal = padlength(serverdate.getDate());
		var bulan = montharray[serverdate.getMonth()];
		var tahun = serverdate.getFullYear();

		//var datestring = montharray[serverdate.getMonth()] + " " + padlength(serverdate.getDate()) + ", " + serverdate.getFullYear();

		var format = 'Selasa, 12-Feb-2014 16:22:20';
		var datestring = hari + ', ' + tanggal + '-' + bulan + '-' + tahun + ' ';
		var timestring = padlength(serverdate.getHours()) + ":" + padlength(serverdate.getMinutes()) + ":" + padlength(serverdate.getSeconds());
		document.getElementById("waktu_server").innerHTML = datestring + " " + timestring;
	}

	$(function() {
		setInterval("displaytime()", 1000);
	});

</script>

      <!-- Left side column. contains the sidebar -->
      <aside class="main-sidebar">
        <!-- sidebar: style can be found in sidebar.less -->
        <section class="sidebar">
          <!-- Sidebar user panel -->
          <div class="user-panel" style="min-height:55px;">
            <div class="pull-left image">
              <img src="http://mjs/lapakcuan/images/logo-lapakcuan.png" class="img-circle img-responsive" alt="User Image">
            </div>
            <div class="pull-left info">
              <p>Administrator</p>
              <a href="#"><i class="fa fa-circle text-success"></i> USERS</a>
            </div>
          </div>
          <!-- search form -->
          <form action="#" method="get" class="sidebar-form" style="text-align:center;color:#fff;background:#000;">
            <div id="waktu_server"></div>
          </form>
          <!-- /.search form -->
          <!-- sidebar menu: : style can be found in sidebar.less -->
          <ul class="sidebar-menu">
            <li class="header">MAIN NAVIGATION</li>
                        <li class="treeview">
              <a href="#">
                <i class="fa fa-cog"></i> <span>Settings</span> <i class="fa fa-angle-left pull-right"></i>
              </a>
              <ul class="treeview-menu">
                              <li><a class="ajaxpage"  title="Dashboard" href="<?php echo baseurl; ?>/dashboard"><i class="fa fa-chevron-right"></i> Dashboard </a></li>
                              <li><a class="ajaxpage"  title="Account Setting" href="<?php echo baseurl; ?>/profile"><i class="fa fa-chevron-right"></i> Account Setting </a></li>
                              <li><a class="ajaxpage"  title="Setting Perusahaan" href="<?php echo baseurl; ?>/setting"><i class="fa fa-chevron-right"></i> Setting Perusahaan </a></li>
                
              </ul>
            </li>
                        <li class="treeview">
              <a href="#">
                <i class="fa fa-list"></i> <span>Produk</span> <i class="fa fa-angle-left pull-right"></i>
              </a>
              <ul class="treeview-menu">
                              <li><a class="ajaxpage"  title="Data Kategori Produk" href="<?php echo baseurl; ?>/catproduct"><i class="fa fa-chevron-right"></i> Data Kategori Produk </a></li>
                              <li><a class="ajaxpage"  title="Data Produk" href="<?php echo baseurl; ?>/product"><i class="fa fa-chevron-right"></i> Data Produk </a></li>
                
              </ul>
            </li>
                        <li class="treeview">
              <a href="#">
                <i class="fa fa-shopping-cart"></i> <span>Transaksi</span> <i class="fa fa-angle-left pull-right"></i>
              </a>
              <ul class="treeview-menu">
                              <li><a class="ajaxpage"  title="Data Agen" href="<?php echo baseurl; ?>/agen"><i class="fa fa-chevron-right"></i> Data Agen </a></li>
                              <li><a class="ajaxpage"  title="Data Customer" href="<?php echo baseurl; ?>/customer"><i class="fa fa-chevron-right"></i> Data Customer </a></li>
                              <li><a class="ajaxpage"  title="Data Payment" href="<?php echo baseurl; ?>/payment"><i class="fa fa-chevron-right"></i> Data Payment </a></li>
                              <li><a class="ajaxpage"  title="Data Transaksi" href="<?php echo baseurl; ?>/transaction"><i class="fa fa-chevron-right"></i> Data Transaksi </a></li>
                              <li><a class="ajaxpage"  title="Data Kurir" href="<?php echo baseurl; ?>/courier"><i class="fa fa-chevron-right"></i> Data Kurir </a></li>
                              <li><a class="ajaxpage"  title="Data Tarif Kurir" href="<?php echo baseurl; ?>/courierrate"><i class="fa fa-chevron-right"></i> Data Tarif Kurir </a></li>
                              <li><a class="ajaxpage"  title="Konfirmasi Pembayaran" href="<?php echo baseurl; ?>/confpayment"><i class="fa fa-chevron-right"></i> Konfirmasi Pembayaran </a></li>
                
              </ul>
            </li>
                        <li class="treeview">
              <a href="#">
                <i class="fa fa fa-list-alt"></i> <span>Laporan</span> <i class="fa fa-angle-left pull-right"></i>
              </a>
              <ul class="treeview-menu">
                              <li><a class="ajaxpage"  title="Laporan Penjualan Barang" href="<?php echo baseurl; ?>/lappenjualanbarang"><i class="fa fa-chevron-right"></i> Laporan Penjualan Barang </a></li>
                
              </ul>
            </li>
                        <li class="treeview">
              <a href="#">
                <i class="fa fa-th"></i> <span>Halaman</span> <i class="fa fa-angle-left pull-right"></i>
              </a>
              <ul class="treeview-menu">
                              <li><a class="ajaxpage"  title="Data Banner" href="<?php echo baseurl; ?>/banner"><i class="fa fa-chevron-right"></i> Data Banner </a></li>
                              <li><a class="ajaxpage"  title="Data Page" href="<?php echo baseurl; ?>/page"><i class="fa fa-chevron-right"></i> Data Page </a></li>
                              <li><a class="ajaxpage"  title="Data Artikel" href="<?php echo baseurl; ?>/article"><i class="fa fa-chevron-right"></i> Data Artikel </a></li>
                              <li><a class="ajaxpage"  title="Data FAQ" href="<?php echo baseurl; ?>/faq"><i class="fa fa-chevron-right"></i> Data FAQ </a></li>
                              <li><a class="ajaxpage"  title="Data Kategori Konten" href="<?php echo baseurl; ?>/catcontent"><i class="fa fa-chevron-right"></i> Data Kategori Konten </a></li>
                              <li><a class="ajaxpage"  title="Data Kategori Galeri" href="<?php echo baseurl; ?>/catgallery"><i class="fa fa-chevron-right"></i> Data Kategori Galeri </a></li>
                              <li><a class="ajaxpage"  title="Data Galeri" href="<?php echo baseurl; ?>/gallery"><i class="fa fa-chevron-right"></i> Data Galeri </a></li>
                              <li><a class="ajaxpage"  title="Data YM" href="<?php echo baseurl; ?>/ym"><i class="fa fa-chevron-right"></i> Data YM </a></li>
                              <li><a class="ajaxpage"  title="Data Menu" href="<?php echo baseurl; ?>/menu"><i class="fa fa-chevron-right"></i> Data Menu </a></li>
                              <li><a class="ajaxpage"  title="Data Rating" href="<?php echo baseurl; ?>/rating"><i class="fa fa-chevron-right"></i> Data Rating </a></li>
                              <li><a class="ajaxpage"  title="Data Voucher" href="<?php echo baseurl; ?>/voucher"><i class="fa fa-chevron-right"></i> Data Voucher </a></li>
                
              </ul>
            </li>
                        <li class="treeview">
              <a href="#">
                <i class="fa fa-user"></i> <span>Otorisasi</span> <i class="fa fa-angle-left pull-right"></i>
              </a>
              <ul class="treeview-menu">
                              <li><a class="ajaxpage"  title="Data Group User" href="<?php echo baseurl; ?>/groupuser"><i class="fa fa-chevron-right"></i> Data Group User </a></li>
                              <li><a class="ajaxpage"  title="Pengaturan Otorisasi" href="<?php echo baseurl; ?>/auth"><i class="fa fa-chevron-right"></i> Pengaturan Otorisasi </a></li>
                              <li><a class="ajaxpage"  title="Data User" href="<?php echo baseurl; ?>/user"><i class="fa fa-chevron-right"></i> Data User </a></li>
                              <li><a class="ajaxpage"  title="Data Modul" href="<?php echo baseurl; ?>/moduleitem"><i class="fa fa-chevron-right"></i> Data Modul </a></li>
                
              </ul>
            </li>
                      </ul>
        </section>
        <!-- /.sidebar -->
      </aside>

      <!-- =============================================== -->

      <!-- Content Wrapper. Contains page content -->
      <div class="content-wrapper">
        <!-- Main content -->
        <section class="content">

          <!-- Default box -->
          <div class="box container">
            <div class="box-body" id="contentpage" style="min-height:565px;">
              <div class="row-fluid">
  <div class="span12">
    <h3 class="heading"><a href="http://izywebstore.com" target="_blank">Mitra Jaya Solusindo</a></h3>
    <dl >
      <dt>Address.</dt>
      <dd>Lantai 2 Blok SS 36 No.7-8 Paladium Mall.</dd>
      <dt>Phone.</dt>
      <dd>+62 821 6864 5151</dd>
      <dt>Email.</dt>
      <dd><a href="mailto:it@mjsolusindo.com">it@mjsolusindo.com</a>, <a href="mailto:support@mjsolusindo.com">support@mjsolusindo.com</a>, <a href="mailto:cs@mjsolusindo.com">cs@mjsolusindo.com</a></dd>
      <dt>Yahoo Messanger.</dt>
      <dd><a href="ymsgr:sendim?izystore01" title="Izy Satu">izystore01</a>, <a href="ymsgr:sendim?izystore02" title="Izy Dua">izystore02</a>, <a href="ymsgr:sendim?izystore03" title="Izy Tiga">izystore03</a></dd>
    </dl>
  </div>
</div>
            </div><!-- /.box-body -->
            <div class="overlay" id="loader-form" style="display:none;"><i class="fa fa-refresh fa-spin"></i></div>
            <div class="overlay" id="loader" style="display:none;"><i class="fa fa-refresh fa-spin"></i></div>
          </div><!-- /.box -->

        </section><!-- /.content -->
      </div><!-- /.content-wrapper -->

      <footer class="main-footer">
        <div class="pull-right hidden-xs">
          <b>Version</b> 1.1.0
        </div>
        <strong>Copyright &copy; 2016 <a target="_blank" href="http://izywebstore.com">izywebstore.com</a>.</strong>
      </footer>

      <!-- Control Sidebar -->
      <aside class="control-sidebar control-sidebar-dark">
        <!-- Create the tabs -->
        
        <!-- Tab panes -->
        <div class="tab-content">
          <!-- Home tab content -->
          <div class="tab-pane" id="control-sidebar-home-tab">
          </div><!-- /.tab-pane -->
          
        </div>
      </aside><!-- /.control-sidebar -->
      <!-- Add the sidebar's background. This div must be placed
           immediately after the control sidebar -->
      <div class="control-sidebar-bg"></div>
    </div><!-- ./wrapper -->





  </body>
</html>
