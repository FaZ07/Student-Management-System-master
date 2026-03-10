
<title>Install - Student Management System</title>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Bootstrap & Fonts -->
<link href="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<script src="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js"></script>
<script type="text/javascript" src="page/install/js/install_system.js"></script>
<script language="JavaScript" src="layout/site_script.js" type="text/javascript"></script>

<style type="text/css">
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    font-family: 'Inter', sans-serif;
    min-height: 100vh;
    background: linear-gradient(135deg, #0f0c29 0%, #302b63 50%, #24243e 100%);
    background-size: 400% 400%;
    animation: bgShift 12s ease infinite;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
  }

  @keyframes bgShift {
    0%   { background-position: 0% 50%; }
    50%  { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
  }

  .install-wrapper {
    width: 100%;
    max-width: 960px;
    background: rgba(255,255,255,0.06);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border: 1px solid rgba(255,255,255,0.12);
    border-radius: 24px;
    box-shadow: 0 30px 80px rgba(0,0,0,0.4);
    overflow: hidden;
    display: flex;
    min-height: 560px;
  }

  /* Left panel */
  .install-left {
    flex: 0 0 340px;
    background: linear-gradient(160deg, rgba(108,99,255,0.35) 0%, rgba(168,85,247,0.25) 100%);
    border-right: 1px solid rgba(255,255,255,0.08);
    padding: 40px 32px;
    color: #fff;
    display: flex;
    flex-direction: column;
  }

  .install-left .brand-badge {
    display: inline-block;
    background: rgba(255,255,255,0.12);
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    padding: 5px 14px;
    margin-bottom: 20px;
    color: #c4b5fd;
  }

  .install-left h1 {
    font-family: 'Poppins', sans-serif;
    font-size: 1.9rem;
    font-weight: 700;
    line-height: 1.25;
    margin-bottom: 8px;
    background: linear-gradient(90deg, #fff, #c4b5fd);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
  }

  .install-left .sub-text {
    font-size: 13px;
    color: rgba(255,255,255,0.55);
    margin-bottom: 28px;
    line-height: 1.6;
  }

  .install-left .feature-list {
    list-style: none;
    margin: 0;
    padding: 0;
    flex: 1;
  }

  .install-left .feature-list li {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin-bottom: 12px;
    font-size: 13px;
    color: rgba(255,255,255,0.8);
    line-height: 1.5;
  }

  .install-left .feature-list li i {
    color: #a78bfa;
    font-size: 14px;
    margin-top: 2px;
    flex-shrink: 0;
  }

  .install-left .github-btn {
    margin-top: 28px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255,255,255,0.1);
    border: 1px solid rgba(255,255,255,0.2);
    color: #fff;
    padding: 10px 20px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.25s ease;
  }

  .install-left .github-btn:hover {
    background: rgba(255,255,255,0.18);
    color: #fff;
    text-decoration: none;
    transform: translateY(-1px);
  }

  /* Right panel */
  .install-right {
    flex: 1;
    background: rgba(255,255,255,0.03);
    padding: 40px 36px;
    display: flex;
    flex-direction: column;
    justify-content: center;
  }

  #install_body {
    animation: fadeIn 0.35s ease;
  }

  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  /* Install button */
  .btnnext {
    background: linear-gradient(135deg, #6c63ff, #a855f7);
    font-size: 18px;
    font-weight: 700;
    height: 90px;
    width: 90px;
    color: #fff;
    border: none;
    border-radius: 50%;
    cursor: pointer;
    box-shadow: 0 8px 25px rgba(108,99,255,0.45);
    transition: all 0.3s ease;
    font-family: 'Inter', sans-serif;
  }

  .btnnext:hover {
    transform: scale(1.08) translateY(-3px);
    box-shadow: 0 14px 35px rgba(108,99,255,0.55);
  }

  .btnnext-label {
    margin-top: 14px;
    color: rgba(255,255,255,0.6);
    font-size: 14px;
    font-weight: 500;
  }

  /* Form fields */
  .formLabel {
    color: rgba(255,255,255,0.7);
    margin-left: 2px;
    margin-bottom: 6px;
    font-weight: 500;
    font-size: 13px;
    letter-spacing: 0.3px;
  }

  .inputField {
    padding: 11px 14px;
    width: 100%;
    border-radius: 10px;
    font-size: 14px;
    color: #fff;
    border: 1px solid rgba(255,255,255,0.15);
    margin-bottom: 14px;
    background: rgba(255,255,255,0.08);
    font-family: 'Inter', sans-serif;
    transition: all 0.25s ease;
  }

  .inputField::placeholder { color: rgba(255,255,255,0.35); }

  .inputField:focus {
    outline: none;
    border-color: rgba(108,99,255,0.7);
    box-shadow: 0 0 0 3px rgba(108,99,255,0.2);
    background: rgba(255,255,255,0.12);
  }

  /* Register heading */
  .register-heading {
    text-align: center;
    margin-bottom: 24px;
    color: #fff;
    font-weight: 600;
    font-size: 1.3rem;
    font-family: 'Poppins', sans-serif;
  }

  /* Install button in form */
  .btnRegister {
    width: 100%;
    margin-top: 8px;
    border: none;
    border-radius: 12px;
    padding: 13px;
    background: linear-gradient(135deg, #6c63ff, #a855f7);
    color: #fff;
    font-weight: 600;
    font-size: 15px;
    cursor: pointer;
    letter-spacing: 0.3px;
    box-shadow: 0 6px 20px rgba(108,99,255,0.4);
    transition: all 0.25s ease;
    font-family: 'Inter', sans-serif;
  }

  .btnRegister:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 28px rgba(108,99,255,0.5);
  }

  /* Success state */
  .success-icon {
    font-size: 4rem;
    color: #10b981;
    margin-bottom: 16px;
  }

  .success-title {
    font-family: 'Poppins', sans-serif;
    font-size: 1.6rem;
    font-weight: 700;
    color: #fff;
    margin-bottom: 8px;
  }

  .success-detail {
    color: rgba(255,255,255,0.65);
    font-size: 14px;
    margin-bottom: 4px;
  }

  .btn-login {
    margin-top: 20px;
    background: linear-gradient(135deg, #10b981, #059669);
    border: none;
    border-radius: 12px;
    padding: 12px 32px;
    color: #fff;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    box-shadow: 0 6px 20px rgba(16,185,129,0.4);
    transition: all 0.25s ease;
  }

  .btn-login:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 28px rgba(16,185,129,0.5);
    color: #fff;
  }

  /* Responsive */
  @media (max-width: 700px) {
    .install-wrapper { flex-direction: column; }
    .install-left { flex: none; border-right: none; border-bottom: 1px solid rgba(255,255,255,0.08); }
  }
</style>

<div class="install-wrapper">
  <!-- Left Panel -->
  <div class="install-left">
    <span class="brand-badge">Open Source</span>
    <h1>Student Management System</h1>
    <p class="sub-text">By <span style="font-weight:600;color:#c4b5fd;">Mohamed Fazil</span></p>

    <ul class="feature-list">
      <li><i class="fas fa-user-graduate"></i> Add &amp; manage student information</li>
      <li><i class="fas fa-layer-group"></i> Admit students in multiple programs</li>
      <li><i class="fas fa-credit-card"></i> Student payment system</li>
      <li><i class="fas fa-calendar-check"></i> Attendance management system</li>
      <li><i class="fas fa-id-card"></i> Generate student ID cards</li>
      <li><i class="fas fa-book-open"></i> Exam &amp; result management</li>
      <li><i class="fas fa-sms"></i> SMS notifications &amp; reporting</li>
      <li><i class="fas fa-chart-bar"></i> Detailed institute reports</li>
    </ul>


  </div>

  <!-- Right Panel -->
  <div class="install-right">
    <div id="install_body">
      <div style="text-align:center;padding:40px 0;">
        <div class="btnnext" onclick="view_install_page()" style="display:inline-flex;align-items:center;justify-content:center;font-size:16px;">
          <i class="fas fa-rocket" style="margin-right:4px;"></i> Start
        </div>
        <p class="btnnext-label">Click to begin installation</p>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">
  view_install_page();
</script>