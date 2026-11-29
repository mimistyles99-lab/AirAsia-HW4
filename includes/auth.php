<?php
session_start();
function go($url){header('Location: '.$url);exit;}
function require_login(){if(!isset($_SESSION['userId']))go('login.php');}
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function csrf(){return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));}
function token(){echo '<input type="hidden" name="csrf" value="'.e(csrf()).'">';}
function post_only(){if($_SERVER['REQUEST_METHOD']!=='POST'||!hash_equals(csrf(),$_POST['csrf']??'')){http_response_code(400);exit('Invalid request');}}
