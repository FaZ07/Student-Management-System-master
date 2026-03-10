<!--
===============================
  Navbar - Enhanced UI
===============================
-->

<?php 

$name=$login_user['uname'];
$permit_role=($role<=5)?"techserm":"ins";
$chat_due=$chat->get_chat_last_list($permit_role);
$chat_due=($chat_due==0)?"":" <span class='badge' style='background:linear-gradient(135deg,#ef4444,#b91c1c);font-size:10px;padding:3px 6px;border-radius:10px;'>$chat_due</span>";
?>

<script type="text/javascript" src="layout/js/nav_bar_script.js"></script>

<nav class="navbar navbar-default" role="navigation" style="position:relative;">
  <div style="display:flex; align-items:center; width:100%; flex-wrap:wrap; gap:6px;">

    <!-- Left: Toggle + Brand -->
    <div style="display:flex; align-items:center; gap:8px; flex:1; min-width:0;">
      <span onclick="action_side_bar()" class="sidebar-toggle-action">
        <button class="btn_nav_toggle"><i class="fa fa-bars" id="icon_div"></i></button>
      </span>

      <a href="index.php" style="text-decoration:none;">
        <span class="navbar-brand logo_title" style="font-size:1.1em; padding:0 4px;">
          <?php echo $db->site_name; ?>
        </span>
      </a>

      <!-- Quick action buttons -->
      <span class="nev_bar_button_area" style="display:flex; gap:6px; flex-wrap:wrap;">
        <button onclick="student_info_nav_bar()" class="btn_tab">
          <i class="fa fa-fire" style="margin-right:5px; color:#fb923c;"></i> Quick Access
        </button>
        <button onclick="sms_state_nav()" class="btn_tab">
          <i class="fa fa-envelope" style="margin-right:5px; color:#34d399;"></i> SMS Stats
        </button>
        <button onclick="live_chat_nav()" class="btn_tab">
          <i class="fa fa-comments" style="margin-right:5px; color:#60a5fa;"></i> Chat <?php echo "$chat_due"; ?>
        </button>
        <button onclick="sql_editor()" class="btn_tab">
          <i class="fa fa-database" style="margin-right:5px; color:#a78bfa;"></i> SQL Editor
        </button>
      </span>
    </div>

    <!-- Right: User info -->
    <div style="display:flex; align-items:center; gap:10px; flex-shrink:0;">
      <a href="user_info.php?user_id=<?php echo $login_user['id']; ?>" style="text-decoration:none; display:flex; align-items:center; gap:8px; background:rgba(255,255,255,0.08); border:1px solid rgba(255,255,255,0.12); border-radius:12px; padding:6px 12px; transition:all 0.25s ease;" onmouseover="this.style.background='rgba(108,99,255,0.2)'" onmouseout="this.style.background='rgba(255,255,255,0.08)'">
        <img src="<?php echo $login_user['photo']; ?>" width="30" height="30" style="border-radius:50%; object-fit:cover; border:2px solid rgba(167,139,250,0.5);">
        <span style="color:var(--font-color); font-size:13px; font-weight:500; max-width:100px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;"><?php echo $name; ?></span>
      </a>

      <a href="logout.php" style="text-decoration:none; background:rgba(239,68,68,0.15); border:1px solid rgba(239,68,68,0.3); border-radius:10px; padding:7px 12px; color:#fca5a5; font-size:13px; font-weight:500; transition:all 0.25s ease;" onmouseover="this.style.background='rgba(239,68,68,0.25)'" onmouseout="this.style.background='rgba(239,68,68,0.15)'">
        <i class="fa fa-sign-out"></i>
      </a>
    </div>

  </div>
</nav>

<style type="text/css">
@media screen and (max-width: 800px) {
  .nev_bar_button_area {
    display: none !important;
  } 
}

.navbar {
  padding: 8px 16px !important;
}
</style>

<script type="text/javascript">
  function action_side_bar(){
    var div = document.getElementById('content');
    var icon_div = document.getElementById('icon_div');
    var class_name = div.className;
    if(class_name == 'content_with_sidebar'){
      div.className = 'content';
      icon_div.className = 'fa fa-bars';
    }
    else{
      div.className = 'content_with_sidebar';
      icon_div.className = 'fa fa-times';
    }
  }
</script>
<script type="text/javascript" src="layout/js/nav_bar_script.js"></script>
<link rel="stylesheet" type="text/css" href="style/css/nav_bar.css">
