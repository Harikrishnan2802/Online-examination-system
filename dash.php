<?php
include_once 'dbConnection.php';
session_start();
if(!isset($_SESSION['email'])){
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
<title>🧠 Brain Battle | Admin Dashboard</title>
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
  margin-bottom: 20px;
}
.card:hover {
  transform: scale(1.03);
  box-shadow: 0 10px 35px rgba(0,0,0,0.15);
}

.table thead {
  background: #009688;
  color: #fff;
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

.nav-pills .nav-link.active {
  background: #009688;
  color: #fff;
}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg sticky-top px-4">
  <a class="navbar-brand" href="#"><i class="bi bi-gear-wide-connected"></i> Admin Panel</a>
  <div class="ms-auto d-flex align-items-center">
    <span class="me-3 text-dark fw-semibold"><i class="bi bi-person-circle"></i> Hello, <?php echo htmlspecialchars($name); ?></span>
    <a href="logout.php?q=account.php" class="btn btn-outline-danger btn-sm"><i class="bi bi-box-arrow-right"></i> Logout</a>
  </div>
</nav>

<!-- MENU -->
<div class="container mt-4">
  <ul class="nav nav-pills justify-content-center gap-3">
    <li class="nav-item"><a href="dash.php?q=0" class="nav-link <?php if(@$_GET['q']==0) echo 'active'; ?>">📋 Quizzes</a></li>
    <li class="nav-item"><a href="dash.php?q=1" class="nav-link <?php if(@$_GET['q']==1) echo 'active'; ?>">👥 Users</a></li>
    <li class="nav-item"><a href="dash.php?q=2" class="nav-link <?php if(@$_GET['q']==2) echo 'active'; ?>">🏆 Ranking</a></li>
    <li class="nav-item"><a href="dash.php?q=3" class="nav-link <?php if(@$_GET['q']==3) echo 'active'; ?>">💬 Feedback</a></li>
    <li class="nav-item"><a href="dash.php?q=4" class="nav-link <?php if(@$_GET['q']==4) echo 'active'; ?>">➕ Add Quiz</a></li>
  </ul>
</div>

<div class="container mt-4">
<?php
// QUIZ LIST
if(@$_GET['q']==0){
  $result=mysqli_query($con,"SELECT * FROM quiz ORDER BY date DESC") or die('Error fetching quizzes.');
  echo '<div class="card p-4" data-aos="fade-up"><h5>All Quizzes</h5><div class="table-responsive"><table class="table table-striped align-middle">
        <thead><tr><th>#</th><th>Title</th><th>Total Qs</th><th>Marks</th><th>Time</th><th>Action</th></tr></thead><tbody>';
  $c=1;
  while($row=mysqli_fetch_array($result)){
      echo '<tr>
            <td>'.$c++.'</td>
            <td>'.htmlspecialchars($row['title']).'</td>
            <td>'.$row['total'].'</td>
            <td>'.$row['sahi']*$row['total'].'</td>
            <td>'.$row['time'].' min</td>
            <td><a href="update.php?q=rmquiz&eid='.$row['eid'].'" class="btn btn-danger btn-sm" onclick="return confirm(\'Are you sure?\');">Delete</a></td>
            </tr>';
  }
  echo '</tbody></table></div></div>';
}

// USERS LIST
if(@$_GET['q']==1){
  $result=mysqli_query($con,"SELECT * FROM user") or die('Error fetching users.');
  echo '<div class="card p-4" data-aos="fade-up"><h5>All Users</h5><div class="table-responsive"><table class="table table-striped align-middle">
        <thead><tr><th>#</th><th>Name</th><th>Gender</th><th>College</th><th>Email</th><th>Mobile</th><th>Action</th></tr></thead><tbody>';
  $c=1;
  while($row=mysqli_fetch_array($result)){
      echo '<tr>
            <td>'.$c++.'</td>
            <td>'.htmlspecialchars($row['name']).'</td>
            <td>'.htmlspecialchars($row['gender']).'</td>
            <td>'.htmlspecialchars($row['college']).'</td>
            <td>'.htmlspecialchars($row['email']).'</td>
            <td>'.htmlspecialchars($row['mob']).'</td>
            <td><a href="update.php?demail='.$row['email'].'" class="btn btn-sm btn-danger">Delete</a></td>
            </tr>';
  }
  echo '</tbody></table></div></div>';
}

// RANKING
if(@$_GET['q']==2){
  $q=mysqli_query($con,"SELECT * FROM rank ORDER BY score DESC") or die('Error fetching ranking.');
  echo '<div class="card p-4" data-aos="fade-up"><h5>Ranking</h5><div class="table-responsive"><table class="table table-striped align-middle">
        <thead><tr><th>Rank</th><th>Name</th><th>Gender</th><th>College</th><th>Score</th></tr></thead><tbody>';
  $c=1;
  while($row=mysqli_fetch_array($q)){
      $user=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM user WHERE email='".$row['email']."'"));
      echo '<tr>
            <td>'.$c++.'</td>
            <td>'.htmlspecialchars($user['name']).'</td>
            <td>'.htmlspecialchars($user['gender']).'</td>
            <td>'.htmlspecialchars($user['college']).'</td>
            <td>'.$row['score'].'</td>
            </tr>';
  }
  echo '</tbody></table></div></div>';
}

// FEEDBACK LIST
if(@$_GET['q']==3 && !isset($_GET['fid'])){
  $result=mysqli_query($con,"SELECT * FROM feedback ORDER BY date DESC") or die('Error fetching feedback.');
  echo '<div class="card p-4" data-aos="fade-up"><h5>Feedback</h5><div class="table-responsive"><table class="table table-striped align-middle">
        <thead><tr><th>#</th><th>Subject</th><th>Email</th><th>Date</th><th>Time</th><th>By</th><th>Action</th></tr></thead><tbody>';
  $c=1;
  while($row=mysqli_fetch_array($result)){
      $date=date("d-m-Y",strtotime($row['date']));
      echo '<tr>
            <td>'.$c++.'</td>
            <td><a href="dash.php?q=3&fid='.$row['id'].'">'.htmlspecialchars($row['subject']).'</a></td>
            <td>'.htmlspecialchars($row['email']).'</td>
            <td>'.$date.'</td>
            <td>'.$row['time'].'</td>
            <td>'.htmlspecialchars($row['name']).'</td>
            <td><a href="update.php?fdid='.$row['id'].'" class="btn btn-sm btn-danger">Delete</a></td>
            </tr>';
  }
  echo '</tbody></table></div></div>';
}

// FEEDBACK DETAIL
if(@$_GET['fid']){
  $id=@$_GET['fid'];
  $row=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM feedback WHERE id='$id'"));
  $subject=htmlspecialchars($row['subject']);
  $name=htmlspecialchars($row['name']);
  $feedback=htmlspecialchars($row['feedback']);
  $date=date("d-m-Y",strtotime($row['date']));
  $time=$row['time'];
  echo '<div class="card p-4 mb-4" data-aos="fade-up">';
  echo '<h5><i class="bi bi-envelope-open"></i> '.$subject.'</h5>';
  echo '<p><b>Date:</b> '.$date.' &nbsp; <b>Time:</b> '.$time.' &nbsp; <b>By:</b> '.$name.'</p>';
  echo '<hr>';
  echo '<p>'.nl2br($feedback).'</p>';
  echo '<a href="dash.php?q=3" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left"></i> Back to Feedback</a>';
  echo '</div>';
}

// ADD QUIZ & QUESTIONS forms remain same but wrapped in card with hover + AOS
if(@$_GET['q']==4 && !isset($_GET['step'])){
    echo '<div class="card p-4" data-aos="fade-up"><h5>Add New Quiz</h5>
    <form action="update.php?q=addquiz" method="POST">
      <div class="mb-3"><input type="text" name="name" class="form-control" placeholder="Quiz Title" required></div>
      <div class="mb-3"><input type="number" name="total" class="form-control" placeholder="Number of Questions" required></div>
      <div class="mb-3"><input type="number" name="right" class="form-control" placeholder="Marks per Question" min="0" required></div>
      <div class="mb-3"><input type="number" name="wrong" class="form-control" placeholder="Negative Marks" min="0"></div>
      <div class="mb-3"><input type="number" name="time" class="form-control" placeholder="Time in minutes" min="1" required></div>
      <div class="mb-3"><input type="text" name="tag" class="form-control" placeholder="Search Tag"></div>
      <div class="mb-3"><textarea name="desc" class="form-control" placeholder="Quiz Description" rows="3" required></textarea></div>
      <button type="submit" class="btn btn-glow w-100">Create Quiz</button>
    </form></div>';
}

if(@$_GET['q']==4 && isset($_GET['step']) && $_GET['step']==2){
  $n=@$_GET['n']; $eid=@$_GET['eid'];
  echo '<div class="card p-4" data-aos="fade-up"><h5>Add Questions</h5><form action="update.php?q=addqns&n='.$n.'&eid='.$eid.'" method="POST">';
  for($i=1;$i<=$n;$i++){
      echo '<div class="mb-3"><label>Question '.$i.'</label><textarea name="qns'.$i.'" class="form-control" placeholder="Enter question '.$i.'" required></textarea></div>';
      foreach(['a','b','c','d'] as $j){
          echo '<div class="mb-2"><input type="text" name="'.$i.($j=='a'?1:($j=='b'?2:($j=='c'?3:4))).'" class="form-control" placeholder="Option '.strtoupper($j).'" required></div>';
      }
      echo '<div class="mb-3"><label>Correct Option</label><select name="ans'.$i.'" class="form-control" required>
            <option value="">Select correct option</option>
            <option value="a">Option A</option>
            <option value="b">Option B</option>
            <option value="c">Option C</option>
            <option value="d">Option D</option>
            </select></div><hr>';
  }
  echo '<button type="submit" class="btn btn-glow w-100">Add Questions</button></form></div>';
}
?>

</div> <!-- container -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>AOS.init({duration:1200, once:true});</script>
</body>
</html>
