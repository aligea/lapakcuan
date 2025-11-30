<?php
session_start();

require 'config.php';
require 'libraries/class/izyredbean.php';
require 'libraries/Slim-2.6.2/Slim/Slim.php';
//require 'libraries/helpers/HelperFunctions.php';
require 'modules/app-module.php';

function initModul(){
    $app = \Slim\Slim::getInstance();
    $path = explode('/', $app->request()->getResourceUri());
    $folderpath = basepath.'/modules/'.$path[1]; 
    if(!is_dir($folderpath)){
        return;
    }
    $foldertarget = scandir($folderpath);
    foreach ($foldertarget as $file) {
        if(pathinfo($file, PATHINFO_EXTENSION) == 'php'){
            include_once $folderpath.DIRECTORY_SEPARATOR.$file;
        }
    }
}
function initHelper(){
    $app = \Slim\Slim::getInstance();
    $path = explode('/', $app->request()->getResourceUri());
    $folderpath = basepath.'/libraries/helpers';
    $foldertarget = scandir($folderpath);
    foreach ($foldertarget as $file) {
        if(pathinfo($file, PATHINFO_EXTENSION) == 'php'){
            include_once $folderpath.DIRECTORY_SEPARATOR.$file;
        }
    }
}
$app = new \Slim\Slim();

$app->config('debug', false);
$app->log->setEnabled(false);
$app->error(function (\Exception $e) use ($app) {
    $app->halt(500, $e->getMessage());
});

$app->hook('slim.before', 'initApp');
$app->hook('slim.before', 'initHelper');
$app->hook('slim.before', 'initModul');
$app->hook('slim.before.dispatch', 'authLoginUser');


//-- load module yang di request
/*$path = explode('/', $app->request()->getResourceUri());
$module_folder = basepath.'/modules/'.$path[1];
if(is_dir($module_folder)){
	//echo $module_folder;
	$filelist = scandir($module_folder);
	foreach ($filelist as $file) {
		if(pathinfo($file, PATHINFO_EXTENSION) == 'php'){
			include_once $module_folder.'/'.$file;
		}
	}	
}*/

$app->map('/uploadimage', function(){
    $nama = 'private';
    $parent_dir = realpath(basepath.'/..');
    $target_dir = $parent_dir."/$nama/".$_SESSION['login_agen']['id'];
    if(!is_dir($parent_dir."/".$nama)){
        mkdir($parent_dir."/".$nama);
    }
    if(!is_dir($target_dir)){
        mkdir($target_dir);
    }
    //$filename = pathinfo($_FILES['file']['name'], PATHINFO_FILENAME);
    $filename1 = md5(pathinfo($_FILES['file']['name'], PATHINFO_FILENAME));
    $ext = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
    $filename = substr(md5($ext), -4).substr(md5($filename1), -4);

    $target_file = $target_dir.'/'.$filename.'.'.$ext;
    if(move_uploaded_file($_FILES["file"]["tmp_name"], $target_file)){
        $result['status'] = 'OK';
        $result['response'] =  str_replace($parent_dir, baseurlroot, $target_file);
    }else{
        $result['status'] = 'error';
        $result['image'] =  'Sorry, there was an error uploading your file.';
    }  
    echo json_encode($result);
})->via('POST')->name('novalidate');



$app->run();
?>