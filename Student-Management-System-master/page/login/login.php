<?php 

include "config/config.php";
include "layout/header_lib.php";
$db=new database();
?>

<link rel="stylesheet" type="text/css" href="page/login/style/style.css">
<script type="text/javascript" src="page/login/js/script.js"></script>
<script type="text/javascript" src="page/login/js/ajax.js"></script>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Student Management System Login">
  <title>Login &mdash; <?php echo $db->site_name; ?></title>
</head>

<body>
<!-- Particle background -->
<div id="particles-js"></div>

<!-- Centered container -->
<div style="min-height:100vh; display:flex; align-items:center; justify-content:center; padding:20px; position:relative; z-index:10;">

  <div id="login-box">
    <!-- Header strip -->
    <div class="header_box">
      <i class="fa fa-graduation-cap" style="margin-right:8px;"></i>
      Student Management Portal
    </div>

    <!-- Logo / System name -->
    <div class="logo" style="padding:28px 30px 0 30px; text-align:center;">
      <div style="width:64px; height:64px; border-radius:50%; background:linear-gradient(135deg,#6c63ff,#a855f7); display:flex; align-items:center; justify-content:center; margin:0 auto 14px; box-shadow:0 8px 24px rgba(108,99,255,0.4);">
        <i class="fa fa-university" style="font-size:26px; color:#fff;"></i>
      </div>
      <h1 class="logo-caption"><?php echo $db->site_name; ?></h1>
      <p style="color:rgba(255,255,255,0.5); font-size:13px; margin-top:6px; margin-bottom:0;">Sign in to your account</p>
    </div>

    <!-- Loader -->
    <div id="loader_area" style="display: none; padding:20px 30px; text-align:center;">
      <?php 
        // inline loader
        echo '<div class="lds-css ng-scope"><div style="width:100%;height:100%" class="lds-ellipsis"><div><div></div></div><div><div></div></div><div><div></div></div><div><div></div></div><div><div></div></div></div></div>';
      ?>
    </div>

    <!-- Login form -->
    <div class="controls" id="login_body">
      <!-- Error box -->
      <div id="error_msg" class="error_msg" style="display: none;">
        <i class="fa fa-exclamation-circle error_icon"></i>
        <span id="error_msg_text"></span>
      </div>

      <div class="input-container">
        <span class="icon"><i class="fa fa-user"></i></span>
        <input class="input-field" autocomplete="off" type="text" placeholder="Username" id="uname" name="uname">
      </div>

      <div class="input-container">
        <span class="icon"><i class="fa fa-lock"></i></span>
        <input class="input-field" type="password" id="pass" name="pass" placeholder="Password">
      </div>

      <button type="submit" id="login_btn" onclick="login()" name="login"
              class="btn btn-default btn-block btn-custom"
              style="font-size:16px; margin-top:16px; position:relative; overflow:hidden;">
        <i class="fa fa-sign-in" style="margin-right:8px;"></i> Sign In
      </button>
    </div>

    <!-- Footer -->
    <div class="footer_login">
      Student Management System
    </div>
  </div>

</div>

</body>
</html>