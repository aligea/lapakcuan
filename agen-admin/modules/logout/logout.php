<?php
$app->get('/logout', function() use ($app){
	unset($_COOKIE);
	unset($_SESSION['login_agen']);
	unset($_SESSION['login_status']);
	session_regenerate_id();
	echo 'please wait...';
	
	$app->redirect(baseurl.'/login');
})->name('novalidate');

?>