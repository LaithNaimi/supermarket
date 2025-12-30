<?php

$conn = mysqli_connect('localhost', 'root', '', 'super_market');
$q = "select sum(salary) as total from profile where user_type in (2, 3)";
$result = mysqli_query($conn, $q);
$row = mysqli_fetch_assoc($result);
$totalSalary  = $row['total'];

$q = "select count(*) as total from profile where user_type = 4";
$result = mysqli_query($conn, $q);
$row = mysqli_fetch_assoc($result);
$NOmanager = $row['total'];

$q = "select count(*) as total from profile where user_type = 3";
$result = mysqli_query($conn, $q);
$row = mysqli_fetch_assoc($result);
$NOemployee = $row['total'];

$q = "select count(*) as total from profile where user_type = 2";
$result = mysqli_query($conn, $q);
$row = mysqli_fetch_assoc($result);
$NOsupplier = $row['total'];

$q = "select count(*) as total from profile where user_type = 1";
$result = mysqli_query($conn, $q);
$row = mysqli_fetch_assoc($result);
$NOcustomer = $row['total'];


$q = "select i.iname, sum(s.quantity) as total from sales s join items i on s.itemid = i.iid 
        group by s.itemid order by total desc limit 1";
$result = mysqli_query($conn, $q);
$topItem = mysqli_fetch_assoc($result);


$q = "select iname, iqty from items where iqty < 10";
$low = mysqli_query($conn, $q);

$q = "select sum(iqty * price) as total from items";
$result = mysqli_query($conn, $q);
$row = mysqli_fetch_assoc($result);
$totalStockValue = $row['total'];

$q = "select sum(total_price) as total from sales";
$result = mysqli_query($conn, $q);
$row = mysqli_fetch_assoc($result);
$totalRevenue = $row['total'];


$q = "select sum(amount) as total from expenses";
$result = mysqli_query($conn, $q);
$row = mysqli_fetch_assoc($result);
$totalExpenses = $row['total'];

$q = "select avg(rating) as avg from feedback";
$result = mysqli_query($conn, $q);
$row = mysqli_fetch_assoc($result);
$avgRating = $row['avg'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Stats Dashboard</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <script src="js/bootstrap.bundle.min.js"></script>
</head>

<body class="bg-light">

    <nav class="navbar navbar-dark bg-danger mb-4">
        <div class="container">
            <span class="navbar-brand">Supermarket Stats</span>
            <a href="viewfeedback.php" class="btn btn-light text-danger">View Feedbacks</a>
            <a href="home.php" class="btn btn-light text-danger">Home</a>
        </div>
    </nav>

    <div class="container">
        <h2 class="text-danger mb-4">Store Overview</h2>
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card bg-primary text-white shadow">
                    <div class="card-body">
                        <h5 class="card-title">Total Employee Salary</h5>
                        <?php
                        echo "<p class='card-text'>$totalSalary JD</p>";
                        ?>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-success text-white shadow">
                    <div class="card-body">
                        <h5 class="card-title">Total Revenue</h5>
                        <?php
                        echo "<p class='card-text'>$totalRevenue JD</p>";
                        ?>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-warning text-white shadow">
                    <div class="card-body">
                        <h5 class="card-title">Total Stock Value</h5>
                        <?php
                        echo "<p class='card-text'>$totalStockValue JD</p>";
                        ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card bg-danger text-white shadow">
                    <div class="card-body">
                        <h5 class="card-title">Total Expenses</h5>
                        <?php
                        echo "<p class='card-text'>$totalExpenses JD</p>";
                        ?>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-info text-white shadow">
                    <div class="card-body">
                        <h5 class="card-title">Average Feedback Rating</h5>
                        <?php
                        echo "<p class='card-text'>$avgRating / 5</p>";
                        ?>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-secondary text-white shadow">
                    <div class="card-body">
                        <h5 class="card-title">Top Selling Item</h5>
                        <?php
                        echo "<p class='card-text'>$topItem[iname] ($topItem[total] sold)</p>";
                        ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <div class="card border-success shadow">
                    <div class="card-body">
                        <h5 class="card-title text-success">Low Stock Items (Less Than 10)</h5>
                        <ul class="list-group list-group-flush">
                            <?php
                            while ($row = mysqli_fetch_assoc($low))
                                echo "
                                <li class='list-group-item d-flex justify-content-between align-items-center'>
                                 $row[iname] <span class='badge bg-danger'>$row[iqty]</span>
                                </li>";
                            mysqli_close($conn);
                            ?>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card border-secondary shadow">
                    <div class="card-body">
                        <h5 class="card-title text-secondary">User Stats</h5>
                        <?php
                        echo "<p><strong>Manager:</strong> $NOmanager </p>
                        <p><strong>Employees:</strong> $NOemployee </p>
                        <p><strong>Supplier:</strong> $NOsupplier </p>
                        <p><strong>Customers:</strong> $NOcustomer </p>";
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>