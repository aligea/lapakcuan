<?php /* Smarty version Smarty-3.0.8, created on 2016-04-04 14:23:16
         compiled from "E:\xampp-php5.4\htdocs\lapakcuan/templates/lapakcuan-responsive/signin.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1020057021664d71f59-91144370%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '32bedf030ef53a458c5c321c6eea88075a9ce419' => 
    array (
      0 => 'E:\\xampp-php5.4\\htdocs\\lapakcuan/templates/lapakcuan-responsive/signin.tpl',
      1 => 1459754584,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1020057021664d71f59-91144370',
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
      <div class="row animated content-page bounceInUp" style="">
        <div class="col-sm-4 col-sm-offset-1">
          <div class="login-form"><!--login form-->
            <h2>Login to your account</h2>
            <form method="post" name="frmlogin" id="frmlogin" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/customer/signin">
              <input type="text" placeholder="Email Address / Username" id="login_username" name="login_username" class="form-control validate[required, custom[email]]">
              <input type="password" placeholder="Password" name="login_password" id="login_password" class="form-control validate[required]">
              <button class="btn btn-default" type="submit">Login</button>
            </form>
          </div>
          <!--/login form-->
          
          <div style="padding-top:50px;" class="login-form">
            <h2>Forgot Password</h2>
            <form method="post" name="frm-forgot" id="frm-forgot" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/customer/forgotpassword">
              <input type="text" placeholder="Enter your email address" id="forgot_username" name="forgot_username" class="form-control validate[required, custom[email]]">
              <button class="btn btn-default" type="submit">Submit</button>
            </form>
          </div>
        </div>
        <div class="col-sm-1">
          <h2 class="or">OR</h2>
        </div>
        <div class="col-sm-4">
          <div class="signup-form"><!--sign up form-->
            <h2>New User Signup!</h2>
            <form name="frmregister" style="display:block;" id="frmregister" action="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/customer/validate">
              <input type="text" placeholder="Full Name" class="form-control validate[required] txtinput" id="nama" name="nama">
              <input type="text" placeholder="Email address" class="form-control validate[required, custom[email]] txtinput" id="username" name="username">
              <input type="text" placeholder="Address" class="form-control validate[required] txtinput" id="alamat" name="alamat">
              <input type="text" placeholder="Town" class="form-control validate[required] txtinput" id="kota" name="kota">
              <input type="text" placeholder="Postal Code" class="form-control validate[required] txtinput" id="kodepos" name="kodepos">
              <input type="text" placeholder="Telephone" class="form-control validate[required] txtinput" id="phone" name="phone">
              <input type="password" placeholder="Password" class="form-control validate[required, minSize[6]] txtinput" id="password" name="password">
              <input type="password" placeholder="Confirm Password" class="form-control validate[required] txtinput" id="password2" name="password2">
              <button id="simpan" class="btn btn-default" type="submit">Signup</button>
            </form>
            <fieldset style="display:none;" class="robotoCondensed" id="registrasiSukses">
              <strong>Thank you,</strong> your registration successfully. Our systems have been sent notification to your email address.
            </fieldset>
          </div>
          <!--/sign up form--> 
        </div>
      </div>
    </div>
</section>
<!-- validation engine -->
<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/validation/js/jquery.validationEngine.js"></script>
<script src="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/validation/js/languages/jquery.validationEngine-en.js"></script>
<link rel="stylesheet" type="text/css" href="<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/templates/<?php echo $_smarty_tpl->getVariable('path_user')->value;?>
/assets/plugins/validation/css/validationEngine.jquery.css">

<script>
$(document).ready(function(){
initRegistrationForm();
initLoginForm();
initForgetPassForm();
});

function initRegistrationForm(){
  var insertCustomer = function(){
	  $.ajax({
	  	url : '<?php echo $_smarty_tpl->getVariable('baseurl')->value;?>
/customer/insert',
		type: 'POST',
		data : $('#frmregister').serialize(),
		beforeSend:function(){
			disableThisForm($('#frmregister'));
		},
		complete : function(){
			activateThisForm($('#frmregister'));
		},
		error : function(respon){
		  toastr["error"](respon);
		},
		success: function(response){
			var result = $.trim(response);
			if(result == 'OK'){
				toastr["success"]('Akun anda berhasil didaftarkan.');
				$("#frmregister").css("display", "none");
				$("#registrasiSukses").css("display", "block");
			}else{
				toastr["error"](result);
			}
		}
	  
	  });  
  }
  $("#frmregister").validationEngine({
    ajaxFormValidation : true,
	ajaxFormValidationMethod : 'POST',
	onBeforeAjaxFormValidation : function(formElm){
	  disableThisForm(formElm);
	},
	onAjaxFormComplete : function(status, form, json, options){
	  activateThisForm(form);
	  
	  //-- tampilkan pesan error nya.
	  $.each(json, function(key, value){
	  	if(value[1] == false){
		  toastr["error"](value[2]);
		}
	  });
	  
	  if(status === true){
		  return insertCustomer();
      	/*
		toastr["success"]('Akun anda berhasil didaftarkan.');
      	$("#frmregister").css("display", "none");
      	$("#registrasiSukses").css("display", "block");
		*/
		// window.location = baseurl;
	  }
	}
  });
}
function initLoginForm(){
  $("#frmlogin").validationEngine({
    ajaxFormValidation : true,
	ajaxFormValidationMethod : 'POST',
	onBeforeAjaxFormValidation : function(formElm){
	  disableThisForm(formElm);
	},
	onAjaxFormComplete : function(status, form, json, options){
	  activateThisForm(form);
	  
	  //-- tampilkan pesan error nya.
	  $.each(json, function(key, value){
	  	if(value[1] == false){
		  toastr["error"](value[2]);
		}
	  });
	  
	  if(status === true){
	    toastr["success"]('Anda berhasil login.');
		console.log(baseurl+"/<?php echo $_smarty_tpl->getVariable('redirect')->value;?>
");
		//window.location = baseurl+"<?php echo $_smarty_tpl->getVariable('redirect')->value;?>
";
		if(parseInt($('#jlhbarang').html()) > 0){
			window.location = baseurl+'/cart.html';
		}else{
			window.location = baseurl+'/product-list';
		}
	  }
	}
  });
 }
function initForgetPassForm(){
  $("#frm-forgot").validationEngine({
    ajaxFormValidation : true,
	ajaxFormValidationMethod : 'POST',
	onBeforeAjaxFormValidation : function(formElm){
	  disableThisForm(formElm);
	},
	onAjaxFormComplete : function(status, form, json, options){
	  activateThisForm(form);
	  
	  //-- tampilkan pesan error nya.
	  $.each(json, function(key, value){
	  	if(value[1] == false){
		  toastr["error"](value[2]);
		}
	  });
	  
	  if(status === true){
	    toastr["success"]('Silahkan cek email anda.');
	  }
	}
  });
}

</script>

<?php $_template = new Smarty_Internal_Template("templates/".($_smarty_tpl->getVariable('path_user')->value)."/common/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate(); $_template->rendered_content = null;?><?php unset($_template);?>