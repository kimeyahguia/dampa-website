<?php

 require_once  'db_connect.php';

$error = '';
$success = '';

$first = $middle = $last = $contact = $email = '';

  if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $first = trim($_POST['first_name']);
    $middle = trim($_POST['middle_name']);
    $last = trim($_POST['last_name']);
    $contact = trim($_POST['contact_number']);
    $email = trim($_POST['email']);
    $pass = $_POST['password'];
  // Server-side validation: required fields
  if ($first === '' || $last === '' || $contact === '' || $email === '' || $pass === '') {
    $error = "Please fill in all required fields.";
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = "Please enter a valid email address.";
  } elseif (!preg_match('/^\d{11}$/', $contact)) {
    $error = "Contact number must be exactly 11 digits.";
  } elseif (strlen($pass) < 5) {
    $error = "Password must be at least 5 characters long.";
  } else {
    // check duplicates
    $check = $conn->prepare("SELECT * FROM customer WHERE email = ? OR contact_number = ?");
    $check->bind_param("ss", $email, $contact);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
      $error = "Email or contact number already exists.";
    } else {
      $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);

      $stmt = $conn->prepare(
        "INSERT INTO customer (first_name, middle_name, last_name, contact_number, email, password) VALUES (?, ?, ?, ?, ?, ?)"
      );
      $stmt->bind_param("ssssss", $first, $middle, $last, $contact, $email, $hashed_pass);

      if ($stmt->execute()) {
        // redirect to login page after successful signup
        header('Location: login.php');
        exit;
      } else {
        $error = "Registration failed. Please try again.";
      }
      $stmt->close();
    }
    $check->close();
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>DAMPA sa Tabing Dagat | Sign Up</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
  body {
      margin:0;
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(180deg, rgba(235,226,216,0.35), rgba(244,234,224,0.35)),
                  url("images/beach-view.jpg") no-repeat center center fixed;
      background-size: cover;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      --footer-height: 64px;
      padding-bottom: calc(var(--footer-height) + 12px);
  }

  .site-header {
      background: #3b130b;
      padding: 14px 20px;
      text-align: center;
      color: #f4e7da;
      font-weight: 700;
      font-size: 20px;
      box-shadow: 0 4px 14px rgba(0,0,0,0.25);
  }

    .site-footer {
      background: #3b130b;
      color: #f4e7da;
      text-align:center;
      padding: 12px 16px;
      font-size: 13px;
      position: fixed;
      left: 0;
      right: 0;
      bottom: 0;
      height: var(--footer-height);
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 -2px 6px rgba(0,0,0,0.18);
      z-index: 9999;
    }
  .hero {
    max-width: 760px;
    margin: 18px auto 0; 
    text-align: center;
    padding: 6px 12px;
}
.hero h2 {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    font-size: 34px;
    margin: 6px 0 6px;
    color: #2e1410;
    font-weight: 800;
}

  .signup-wrap {
      display: flex;
      justify-content: center;
      margin-top: 6px; 
      padding: 0;
  }

  .card {
      max-width: 520px; 
      width: 100%;
      background: linear-gradient(180deg, #f7eae0, #efe1cf);
      border-radius: 14px;
      border: none;
      padding: 44px 28px 28px;
      box-shadow: 0 18px 40px rgba(0,0,0,0.12);
  }

  .title {
      color: #3b130b;
      font-weight: 700;
      font-size: 22px;
      text-align: center;
  }

  .subtitle {
      text-align:center;
      color: #8f6b55;
      margin-bottom:18px;
      font-size:13px;
  }

  .form-label {
      color: #6b341f;
      font-weight: 600;
      font-size: 13px;
  }
  .form-control {
      border-radius:10px;
      border: 1px solid rgba(107,52,31,0.12);
      background: rgba(255,255,255,0.9);
      padding:12px 14px;
      color: #3d2316;
  }
  .form-control:focus {
      border-color: #e5892e;
      box-shadow: 0 6px 20px rgba(101,54,31,0.08);
  }

  .btn-primary {
      background: linear-gradient(180deg, #e5892e, #cc6f1d);
      border: none;
      border-radius: 10px;
      padding: 10px;
      font-weight: 700;
      box-shadow: 0 6px 18px rgba(229,137,46,0.25);
      width: 50%;
      display: block;      
      margin: 0 auto; 
  }
  .btn-primary:hover {
      transform: translateY(-1px);
      filter:brightness(0.98);
  }

  .login-foot {
      text-align:center;
      margin-top:14px;
      color: #8f6b55;
      font-size:13px;
      font-weight: 700;
  }
</style>
</head>

<body>

<!-- HEADER -->
<div class="site-header">
  DAMPA sa Tabing Dagat — User Registration
</div>
<div class="hero">
  <h2><i class="fa-solid fa-user"></i> User Registration</h2>
</div>

<div class="signup-wrap">
  <div class="card">
    <h3 class="title">Create Your Account</h3>
    <p class="subtitle">Fill out the form to get started</p>

    <?php if (!empty($error)) : ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php elseif (!empty($success)) : ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="row">
        <div class="col-md-4 mb-3">
          <label class="form-label">First Name</label>
            <input type="text" name="first_name" class="form-control" required value="<?= htmlspecialchars($first ?? '', ENT_QUOTES) ?>">
        </div>

        <div class="col-md-4 mb-3">
          <label class="form-label">Middle Name</label>
            <input type="text" name="middle_name" class="form-control" value="<?= htmlspecialchars($middle ?? '', ENT_QUOTES) ?>">
        </div>

        <div class="col-md-4 mb-3">
          <label class="form-label">Last Name</label>
            <input type="text" name="last_name" class="form-control" required value="<?= htmlspecialchars($last ?? '', ENT_QUOTES) ?>">
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label">Contact Number</label>
          <input type="text" name="contact_number" class="form-control" required maxlength="11" pattern="\d{11}" inputmode="numeric" title="Enter 11 digits (e.g. 09171234567)" value="<?= htmlspecialchars($contact ?? '', ENT_QUOTES) ?>">
      </div>

      <div class="mb-3">
        <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" required value="<?= htmlspecialchars($email ?? '', ENT_QUOTES) ?>">
      </div>

      <div class="mb-3">
          <label class="form-label">Password</label>
          <div class="input-group">
              <input type="password" name="password" id="signup_password" class="form-control" required>
              <span class="input-group-text" onclick="togglePassword('signup_password','eyeIconSignup')">
                  <i id="eyeIconSignup" class="fa-solid fa-eye"></i>
              </span>
          </div>
            <div id="passwordClientError" class="text-danger small mt-1" style="display:none;"></div>
      </div>


      <button type="submit" class="btn btn-primary">Sign Up</button>

      <p class="login-foot">
        Already have an account? <a href="login.php" class="btn-link">Login here</a>
      </p>
    </form>
  </div>
</div>

<!-- FOOTER -->
<div class="site-footer">
  © <?= date("Y") ?> DAMPA sa Tabing Dagat. All rights reserved.
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function togglePassword(inputId, iconId) {
    var pass = document.getElementById(inputId);
    var icon = document.getElementById(iconId);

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
</script>

<script>
// Client-side validation to avoid full reload on password length error
document.addEventListener('DOMContentLoaded', function(){
  var form = document.querySelector('form[method="POST"]');
  if (!form) return;

  form.addEventListener('submit', function(e){
    e.preventDefault();

    var first = (document.querySelector('input[name="first_name"]')?.value || '').trim();
    var last = (document.querySelector('input[name="last_name"]')?.value || '').trim();
    var contact = (document.querySelector('input[name="contact_number"]')?.value || '').trim();
    var email = (document.querySelector('input[name="email"]')?.value || '').trim();
    var pass = (document.getElementById('signup_password')?.value || '');

    var pwdErrEl = document.getElementById('passwordClientError');
    pwdErrEl.style.display = 'none';
    pwdErrEl.textContent = '';

    // required fields
    if (!first || !last || !contact || !email) {
      alert('Please fill in all required fields.');
      return;
    }

    // contact must be 11 digits
    if (!/^\d{11}$/.test(contact)) {
      alert('Contact number must be exactly 11 digits.');
      return;
    }

    // basic email check
    if (!/^\S+@\S+\.\S+$/.test(email)) {
      alert('Please enter a valid email address.');
      return;
    }

    // password length check (server requires at least 5)
    if (pass.length < 5) {
      pwdErrEl.textContent = 'Password must be at least 5 characters long.';
      pwdErrEl.style.display = 'block';
      // clear only the password field and keep other inputs intact
      document.getElementById('signup_password').value = '';
      document.getElementById('signup_password').focus();
      return;
    }

    form.submit();
  });
});
</script>

</body>
</html>