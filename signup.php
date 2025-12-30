<?php
$error = false;
if (isset($_POST['l'])) {
  header("Location: login.php");
}
if (isset($_POST['s'])) {
  $nationalid = $_POST['nationalid'];
  $username   = $_POST['username'];
  $password   = $_POST['psw'];
  $passwordR  = $_POST['psw-repeat'];
}
//date("Y-m-d H:i:s"); -> return the date
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <title>Sign Up</title>
  <link href="css/bootstrap.min.css" rel="stylesheet">
  <script src="js/bootstrap.bundle.min.js"></script>
</head>

<body class="bg-light">

  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-6 col-lg-5 bg-white rounded shadow-sm p-4">

        <form action="" method="post" novalidate>
          <h1 class="h3 mb-3 fw-bold text-center text-success">Sign Up</h1>
          <p class="text-center mb-4">Please fill in this form to create an account.</p>
          <hr>

          <div class="mb-3">
            <label for="nationalid" class="form-label">National ID</label>
            <input type="text" name="nationalid" id="nationalid" class="form-control" placeholder="Enter Your National ID" required>
            <?php
            if (isset($_POST['s']) && !preg_match("/^\d{10}$/", $nationalid)) {
              echo "<div class='text-danger mt-1 small'>Invalid National ID</div>";
              $error = true;
            }
            ?>
          </div>

          <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" name="username" id="username" class="form-control" placeholder="Enter The Username" required>
            <?php
            if (isset($_POST['s']) && !preg_match("/^[0-9a-zA-Z_]{6,}$/", $username)) {
              echo "<div class='text-danger mt-1 small'>Invalid Name</div>";
              $error = true;
            }
            ?>
          </div>

          <div class="mb-3">
            <label for="dob" class="form-label">Date of Birth</label>
            <input type="date" name="dob" id="dob" class="form-control" required>
          </div>

          <div class="mb-3">
            <label for="psw" class="form-label">Password</label>
            <input type="password" name="psw" class="form-control" placeholder="Enter Password" required>
            <?php
            if (isset($_POST['s']) && !preg_match("/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[#?!@$%^&*-]).{8,}$/", $password)) {
              echo "<div class='text-danger mt-1 small'>
                            Password must contain lowercase, uppercase, digit, and special character.<br>
                            The length of the password must be at least 8 characters.
                            </div>";
              $error = true;
            }
            ?>
          </div>

          <div class="mb-3">
            <label for="psw-repeat" class="form-label">Repeat Password</label>
            <input type="password" name="psw-repeat" id="psw-repeat" class="form-control" placeholder="Repeat Password" required>
            <?php
            if (isset($_POST['s']) && $passwordR !== $password) {
              echo "<div class='text-danger mt-1 small'>Passwords must match</div>";
              $error = true;
            }
            ?>
          </div>

          <div class="d-grid mb-3">
            <button type="submit" name="s" class="btn btn-success btn-lg">Sign Up</button>
          </div>
        </form>

        <form method="post" class="text-center">
          <p>Do you have an account?</p>
          <button type="submit" name="l" class="btn btn-outline-success">Log In</button>
        </form>

      </div>
    </div>
  </div>
</body>

</html>

<?php
if (isset($_POST['s']) && !$error) {
  $f = fopen("actions.txt", "a+");
  $conn = mysqli_connect('localhost', 'root', '', 'super_market');

  $q = "select national_id from profile where national_id = '$nationalid' ";
  $result = mysqli_query($conn, $q);

  if (mysqli_num_rows($result) > 0) {
    echo "<span class='error-message'>You already have an account.</span>";
    fwrite($f, "$nationalid tried to create an account at " . date("Y-m-d H:i:s") . " but already has an account\n");
    fclose($f);
  } else {
    $password = md5($password);

    $q      = "insert into profile(national_id, name, user_type, dob, password) 
                values ('$nationalid', '$username', 1, '$_POST[dob]', '$password')";
    $result = mysqli_query($conn, $q);
    $rows   = mysqli_affected_rows($conn);
    if ($rows > 0) {
      session_start();
      $_SESSION['username']   = $username;
      $_SESSION['nationalid'] = $nationalid;
      $_SESSION['user_type']  = 1;

      fwrite($f, "$nationalid successfully tried to create an account at " . date("Y-m-d H:i:s") . "\n");
      fclose($f);
      header("Location:home.php");
    } else {
      fwrite($f, "$nationalid unsuccessfully tried to create an account at " . date("Y-m-d H:i:s") . "\n");
      fclose($f);
    }
  }
  mysqli_close($conn);
}
?>