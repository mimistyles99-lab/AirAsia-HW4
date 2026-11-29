<?php require 'includes/auth.php';go(isset($_SESSION['userId'])?'card-list.php':'login.php');
