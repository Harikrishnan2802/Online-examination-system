<?php if(@$_GET['w']) { echo '<script>alert("'.@$_GET['w'].'");</script>'; } ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>🧠 Brain Battle | Test Your Skill</title>

<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<!-- Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<!-- Animate On Scroll -->
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

<style>
body {
  font-family: 'Poppins', sans-serif;
  color: #333;
  background: url("image/university_three.jpg") no-repeat center center fixed;
  background-size: cover;
  min-height: 100vh;
  overflow-x: hidden;
}

.navbar {
  background: rgba(255, 255, 255, 0.6);
  backdrop-filter: blur(10px);
  border-bottom: 1px solid rgba(0,0,0,0.1);
}

.navbar-brand {
  font-weight: 700;
  font-size: 1.8rem;
  color: #009688 !important;
  text-shadow: 0 0 10px rgba(0, 150, 136, 0.4);
}

.form-container {
  background: rgba(255,255,255,0.8);
  border-radius: 1.5rem;
  padding: 2.5rem;
  box-shadow: 0 0 30px rgba(0,0,0,0.1);
  backdrop-filter: blur(12px);
  transition: all 0.4s ease;
}

.form-container:hover {
  transform: scale(1.02);
  box-shadow: 0 0 40px rgba(0,0,0,0.15);
}

.form-control, .form-select {
  border: none;
  border-radius: 10px;
  background-color: rgba(255,255,255,0.6);
  color: #333;
  transition: 0.3s;
}

.form-control::placeholder {
  color: #777;
}

.form-control:focus {
  background-color: rgba(255,255,255,0.9);
  box-shadow: 0 0 10px #4db6ac;
  color: #222;
}

.btn-glow {
  background: linear-gradient(45deg, #4db6ac, #81c784);
  border: none;
  color: #fff;
  font-weight: 600;
  border-radius: 50px;
  box-shadow: 0 0 15px rgba(76, 175, 80, 0.4);
  transition: all 0.3s ease;
}

.btn-glow:hover {
  transform: scale(1.05);
  box-shadow: 0 0 25px rgba(76, 175, 80, 0.6);
}

footer {
  text-align: center;
  margin-top: 50px;
  font-size: 0.9rem;
  opacity: 0.8;
  color: #fff;
}

#password-strength {
  height: 5px;
  width: 100%;
  border-radius: 5px;
  margin-top: 5px;
}

.strength-weak { background: #f44336; width: 33%; }
.strength-medium { background: #ff9800; width: 66%; }
.strength-strong { background: #4caf50; width: 100%; }

.modal-content {
  border-radius: 1rem;
  background: linear-gradient(135deg, #80deea, #a5d6a7);
  color: #004d40;
}

.modal-header {
  border-bottom: none;
}
</style>
</head>

<body>
<!-- Navbar -->
<nav class="navbar navbar-expand-lg px-4">
  <a class="navbar-brand" href="#">🧠 Brain Battle</a>
  <div class="ms-auto">
    <button class="btn btn-success me-2" data-bs-toggle="modal" data-bs-target="#loginModal">
      <i class="bi bi-person-circle"></i> Sign In
    </button>
    <button class="btn btn-outline-dark" data-bs-toggle="modal" data-bs-target="#adminModal">
      <i class="bi bi-gear-fill"></i> Admin
    </button>
  </div>
</nav>

<!-- Main Signup Form -->
<div class="container d-flex align-items-center justify-content-center" style="min-height: 90vh;">
  <div class="col-md-6" data-aos="zoom-in">
    <div class="form-container">
      <h3 class="text-center mb-4 text-success"><i class="bi bi-stars"></i> Create Your Account</h3>

      <!-- Signup Form connected to PHP -->
      <form name="form" method="POST" action="sign.php?q=account.php" onSubmit="return validateForm()">
        <div class="mb-3">
          <input type="text" class="form-control" name="name" id="name" placeholder="Enter your name" required>
        </div>
        <div class="mb-3">
          <select class="form-select" name="gender" id="gender" required>
            <option value="">Select Gender</option>
            <option value="M">Male</option>
            <option value="F">Female</option>
          </select>
        </div>
        <div class="mb-3">
          <input type="text" class="form-control" name="college" id="college" placeholder="Enter your college name" required>
        </div>
        <div class="mb-3">
          <input type="email" class="form-control" name="email" id="email" placeholder="Enter your email" required>
        </div>
        <div class="mb-3">
          <input type="number" class="form-control" name="mob" id="mobile" placeholder="Enter your mobile number" required>
        </div>
        <div class="mb-3">
          <input type="password" class="form-control" name="password" id="password" placeholder="Enter password" required>
          <div id="password-strength"></div>
        </div>
        <div class="mb-3">
          <input type="password" class="form-control" name="cpassword" id="confirmPassword" placeholder="Confirm password" required>
        </div>
        <?php if(@$_GET['q7']) { echo '<p style="color:red;font-size:15px;">'.@$_GET['q7'].'</p>'; } ?>
        <button type="submit" class="btn btn-glow w-100 mt-2">🚀 Sign Up</button>
      </form>
    </div>
  </div>
</div>

<!-- Footer -->
<footer style="
  text-align: center;
  margin-top: 50px;
  font-size: 1rem;
  font-weight: 600;
  color: #ffffff;
  text-shadow: 0 0 8px rgba(72,239,128,0.9), 0 0 15px rgba(72,239,128,0.7);
">
  © 2025 <strong style="color:#b2ff59;">Brain Battle</strong> | Designed by 
  <a href="https://instagram.com/priyan._.ga" 
     class="text-decoration-none" 
     style="color:#76ff03; text-shadow:0 0 10px rgba(118,255,3,0.9);">
     Harikrishnan
  </a>
</footer>

<!-- Login Modal (Student) -->
<div class="modal fade" id="loginModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content p-4">
      <div class="modal-header border-0">
        <h5 class="modal-title text-success"><i class="bi bi-box-arrow-in-right"></i> User Login</h5>
        <button class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form method="POST" action="login.php?q=index.php">
          <input type="email" class="form-control mb-3" name="email" placeholder="Email address" required>
          <input type="password" class="form-control mb-3" name="password" placeholder="Password" required>
          <button type="submit" class="btn btn-glow w-100">Login</button>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Admin Modal -->
<div class="modal fade" id="adminModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content p-4">
      <div class="modal-header border-0">
        <h5 class="modal-title text-success"><i class="bi bi-shield-lock"></i> Admin Login</h5>
        <button class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form method="POST" action="admin.php?q=index.php">
          <input type="text" class="form-control mb-3" name="uname" placeholder="Admin Username" required>
          <input type="password" class="form-control mb-3" name="password" placeholder="Password" required>
          <button type="submit" class="btn btn-glow w-100">Login</button>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
AOS.init({ duration: 1200, once: true });

// Password Strength Indicator
const password = document.getElementById("password");
const strengthBar = document.getElementById("password-strength");
password.addEventListener("input", () => {
  const val = password.value;
  let strength = 0;
  if (val.match(/[a-z]+/)) strength++;
  if (val.match(/[A-Z]+/)) strength++;
  if (val.match(/[0-9]+/)) strength++;
  if (val.match(/[$@#&!]+/)) strength++;
  strengthBar.className = '';
  if (strength === 1) strengthBar.classList.add("strength-weak");
  if (strength === 2) strengthBar.classList.add("strength-medium");
  if (strength >= 3) strengthBar.classList.add("strength-strong");
});

// Frontend form validation
function validateForm() {
  const name = document.forms["form"]["name"].value.trim();
  const college = document.forms["form"]["college"].value.trim();
  const email = document.forms["form"]["email"].value.trim();
  const pwd = document.forms["form"]["password"].value;
  const cpwd = document.forms["form"]["cpassword"].value;
  
  if (name === "" || college === "" || email === "") {
    alert("All fields must be filled out.");
    return false;
  }
  const atpos = email.indexOf("@");
  const dotpos = email.lastIndexOf(".");
  if (atpos < 1 || dotpos < atpos + 2 || dotpos + 2 >= email.length) {
    alert("Not a valid e-mail address.");
    return false;
  }
  if (pwd.length < 5 || pwd.length > 25) {
    alert("Password must be 5–25 characters long.");
    return false;
  }
  if (pwd !== cpwd) {
    alert("Passwords must match.");
    return false;
  }
  return true;
}
</script>
</body>
</html>
