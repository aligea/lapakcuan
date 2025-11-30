{include file = "templates/{$path_user}/common/header.tpl"}

<section class="container" id="maincontent">
	<div class="page-header">
    	<h3>{$detailpage.title}</h3>
    </div>
    <div class="" align="justify">
      <div class="row animated content-page bounceInUp" style="">
        <div class="col-sm-4 col-sm-offset-1">
          <div class="login-form"><!--login form-->
            <h2>Login to your account</h2>
            <form method="post" name="frmlogin" id="frmlogin" action="{$baseurl}/customer/signin">
              <input type="text" placeholder="Email Address / Username" id="login_username" name="login_username" class="form-control validate[required, custom[email]]">
              <input type="password" placeholder="Password" name="login_password" id="login_password" class="form-control validate[required]">
              <button class="btn btn-default" type="submit">Login</button>
            </form>
          </div>
          <!--/login form-->
          
          <div style="padding-top:50px;" class="login-form">
            <h2>Forgot Password</h2>
            <form method="post" name="frm-forgot" id="frm-forgot" action="{$baseurl}/customer/forgotpassword">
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
            <form name="frmregister" style="display:block;" id="frmregister" action="{$baseurl}/customer/validate">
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
<script src="{$baseurl}/templates/{$path_user}/assets/plugins/validation/js/jquery.validationEngine.js"></script>
<script src="{$baseurl}/templates/{$path_user}/assets/plugins/validation/js/languages/jquery.validationEngine-en.js"></script>
<link rel="stylesheet" type="text/css" href="{$baseurl}/templates/{$path_user}/assets/plugins/validation/css/validationEngine.jquery.css">

<script>
$(document).ready(function(){
initRegistrationForm();
initLoginForm();
initForgetPassForm();
});

function initRegistrationForm(){
  var insertCustomer = function(){
	  $.ajax({
	  	url : '{$baseurl}/customer/insert',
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
		console.log(baseurl+"/{$redirect}");
		//window.location = baseurl+"{$redirect}";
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

{include file = "templates/{$path_user}/common/footer.tpl"}