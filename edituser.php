<?php
session_start();

$conn = mysqli_connect('localhost', 'root', '', 'super_market');

if (isset($_POST['update'])) {
    $name   = $_POST['name'];
    $type   = $_POST['type'];
    if ($type <= 2) {
        $salary = 0;
        $hire = '0000-00-00';
    } else {
        $salary = $_POST['salary'];
        $hire   = $_POST['hire'];
    }

    if ($type > 2 && ($salary == 0 || $hire === '' || $type === '')) {
        echo "<div class='alert alert-danger'>Please fill all fields. </div>";
    } else {
        $q = "update profile set salary=$salary, hire_date='$hire', user_type=$type where name='$name'";
        mysqli_query($conn, $q);
        $rows = mysqli_affected_rows($conn);
        if ($rows > 0) {
            echo "<div class='alert alert-warning'> $name updated! </div>";
        } else {
            echo "<div class='alert alert-danger'> $name was not updated! </div>";
        }
    }
}

if (isset($_POST['delete'])) {
    $name = $_POST['name'];
    $q    = "delete from profile where name='$name'";
    mysqli_query($conn, $q);
    echo "<div class='alert alert-warning'> Employee deleted!</div>";
}

$q = "select name, salary, hire_date, user_type from profile where user_type < $_SESSION[user_type]";

if (isset($_POST['manager'])) {
    $q = "select name, salary, hire_date, user_type from profile where user_type = 4";
} else if (isset($_POST['employee'])) {
    $q = "select name, salary, hire_date, user_type from profile where user_type = 3";
} else if (isset($_POST['supplier'])) {
    $q = "select name, salary, hire_date, user_type from profile where user_type = 2";
} else if (isset($_POST['customer'])) {
    $q = "select name, salary, hire_date, user_type from profile where user_type = 1";
} else if (isset($_POST['all'])) {
    $q = "select name, salary, hire_date, user_type from profile where user_type < $_SESSION[user_type]";
}
$result = mysqli_query($conn, $q);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Manage Users</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <script src="js/bootstrap.bundle.min.js"></script>
</head>

<body class="bg-light">

    <nav class="navbar navbar-dark bg-warning mb-4">
        <div class="container">
            <span class="navbar-brand">Employee Management</span>
            <a href="home.php" class="btn btn-light text-warning">Home</a>
        </div>
    </nav>

    <div class="container">

        <h3 class="text-warning mb-3">Filter The Users</h3>
        <form method="POST" class="row g-2 mb-4">
            <div class="col-md-4"><button name="all" class="btn btn-warning text-light w-100">All Users</button></div>

            <?php
            if ($_SESSION['user_type'] == 5)
                echo '<div class="col-md-2"><button name="manager" class="btn btn-warning text-light w-100">All Manager</button></div>';
            ?>
            <div class="col-md-2"><button name="employee" class="btn btn-warning text-light w-100">All Employee</button></div>
            <div class="col-md-2"><button name="supplier" class="btn btn-warning text-light w-100">All Supplier</button></div>
            <div class="col-md-2"><button name="customer" class="btn btn-warning text-light w-100">All Customer</button></div>
        </form>

        <h3 class="text-warning mb-3">Users</h3>
        <table class="table table-bordered text-center">
            <thead class="table-warning">
                <tr>
                    <th>Name</th>
                    <th>Type</th>
                    <th>Salary</th>
                    <th>Hire Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($user = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                        <form method='POST' class='row g-1'>
                            <td class='col-md-3'><input name='name' class='form-control' value='$user[name]' readonly></td>
                            <td class='col-md-3'>
                                <select name='type' class='form-select'>";
                    if ($_SESSION['user_type'] == 5) {
                        echo "<option value='4' " . ($user['user_type'] == 4 ? 'selected' : '') . ">Manager</option>";
                    }
                    if ($_SESSION['user_type'] >= 4) {
                        echo "<option value='3' " . ($user['user_type'] == 3 ? 'selected' : '') . ">Employee</option>";
                    }
                    echo "<option value='2' " . ($user['user_type'] == 2 ? 'selected' : '') . ">Supplier</option>
                        <option value='1' " . ($user['user_type'] == 1 ? 'selected' : '') . ">Customer</option></select></td>
                            <td class='col-md-2'><input name='salary' class='form-control' type='number' step='0.01' min = '0' value='$user[salary]'></td>
                            <td class='col-md-2'><input name='hire' class='form-control' type='date' value='$user[hire_date]'></td>
                            <td class='col-md-2'>
                            <button name='update' class='btn btn-warning btn-sm w-100 mb-1'>update</button>
                            <button name='delete' class='btn btn-danger btn-sm w-100'>delete</button>
                            </td></form></tr>";
                }
                mysqli_close($conn);

                ?>
            </tbody>
        </table>
    </div>
</body>

</html>