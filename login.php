<?php
session_start();


 require_once  'db_connect.php';


$error = '';
$success = '';
$show_forgot_modal = false;
$old_input = [
    'email_or_contact' => ''
];

function get_post($key) {
    return isset($_POST[$key]) ? trim($_POST[$key]) : '';
}

function insert_audit_log($conn, $user_type, $user_id, $action_type, $description) {
    $stmt = $conn->prepare("INSERT INTO audit_logs (user_type, user_id, action_type, description, ip_address, user_agent) VALUES (?, ?, ?, ?, ?, ?)");
    if (!$stmt) return;

    $ip_address = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
    $user_id = $user_id ?? 0; 

    $stmt->bind_param("sissss", $user_type, $user_id, $action_type, $description, $ip_address, $user_agent);
    $stmt->execute();
    $stmt->close();
}

/*
|----------------------------------------------------------
| HANDLE PASSWORD RESET (Email-only method)
| - Form sets hidden field reset_password = 1
| - User supplies email, new_password, confirm_password
| - This updates either admin OR customer table if email exists
|----------------------------------------------------------
*/
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['reset_password'])) {

    $reset_email = get_post('reset_email');
    $new_password = get_post('new_password');
    $confirm_password = get_post('confirm_password');

    // Basic validation
    if ($reset_email === '' || $new_password === '' || $confirm_password === '') {
        $error = "Please fill in all reset fields.";
        $show_forgot_modal = true;
    } elseif ($new_password !== $confirm_password) {
        $error = "Passwords do not match.";
        $show_forgot_modal = true;
    } else {
        $hashed = password_hash($new_password, PASSWORD_DEFAULT);

        // Try update admin by email
        $check_admin = $conn->prepare("SELECT admin_id, first_name, last_name FROM admin WHERE email = ?");
        if ($check_admin) {
            $check_admin->bind_param("s", $reset_email);
            $check_admin->execute();
            $res_admin = $check_admin->get_result();

            if ($res_admin && $res_admin->num_rows > 0) {
                $admin = $res_admin->fetch_assoc();
                $admin_id = $admin['admin_id'];

                $update_admin = $conn->prepare("UPDATE admin SET password = ? WHERE admin_id = ?");
                if ($update_admin) {
                    $update_admin->bind_param("si", $hashed, $admin_id);
                    if ($update_admin->execute()) {
                        insert_audit_log($conn, "ADMIN", $admin_id, "PASSWORD_RESET", "Admin {$admin['first_name']} {$admin['last_name']} reset password via Forgot Password.");
                        $success = "Password updated successfully. You may now log in.";
                    } else {
                        $error = "Failed to update password. Try again later.";
                        $show_forgot_modal = true;
                    }
                    $update_admin->close();
                } else {
                    $error = "System error (update).";
                    $show_forgot_modal = true;
                }
                $check_admin->close();
            } else {
                // Not admin - check customer by email
                $check_admin->close();
                $check_cust = $conn->prepare("SELECT customer_id, first_name, last_name FROM customer WHERE email = ?");
                if ($check_cust) {
                    $check_cust->bind_param("s", $reset_email);
                    $check_cust->execute();
                    $res_cust = $check_cust->get_result();

                    if ($res_cust && $res_cust->num_rows > 0) {
                        $cust = $res_cust->fetch_assoc();
                        $cust_id = $cust['customer_id'];

                        $update_cust = $conn->prepare("UPDATE customer SET password = ? WHERE customer_id = ?");
                        if ($update_cust) {
                            $update_cust->bind_param("si", $hashed, $cust_id);
                            if ($update_cust->execute()) {
                                insert_audit_log($conn, "CUSTOMER", $cust_id, "PASSWORD_RESET", "Customer {$cust['first_name']} {$cust['last_name']} reset password via Forgot Password.");
                                $success = "Password updated successfully. You may now log in.";
                            } else {
                                $error = "Failed to update password. Try again later.";
                                $show_forgot_modal = true;
                            }
                            $update_cust->close();
                        } else {
                            $error = "System error (update).";
                            $show_forgot_modal = true;
                        }
                    } else {
                        $error = "No account found with that email address.";
                        $show_forgot_modal = true;
                    }
                    $check_cust->close();
                } else {
                    $error = "System error (lookup).";
                    $show_forgot_modal = true;
                }
            }
        } else {
            $error = "System error (lookup).";
            $show_forgot_modal = true;
        }
    }
}


/*
|----------------------------------------------------------
| Handle normal Login (Admin OR Customer)
|----------------------------------------------------------
*/
if ($_SERVER["REQUEST_METHOD"] === "POST" && !isset($_POST['reset_password'])) {

    $email_or_contact = get_post('email_or_contact');
    $password_input   = get_post('password');
    $old_input['email_or_contact'] = htmlspecialchars($email_or_contact, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

    if ($email_or_contact === '' || $password_input === '') {
        $error = "Please fill in both fields.";
    } else {
        $generic_error = "Invalid email/contact number or password.";

        // Check admin
        $sql_admin = $conn->prepare("SELECT admin_id, first_name, last_name, password FROM admin WHERE email = ? OR contact_number = ?");
        if ($sql_admin) {
            $sql_admin->bind_param("ss", $email_or_contact, $email_or_contact);
            if ($sql_admin->execute()) {
                $result_admin = $sql_admin->get_result();
                if ($result_admin && $result_admin->num_rows > 0) {
                    $admin = $result_admin->fetch_assoc();
                    if (!empty($admin['password']) && password_verify($password_input, $admin['password'])) {
                        // Successful admin login - log to audit
                        insert_audit_log(
                            $conn,
                            'ADMIN',
                            $admin['admin_id'],
                            'LOGIN_SUCCESS',
                            "Admin {$admin['first_name']} {$admin['last_name']} logged in successfully"
                        );

                        session_regenerate_id(true);
                        $_SESSION['admin_logged_in'] = true;
                        $_SESSION['admin_id'] = $admin['admin_id'];
                        $_SESSION['admin_name'] = $admin['first_name'] . " " . $admin['last_name'];

                        header("Location: admin_dashboard.php");
                        exit;
                    } else {
                        // Failed admin login attempt - log to audit
                        insert_audit_log(
                            $conn,
                            'ADMIN',
                            NULL,
                            'LOGIN_FAILED',
                            "Failed login attempt for admin with email/contact: {$email_or_contact}"
                        );
                        $error = $generic_error;
                    }
                } else {
                    // Check customer account
                    $sql_cust = $conn->prepare("SELECT customer_id, first_name, last_name, password FROM customer WHERE email = ? OR contact_number = ?");
                    if ($sql_cust) {
                        $sql_cust->bind_param("ss", $email_or_contact, $email_or_contact);
                        if ($sql_cust->execute()) {
                            $result_cust = $sql_cust->get_result();
                            if ($result_cust && $result_cust->num_rows > 0) {
                                $cust = $result_cust->fetch_assoc();
                                if (!empty($cust['password']) && password_verify($password_input, $cust['password'])) {
                                    // Successful customer login - log to audit
                                    insert_audit_log(
                                        $conn,
                                        'CUSTOMER',
                                        $cust['customer_id'],
                                        'LOGIN_SUCCESS',
                                        "Customer {$cust['first_name']} {$cust['last_name']} logged in successfully"
                                    );

                                    session_regenerate_id(true);
                                    $_SESSION['logged_in'] = true;
                                    $_SESSION['role'] = 'Customer';
                                    $_SESSION['customer_id'] = $cust['customer_id'];
                                    $_SESSION['customer_name'] = $cust['first_name'] . " " . $cust['last_name'];

                                    header("Location: user_Home.php");
                                    exit;
                                } else {
                                    // Failed customer login attempt - log to audit
                                    insert_audit_log(
                                        $conn,
                                        'CUSTOMER',
                                        NULL,
                                        'LOGIN_FAILED',
                                        "Failed login attempt for customer with email/contact: {$email_or_contact}"
                                    );
                                    $error = $generic_error;
                                }
                            } else {
                                // No user found - log to audit
                                insert_audit_log(
                                    $conn,
                                    'UNKNOWN',
                                    NULL,
                                    'LOGIN_FAILED',
                                    "Login attempt for non-existent user: {$email_or_contact}"
                                );
                                $error = $generic_error;
                            }
                        } else {
                            $error = "System error.";
                        }
                        $sql_cust->close();
                    } else {
                        $error = "System error.";
                    }
                }
            } else {
                $error = "System error.";
            }
            $sql_admin->close();
        } else {
            $error = "System error.";
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>DAMPA sa Tabing Dagat | Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<style>
html, body {
  height: 100%;
  margin: 0;
}
body {
  margin: 0;
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(180deg, rgba(235,226,216,0.35), rgba(244,234,224,0.35)),
              url("images/beach-view.jpg") no-repeat center center fixed;
  background-size: cover;
  display: flex;
  flex-direction: column;
  min-height: 100vh;
  /* Reserve space so fixed footer doesn't cover content */
  --footer-height: 64px;
  padding-bottom: calc(var(--footer-height) + 12px);
}

main.site-content {
  flex: 1 0 auto;
  display: block;
}
.header {
  background: linear-gradient(90deg, #3b130b, #532315);
  color: #f6e9d6;
  padding: 14px 20px;
  font-size: 20px;
  font-weight: 700;
  text-align: center;
}
.hero {
  max-width: 760px;
  margin: 18px auto 0px;
  text-align: center;
  padding: 6px 12px;
  
  
}
.hero h2 {
  display:inline-flex;
  align-items:center;
  gap:10px;
  font-size: 34px;
  margin: 6px 0 6px;
  color: #2e1410;
  font-weight: 800;
}
.container-center {
  display:flex;
  justify-content:center;
  padding: 0 12px;
  margin-top: 0;
}
.login-wrap {
  width: 100%;
  max-width: 520px;
  padding-bottom: 40px;
}
.card {
  position: relative;
  background: linear-gradient(180deg, #f7eae0, #efe1cf);
  padding: 44px 28px 28px;
  border-radius: 14px;
  border: none;
  box-shadow: 0 18px 40px rgba(0,0,0,0.12);
  margin-top: 0;
}

.form-label {
  color: #6b341f;
  font-weight: 600;
}
.form-control {
  border-radius: 10px;
  border: 1px solid rgba(0,0,0,0.12);
  padding: 12px 14px;
  background: rgba(255,255,255,0.95);
}
.btn-primary {
  background: linear-gradient(180deg, #e5892e, #cc6f1d);
  border: none;
  border-radius: 10px;
  padding: 12px 20px;
  font-weight: 700;
  box-shadow: 0 6px 18px rgba(229,137,46,0.22);
  width: 50%;
  display: block;      
  margin: 0 auto; 
}

.alert-danger {
  background: #ffecec;
  border: none;
  color: #7a2a1f;
  font-weight: 600;
  border-radius: 8px;
}
.alert-success {
  background: #eef6ea;
  border: none;
  color: #1e6b2e;
  font-weight: 600;
  border-radius: 8px;
}
.login-foot {
  text-align: center;
  margin-top: 14px;
  font-size: 15px;
  font-weight: 700;
  color: #cc6f1d;
}

.login-foot .forgot-link {
  text-align: center;
  margin-top: 14px;
  color: #cc6f1d;
  font-weight: 700;
}
.login-foot .forgot-link:hover {
  color: #0d6efd !important;
  font-weight: 700;
}
.login-foot .signup-link {
  text-align: center;
  margin-top: 14px;
  color: #0d6efd;
  font-weight: 700;
}
.login-foot .signup-link:hover {
  color: #0d6efd !important;
  text-decoration: underline !important;
  font-weight: 700;
}

.input-group-text {
  background: transparent;
  border-left: none;
  cursor: pointer;
}
.input-group .form-control {
  border-right: none;
}

footer {
  background: #3b130b;
  color: #e6d5c6;
  text-align: center;
  padding: 12px 16px;
  font-size: 13px;
  width: 100%;
  box-shadow: 0 -2px 6px rgba(0,0,0,0.18);
  position: fixed;
  left: 0;
  right: 0;
  bottom: 0;
  z-index: 9999;
  height: var(--footer-height);
  display: flex;
  align-items: center;
  justify-content: center;
}

@media (max-width: 600px) {
  .hero h2 { font-size: 26px; }
  .avatar { width: 100px; height: 100px; top:-50px; }
  .login-wrap { padding: 0 8px; }
  .card { padding: 36px 18px 18px; }
}
</style>
</head>
<body>
  <div class="header">DAMPA sa Tabing Dagat — User Login</div>

  <main class="site-content">
    <div class="hero">
      <h2><i class="fa-solid fa-user-shield"></i> User Login</h2>
    </div>
    <div class="container-center">
      <div class="login-wrap">
        <div class="card">
          <?php if (!empty($error)) : ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></div>
          <?php endif; ?>

          <?php if (!empty($success)) : ?>
            <div class="alert alert-success"><?= htmlspecialchars($success, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></div>
          <?php endif; ?>

          <form method="POST" style="margin-top:8px;">
            <div class="mb-3 mt-2">
              <label class="form-label">Email or Contact Number</label>
              <input type="text" name="email_or_contact" class="form-control" required value="<?= $old_input['email_or_contact'] ?>">
            </div>

            <div class="mb-3">
              <label class="form-label">Password</label>
              <div class="input-group">
                  <input type="password" name="password" id="login_password" class="form-control" required>
                  <span class="input-group-text" onclick="togglePassword('login_password','eyeIcon')" title="Show / Hide password">
                      <i id="eyeIcon" class="fa-solid fa-eye"></i>
                  </span>
              </div>
            </div>

            <button type="submit" class="btn btn-primary">Login</button>
          </form>

          <p class="login-foot" style="margin-top: 12px;">
            <a href="#" class="forgot-link" data-bs-toggle="modal" data-bs-target="#forgotModal">Forgot Password?</a>
          </p>

          <p class="login-foot" style="margin-top: -2px;"> Don’t have an account?
            <a href="signup.php" class="signup-link"> Sign up here</a>
          </p>

        </div>
      </div>
    </div>
  </main>

  <footer>
   <?= date("Y") ?> DAMPA sa Tabing Dagat. All Rights Reserved.
  </footer>

  <!-- Forgot Password Modal -->
  <div class="modal fade" id="forgotModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <form class="modal-content" method="POST" onsubmit="return validateResetForm();">
        <div class="modal-header">
          <h5 class="modal-title">Reset Password</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">

          <input type="hidden" name="reset_password" value="1">

          <div class="mb-3">
            <label class="form-label">Enter Your Email</label>
            <input type="email" name="reset_email" id="reset_email" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">New Password</label>
            <div class="input-group">
              <input type="password" name="new_password" id="new_password" class="form-control" required>
              <span class="input-group-text" onclick="togglePassword('new_password','eyeIconModal1')" title="Show / Hide password">
                <i id="eyeIconModal1" class="fa-solid fa-eye"></i>
              </span>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">Confirm Password</label>
            <div class="input-group">
              <input type="password" name="confirm_password" id="confirm_password" class="form-control" required>
              <span class="input-group-text" onclick="togglePassword('confirm_password','eyeIconModal2')" title="Show / Hide password">
                <i id="eyeIconModal2" class="fa-solid fa-eye"></i>
              </span>
            </div>
          </div>

        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Update Password</button>
        </div>
      </form>
    </div>
  </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Generic toggle function for password fields (id of input, id of icon)
function togglePassword(inputId, iconId) {
    var pass = document.getElementById(inputId);
    var icon = document.getElementById(iconId);
    if (!pass || !icon) return;

    if (pass.type === "password") {
        pass.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
    } else {
        pass.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    }
}

// Simple client-side check for matching passwords in modal
function validateResetForm() {
  var p1 = document.getElementById('new_password').value;
  var p2 = document.getElementById('confirm_password').value;
  if (p1 !== p2) {
    alert('Passwords do not match.');
    return false;
  }
  return true;
}

// If server-side determined we should show the modal (reset errors), open it on page load
<?php if (!empty($show_forgot_modal)) : ?>
  document.addEventListener("DOMContentLoaded", function(){
    var fm = new bootstrap.Modal(document.getElementById('forgotModal'));
    fm.show();
  });
<?php endif; ?>

// If reset succeeded, auto-close modal (if open) and focus email field in login
<?php if (!empty($success) && empty($error)) : ?>
  document.addEventListener("DOMContentLoaded", function(){
    var modalEl = document.getElementById('forgotModal');
    if (modalEl) {
      var modalObj = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
      try { modalObj.hide(); } catch(e) {}
    }
    // focus email on login form
    var loginEmail = document.querySelector('input[name="email_or_contact"]');
    if (loginEmail) loginEmail.focus();
  });
<?php endif; ?>
</script>
</body>
</html>
