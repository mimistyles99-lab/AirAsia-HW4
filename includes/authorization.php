<?php
require_once __DIR__.'/auth.php';
function role($r){require_login();if($_SESSION['role']!==$r){http_response_code(403);exit('Access denied');}}
