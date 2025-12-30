<?php
$customer = 1;
$employee = 2;
$manager  = 3;
$owner    = 4;
$successful = true;
if (isset($_POST['sign'])) {
  header("Location:signup.php");
}
if (isset($_POST['s'])) {
  $conn = mysqli_connect('localhost', 'root', '', 'super_market');

  $user = $_POST['username'];
  $password = md5($_POST['psw']);
  $q = "select * from profile where name ='$user' and password = '$password' ";
  $result = mysqli_query($conn, $q);

  if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);

    $f = fopen("actions.txt", "a+");
    fwrite($f, "'$row[national_id]' successfully log in at " . date("Y-m-d H:i:s") . "\n");
    fclose($f);


    session_start();
    $_SESSION['username'] = $row['name'];
    $_SESSION['nationalid'] = $row['national_id'];
    $_SESSION['user_type'] = $row['user_type'];
    header("Location:home.php");
  } else {
    $successful = false;
  }
  mysqli_close($conn);
}

// pass123
?>


<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8" />
  <title>Log In</title>
  <link href="css/bootstrap.min.css" rel="stylesheet">
  <script src="js/bootstrap.bundle.min.js"></script>
  <style>
    img.avatar {
      width: 30%;
      border-radius: 50%;
    }
  </style>
</head>

<body class="bg-light d-flex justify-content-center align-items-center">
  <div class="card shadow p-4">
    <div class="text-center mb-2">
      <img src="img_avatar2.png" alt="Avatar" class="avatar">
      <h4 class="mt-3">Login</h4>
    </div>

    <form method="post" class="text-center">
      <div class="mb-2">
        <label for="username" class="form-label"><b>Username</b></label>
        <input type="text" class="form-control" id="username" name="username" required>
      </div>

      <div class="mb-2">
        <label for="psw" class="form-label"><b>Password</b></label>
        <input type="password" class="form-control" id="psw" name="psw" required>
      </div>

      <button type="submit" name="s" class="btn btn-success w-100 mb-2">Log In</button>
    </form>

    <form method="post" class="text-center">
      <p class="mb-1">Don't have an account?</p>
      <button type="submit" name="sign" class="btn btn-outline-primary w-100">Sign Up</button>
    </form>
    <?php
    if (!$successful) {
      echo "<p class='text-danger fs-6 text-center'>User Name or Passwords is wronge</p><br>";
    }
    ?>
  </div>
  </div>
</body>

</html>