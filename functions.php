<?php
require_once __DIR__.'/config.php';
function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
function logged_in(){return isset($_SESSION['user']);}
function require_login(){if(!logged_in()){header('Location: login.php');exit;}}
function csrf_field(){if(empty($_SESSION['csrf']))$_SESSION['csrf']=bin2hex(random_bytes(32));echo '<input type="hidden" name="csrf" value="'.e($_SESSION['csrf']).'">';}
function check_csrf(){if($_SERVER['REQUEST_METHOD']==='POST'&&!hash_equals($_SESSION['csrf']??'',$_POST['csrf']??''))exit('Invalid request.');}
function flash($m,$type='success'){$_SESSION['flash']=[$m,$type];}
function page_header($title='Instagram'){
 echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="theme-color" content="#10091d"><title>'.e($title).' | Instagram</title><link rel="stylesheet" href="assets/css/style.css"></head><body>';
 if(logged_in()){
 echo '<header class="top"><a class="logo" href="index.php">Instagram</a><form action="search.php"><input name="q" placeholder="Search people and posts"></form><a class="topuser" href="profile.php">'.e($_SESSION['user']['username']).'</a></header><div class="layout"><nav><a href="index.php">⌂ <span>Home</span></a><a href="explore.php">⌕ <span>Explore</span></a><a href="reels.php">▣ <span>Reels</span></a><a href="messages.php">✉ <span>Messages</span></a><a href="create.php">＋ <span>Create</span></a><a href="profile.php">◉ <span>Profile</span></a><a href="settings.php">⚙ <span>Settings</span></a><a href="logout.php">↪ <span>Log out</span></a></nav><main>';
 }else echo '<main class="auth">';
 if(isset($_SESSION['flash'])){[$m,$t]=$_SESSION['flash'];echo '<p class="notice '.e($t).'">'.e($m).'</p>';unset($_SESSION['flash']);}
}
function page_footer(){echo '</main></div><script src="assets/js/app.js"></script></body></html>';}
function avatar($path){return $path ? e($path) : 'assets/avatar.svg';}
function upload_image($file,$folder='uploads',$max=5242880){if(!$file||$file['error']!==UPLOAD_ERR_OK)return false;$mime=mime_content_type($file['tmp_name']);$types=['image/jpeg'=>'jpg','image/png'=>'png','image/gif'=>'gif','image/webp'=>'webp'];if(!isset($types[$mime])||$file['size']>$max)return false;$name=bin2hex(random_bytes(16)).'.'.$types[$mime];if(!move_uploaded_file($file['tmp_name'],__DIR__.'/'.$folder.'/'.$name))return false;return $folder.'/'.$name;}
