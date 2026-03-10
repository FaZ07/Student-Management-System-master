<?php
$user_name = $login_user['uname'];
$user_email = $login_user['email'];
$id = $login_user['id'];
$photo = $login_user['photo'];
$user_name = $id_card->make_string($user_name, 20);
$user_email = $id_card->make_string($user_email, 24);
?>

<div style="background-color: var(--bg-color); height:100%; position:absolute; width:248px;">
  <div class="sidebar-nav">

    <!-- User profile area -->
    <ul class="side_bar_ul">
      <li class="side-user" style="background:rgba(0,0,0,0.15); border-bottom:1px solid rgba(255,255,255,0.07); padding:16px; height:auto;">
        <div class="user-head" style="display:flex; align-items:center; gap:12px;">
          <a href="user_info.php?user_id=<?php echo $id; ?>" style="flex-shrink:0;">
            <img src="<?php echo $photo; ?>" width="46" height="46"
                 style="border-radius:50%; object-fit:cover; border:2px solid rgba(167,139,250,0.5); box-shadow:0 0 12px rgba(108,99,255,0.3);">
          </a>
          <div style="min-width:0; flex:1;">
            <div>
              <a href="user_info.php?user_id=<?php echo $id; ?>"
                 style="color:#fff; font-weight:600; font-size:13px; text-decoration:none; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; display:block;">
                <?php echo $user_name; ?>
              </a>
            </div>
            <div>
              <a href="user_info.php?user_id=<?php echo $id; ?>"
                 style="color:rgba(167,139,250,0.8); font-size:11px; text-decoration:none; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; display:block;">
                <?php echo $user_email; ?>
              </a>
            </div>
          </div>
        </div>
      </li>

      <!-- Dashboard -->
      <li>
        <a href="index.php" class="nav-header">
          <i class="fa fa-fw fa-dashboard side_bar_icon"></i> Dashboard
        </a>
      </li>

      <!-- Students -->
      <li>
        <a href="javascript:void(0)" data-target=".legal-menu_s" class="nav-header collapsed" data-toggle="collapse">
          <i class="fa fa-mortar-board side_bar_icon"></i> Students
          <i class="fa fa-collapse" style="float:right; margin-right:12px;"></i>
        </a>
      </li>
      <li>
        <ul class="legal-menu_s nav nav-list collapse">
          <li><a href="student_list.php"><span class="fa fa-caret-right"></span> Student List</a></li>
          <li><a href="add_student.php"><span class="fa fa-caret-right"></span> Add Student</a></li>
          <li><a href="attend.php"><span class="fa fa-caret-right"></span> Attendance</a></li>
        </ul>
      </li>

      <?php if($user_permit < 8): ?>

      <!-- Batch -->
      <li><a href="batch_list.php" class="nav-header"><i class="fa fa-outdent side_bar_icon"></i> Batch</a></li>

      <!-- Program -->
      <li><a href="program_list.php" class="nav-header"><i class="fa fa-renren side_bar_icon"></i> Program</a></li>

      <!-- Subject -->
      <li><a href="subject_list.php" class="nav-header"><i class="fa fa-fw fa-book side_bar_icon"></i> Subject</a></li>

      <!-- Exam -->
      <li>
        <a href="javascript:void(0)" data-target=".result" class="nav-header collapsed" data-toggle="collapse">
          <i class="fa fa-th-list side_bar_icon"></i> Exam
          <i class="fa fa-collapse" style="float:right; margin-right:12px;"></i>
        </a>
      </li>
      <li>
        <ul class="result nav nav-list collapse">
          <li><a href="exam_list.php"><span class="fa fa-caret-right"></span> Exam List</a></li>
          <li><a href="result.php"><span class="fa fa-caret-right"></span> Show Result</a></li>
          <li><a href="add_result.php"><span class="fa fa-caret-right"></span> Add Result</a></li>
        </ul>
      </li>

      <!-- Notice -->
      <li>
        <a href="javascript:void(0)" data-target=".notice" class="nav-header collapsed" data-toggle="collapse">
          <i class="fa fa-bullhorn side_bar_icon"></i> Notice
          <i class="fa fa-collapse" style="float:right; margin-right:12px;"></i>
        </a>
      </li>
      <li>
        <ul class="notice nav nav-list collapse">
          <li><a href="notice_list.php"><span class="fa fa-caret-right"></span> Notice List</a></li>
        </ul>
      </li>

      <!-- User -->
      <li>
        <a href="javascript:void(0)" data-target=".user" class="nav-header collapsed" data-toggle="collapse">
          <i class="fa fa-fw fa-user side_bar_icon"></i> User
          <i class="fa fa-collapse" style="float:right; margin-right:12px;"></i>
        </a>
      </li>
      <li>
        <ul class="user nav nav-list collapse">
          <li><a href="user_list.php"><span class="fa fa-caret-right"></span> User List</a></li>
        </ul>
      </li>

      <!-- Account -->
      <li>
        <a href="javascript:void(0)" data-target=".account" class="nav-header collapsed" data-toggle="collapse">
          <i class="fa fa-rupee side_bar_icon"></i> Account
          <i class="fa fa-collapse" style="float:right; margin-right:12px;"></i>
        </a>
      </li>
      <li>
        <ul class="account nav nav-list collapse">
          <li><a href="account.php?type=expence"><span class="fa fa-caret-right"></span> Add Expense</a></li>
          <li><a href="account.php?type=income"><span class="fa fa-caret-right"></span> Add Income</a></li>
        </ul>
      </li>

      <!-- Report -->
      <li>
        <a href="javascript:void(0)" data-target=".report" class="nav-header collapsed" data-toggle="collapse">
          <i class="fa fa-file-text-o side_bar_icon"></i> Report
          <i class="fa fa-collapse" style="float:right; margin-right:12px;"></i>
        </a>
      </li>
      <li>
        <ul class="report nav nav-list collapse">
          <li><a href="report.php?type=payment_report"><span class="fa fa-caret-right"></span> Payment Report</a></li>
          <li><a href="report.php?type=expence_report"><span class="fa fa-caret-right"></span> Expense Report</a></li>
          <li><a href="report.php?type=income_report"><span class="fa fa-caret-right"></span> Income Report</a></li>
          <li><a href="report.php?type=profit_report"><span class="fa fa-caret-right"></span> Profit Report</a></li>
          <li><a href="report.php?type=attendence_report"><span class="fa fa-caret-right"></span> Attendance Report</a></li>
        </ul>
      </li>

      <!-- SMS -->
      <li>
        <a href="javascript:void(0)" data-target=".sms" class="nav-header collapsed" data-toggle="collapse">
          <i class="fa fa-envelope-o side_bar_icon"></i> SMS
          <i class="fa fa-collapse" style="float:right; margin-right:12px;"></i>
        </a>
      </li>
      <li>
        <ul class="sms nav nav-list collapse">
          <li><a href="sms_dashboard.php"><span class="fa fa-caret-right"></span> SMS Dashboard</a></li>
          <li><a href="pending_sms_list.php"><span class="fa fa-caret-right"></span> Pending SMS (<?php echo count($sms->get_pending_sms_list()); ?>)</a></li>
        </ul>
      </li>

      <!-- Settings -->
      <li>
        <a href="javascript:void(0)" data-target=".setting" class="nav-header collapsed" data-toggle="collapse">
          <i class="fa fa-cogs side_bar_icon"></i> Setting
          <i class="fa fa-collapse" style="float:right; margin-right:12px;"></i>
        </a>
      </li>
      <li>
        <ul class="setting nav nav-list collapse">
          <li><a href="setting.php"><span class="fa fa-caret-right"></span> General Setting</a></li>
        </ul>
      </li>

      <?php endif; ?>
    </ul>

  </div>
</div>

<style type="text/css">
  .side_bar_ul a {
    text-decoration: none;
  }

  .side_bar_icon {
    background: linear-gradient(135deg, rgba(108,99,255,0.22), rgba(168,85,247,0.18)) !important;
    color: #a78bfa !important;
    margin-right: 10px;
    font-size: 13px;
    width: 28px;
    height: 28px;
    line-height: 28px !important;
    text-align: center !important;
    border-radius: 7px;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    flex-shrink: 0;
    transition: all 0.25s ease;
  }

  .nav-header:hover .side_bar_icon {
    background: linear-gradient(135deg, rgba(108,99,255,0.5), rgba(168,85,247,0.4)) !important;
    transform: scale(1.1);
  }

  .side_bar_ul {
    color: var(--font-color);
    opacity: 0.95;
  }
</style>