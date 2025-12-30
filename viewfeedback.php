<?php
session_start();
$conn = mysqli_connect('localhost', 'root', '', 'super_market');

$q = "select f.*, i.iname, p.name as customer_name from feedback f
    join items i on f.itemid = i.iid join profile p on f.userId = p.national_id";
$result = mysqli_query($conn, $q);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Customer Feedback</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <script src="js/bootstrap.bundle.min.js"></script>
</head>

<body class="bg-light">
    <nav class="navbar navbar-dark bg-info mb-4">
        <div class="container">
            <span class="navbar-brand">Customer Feedback</span>
            <a href="home.php" class="btn btn-light text-info">Home</a>
        </div>
    </nav>

    <div class="container">
        <h3 class="text-info mb-4">Recent Feedback</h3>
        <table class="table table-bordered table-striped">
            <thead class="table-info">
                <tr>
                    <th>Customer</th>
                    <th>Item</th>
                    <th>Rating</th>
                    <th>Comment</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                        <td>$row[customer_name]</td>
                        <td>$row[iname]</td>
                        <td>$row[rating] / 5</td>
                        <td>$row[comment]</td>
                        <td>$row[feedback_date]</td>
                    </tr>";
                }
                mysqli_close($conn);
                ?>
            </tbody>
        </table>
    </div>
</body>

</html>