<?php
include_once 'dbConnection.php';
session_start();
if (!isset($_SESSION['email'])) {
    header("location:index.php");
    exit();
}
$name = $_SESSION['name'];
$email = $_SESSION['email'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>🧠 Brain Battle | Test Your Skill</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
body {
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(135deg, #d4fc79, #96e6a1);
  min-height: 100vh;
}

.navbar {
  background: rgba(255,255,255,0.7);
  backdrop-filter: blur(10px);
  border-bottom: 2px solid rgba(0,0,0,0.05);
}

.navbar-brand {
  font-weight: 700;
  color: #009688 !important;
  text-shadow: 0 0 10px rgba(0,150,136,0.4);
}

.card {
  border: none;
  border-radius: 20px;
  box-shadow: 0 8px 25px rgba(0,0,0,0.1);
  transition: all .3s ease-in-out;
}
.card:hover { transform: scale(1.03); box-shadow: 0 10px 35px rgba(0,0,0,0.15); }

.table thead {
  background: #009688;
  color: #fff;
}

.footer {
  text-align: center;
  padding: 25px;
  font-weight: 600;
  color: #004d40;
}

.btn-glow {
  background: linear-gradient(45deg, #009688, #26a69a);
  border: none;
  color: white;
  font-weight: 600;
  border-radius: 50px;
  transition: .3s;
}
.btn-glow:hover {
  transform: scale(1.05);
  box-shadow: 0 0 20px rgba(0,150,136,0.6);
}

.modal-content {
  border-radius: 1rem;
  background: linear-gradient(145deg, #e0f7fa, #f1f8e9);
  color: #004d40;
}

#timerBox {
  background: #004d40;
  color: #fff;
  padding: 10px 20px;
  border-radius: 50px;
  font-weight: 600;
  letter-spacing: 1px;
  display: inline-block;
  margin-bottom: 15px;
}
</style>
</head>
<body>
<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg sticky-top px-4">
  <a class="navbar-brand" href="#"><i class="bi bi-lightning-charge"></i> Brain Battle</a>
  <div class="ms-auto">
    <span class="me-3 text-dark fw-semibold"><i class="bi bi-person-circle"></i> Hello, <?php echo $name; ?></span>
    <a href="logout.php?q=account.php" class="btn btn-outline-danger btn-sm"><i class="bi bi-box-arrow-right"></i> Logout</a>
  </div>
</nav>

<!-- MENU -->
<div class="container mt-4">
  <ul class="nav nav-pills justify-content-center gap-3" id="menu">
    <li class="nav-item"><a href="account.php?q=1" class="nav-link <?php if(@$_GET['q']==1) echo 'active'; ?>">🏠 Home</a></li>
    <li class="nav-item"><a href="account.php?q=2" class="nav-link <?php if(@$_GET['q']==2) echo 'active'; ?>">📜 History</a></li>
    <li class="nav-item"><a href="account.php?q=3" class="nav-link <?php if(@$_GET['q']==3) echo 'active'; ?>">🏆 Ranking</a></li>
  </ul>
</div>

<div class="container mt-4">
<?php if(@$_GET['q']==1) {
  $result = mysqli_query($con,"SELECT * FROM quiz ORDER BY date DESC") or die('Error');
  echo '<div class="card p-4" data-aos="zoom-in"><h4 class="mb-3 text-success"><i class="bi bi-journal-code"></i> Available Quizzes</h4><div class="table-responsive">
  <table class="table align-middle table-striped">
  <thead><tr><th>#</th><th>Topic</th><th>Total Qs</th><th>Marks</th><th>Time (min)</th><th>Action</th></tr></thead><tbody>';
  $c=1;
  while($row = mysqli_fetch_array($result)) {
    $title=$row['title']; $total=$row['total']; $sahi=$row['sahi'];
    $time=$row['time']; $eid=$row['eid'];
    $q12=mysqli_query($con,"SELECT score FROM history WHERE eid='$eid' AND email='$email'");
    $rowcount=mysqli_num_rows($q12);
    if($rowcount == 0){
      echo '<tr><td>'.$c++.'</td><td>'.$title.'</td><td>'.$total.'</td><td>'.$sahi*$total.'</td><td>'.$time.'</td>
      <td><a href="account.php?q=quiz&step=2&eid='.$eid.'&n=1&t='.$total.'" class="btn btn-success btn-sm"><i class="bi bi-play-fill"></i> Start</a></td></tr>';
    } else {
      echo '<tr style="color:#99cc32"><td>'.$c++.'</td><td>'.$title.' <i class="bi bi-check2-circle"></i></td><td>'.$total.'</td><td>'.$sahi*$total.'</td><td>'.$time.'</td>
      <td><a href="update.php?q=quizre&step=25&eid='.$eid.'&n=1&t='.$total.'" class="btn btn-danger btn-sm"><i class="bi bi-arrow-clockwise"></i> Restart</a></td></tr>';
    }
  }
  echo '</tbody></table></div></div>';
} ?>

<!-- QUIZ QUESTIONS + TIMER -->
<?php if(@$_GET['q']=='quiz' && @$_GET['step']==2) {
  $eid=@$_GET['eid']; $sn=@$_GET['n']; $total=@$_GET['t'];
  $quizData=mysqli_fetch_array(mysqli_query($con,"SELECT time FROM quiz WHERE eid='$eid'"));
  $quizTime = $quizData['time'] * 60; // convert to seconds
  $q=mysqli_query($con,"SELECT * FROM questions WHERE eid='$eid' AND sn='$sn'");
  echo '<div class="card p-4" data-aos="zoom-in">';
  echo '<div class="d-flex justify-content-between align-items-center mb-2">
          <h5 class="text-primary"><i class="bi bi-patch-question"></i> Question '.$sn.'</h5>
          <div id="timerBox"><i class="bi bi-stopwatch"></i> <span id="timer"></span></div>
        </div><hr>';
  while($row=mysqli_fetch_array($q)) {
    $qns=$row['qns']; $qid=$row['qid'];
    echo '<p class="fw-semibold">'.$qns.'</p>';
  }
  $q=mysqli_query($con,"SELECT * FROM options WHERE qid='$qid'");
  echo '<form id="quizForm" action="update.php?q=quiz&step=2&eid='.$eid.'&n='.$sn.'&t='.$total.'&qid='.$qid.'" method="POST">';
  while($row=mysqli_fetch_array($q)) {
    echo '<div class="form-check">
      <input class="form-check-input" type="radio" name="ans" value="'.$row['optionid'].'" required>
      <label class="form-check-label">'.$row['option'].'</label>
    </div>';
  }
  echo '<button type="submit" class="btn btn-glow mt-3">Submit</button></form></div>';

  echo "
  <script>
  let timeLeft = $quizTime;
  const timerDisplay = document.getElementById('timer');
  const quizForm = document.getElementById('quizForm');
  
  function updateTimer() {
      let minutes = Math.floor(timeLeft / 60);
      let seconds = timeLeft % 60;
      timerDisplay.textContent = minutes + 'm ' + (seconds < 10 ? '0' : '') + seconds + 's';
      if(timeLeft <= 0){
          clearInterval(timer);
          alert('⏰ Time up! Your quiz will be submitted automatically.');
          quizForm.submit();
      }
      timeLeft--;
  }
  updateTimer();
  const timer = setInterval(updateTimer, 1000);
  </script>
  ";
} ?>

<!-- RESULT -->
<?php if(@$_GET['q']=='result' && @$_GET['eid']) {
  $eid=@$_GET['eid'];
  $q=mysqli_query($con,"SELECT * FROM history WHERE eid='$eid' AND email='$email'");
  echo '<div class="card p-4" data-aos="zoom-in"><h3 class="text-center text-success mb-3"><i class="bi bi-trophy-fill"></i> Result</h3><table class="table">';
  while($row=mysqli_fetch_array($q)) {
    echo '<tr><th>Total Questions</th><td>'.$row['level'].'</td></tr>
          <tr><th>Right</th><td>'.$row['sahi'].'</td></tr>
          <tr><th>Wrong</th><td>'.$row['wrong'].'</td></tr>
          <tr><th>Score</th><td>'.$row['score'].'</td></tr>';
  }
  $q=mysqli_query($con,"SELECT score FROM rank WHERE email='$email'");
  while($row=mysqli_fetch_array($q)) {
    echo '<tr><th>Overall Score</th><td>'.$row['score'].'</td></tr>';
  }
  echo '</table></div>';
} ?>

<!-- HISTORY -->
<?php if(@$_GET['q']==2) {
  $q=mysqli_query($con,"SELECT * FROM history WHERE email='$email' ORDER BY date DESC");
  echo '<div class="card p-4" data-aos="fade-up"><h4 class="text-warning mb-3"><i class="bi bi-clock-history"></i> Quiz History</h4>
  <div class="table-responsive"><table class="table table-striped align-middle"><thead><tr><th>#</th><th>Quiz</th><th>Attempted</th><th>Right</th><th>Wrong</th><th>Score</th></tr></thead><tbody>';
  $c=0;
  while($row=mysqli_fetch_array($q)) {
    $eid=$row['eid']; $s=$row['score']; $w=$row['wrong']; $r=$row['sahi']; $qa=$row['level'];
    $q23=mysqli_query($con,"SELECT title FROM quiz WHERE eid='$eid'");
    $title=mysqli_fetch_array($q23)['title'];
    echo '<tr><td>'.++$c.'</td><td>'.$title.'</td><td>'.$qa.'</td><td>'.$r.'</td><td>'.$w.'</td><td>'.$s.'</td></tr>';
  }
  echo '</tbody></table></div></div>';
} ?>

<!-- RANKING -->
<?php if(@$_GET['q']==3) {
  $q=mysqli_query($con,"SELECT * FROM rank ORDER BY score DESC");
  echo '<div class="card p-4" data-aos="fade-up"><h4 class="text-danger mb-3"><i class="bi bi-bar-chart-line-fill"></i> Ranking</h4>
  <div class="table-responsive"><table class="table table-striped"><thead><tr><th>Rank</th><th>Name</th><th>Gender</th><th>College</th><th>Score</th></tr></thead><tbody>';
  $c=0;
  while($row=mysqli_fetch_array($q)) {
    $e=$row['email']; $s=$row['score'];
    $u=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM user WHERE email='$e'"));
    echo '<tr><td><b>'.++$c.'</b></td><td>'.$u['name'].'</td><td>'.$u['gender'].'</td><td>'.$u['college'].'</td><td>'.$s.'</td></tr>';
  }
  echo '</tbody></table></div></div>';
} ?>
</div>

<!-- FOOTER -->
<div class="footer mt-5">
  <p>© 2025 <span class="text-success">Brain Battle</span> | Designed by Harikrishnan</p>
  <a href="#" data-bs-toggle="modal" data-bs-target="#developers">Developers</a> | 
  <a href="#" data-bs-toggle="modal" data-bs-target="#login">Admin Login</a> | 
  <a href="feedback.php" target="_blank">Feedback</a>
</div>

<!-- DEVELOPER MODAL -->
<div class="modal fade" id="developers" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content p-4 text-center">
      <h4 class="text-warning mb-3"><i class="bi bi-code-slash"></i> Developers</h4>
      <img src="image/CAM00121.jpg" class="rounded-circle mb-3" width="100" height="100" alt="Priyanga">
      <h5>Harikrishnan</h5>
      <p>📞 +91 9894209369<br>📧 nharikrishnan13@gmail.com<br>🏫 Sri Manakula Vinayakar Engineering College</p>
    </div>
  </div>
</div>

<!-- ADMIN LOGIN MODAL -->
<div class="modal fade" id="login" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content p-4">
      <h4 class="text-center text-warning mb-3"><i class="bi bi-shield-lock-fill"></i> Admin Login</h4>
      <form method="post" action="admin.php?q=index.php">
        <input type="text" name="uname" class="form-control mb-3" placeholder="Admin User ID" required>
        <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
        <button type="submit" class="btn btn-glow w-100">Login</button>
      </form>
    </div>
  </div>
</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>AOS.init({duration:1200, once:true});</script>
</body>
</html>
