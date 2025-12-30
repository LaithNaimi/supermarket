<?php
session_start();

$conn = mysqli_connect('localhost', 'root', '', 'super_market');

if (isset($_POST['submit_offer'])) {
    $supplier = $_SESSION['nationalid'];
    $idrequest = $_POST['rid'];
    $price = $_POST['price'];
    $date = $_POST['date'];
    $q = "insert into supplier_offers (supplier_id, requestID, price, exp) values ('$supplier', $idrequest, $price, '$date')";
    //echo "<div class='alert alert-success'>$q</div>";

    mysqli_query($conn, $q);
    echo "<div class='alert alert-success'>Offer submitted successfully!</div>";
}

$q = "select * from supply_requests where status = 1";
$requests = mysqli_query($conn, $q);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Submit Offer</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <script src="js/bootstrap.bundle.min.js"></script>
</head>

<body class="bg-light">
    <nav class="navbar navbar-info bg-info mb-4">
        <div class="container">
            <span class="navbar-brand text-light">Supplier Panel</span>
            <a href="home.php" class="btn btn-light text-info">Home</a>
        </div>
    </nav>

    <div class="container">
        <h3 class="text-info mb-4">Items Needed by Supermarket</h3>

        <table class="table table-bordered table-striped">
            <thead class="table-info">
                <tr>
                    <th>Image</th>
                    <th>Item</th>
                    <th>Requested Quantity</th>
                    <th>Your Price (One Piece JD)</th>
                    <th>Expiration date</th>
                    <th>Submit</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($requests)) {
                    echo "<tr><form method='POST'>
                            <td><img src='$row[image]' alt='$row[iname]' width='70' height='70'></td>
                            <td>$row[iname]</td>
                            <td>$row[quantity]</td>
                            <td><input type='number' step='0.01' min='0' name='price' class='form-control' placeholder='Enter price' required>
                            </td><td><input type='date' name='date' class='form-control' required>
                            </td><td>
                                <input type='hidden' name='rid' value='$row[id]'>
                                <button type='submit' name='submit_offer' class='btn btn-success btn-sm'>Submit Offer</button>
                            </td></form></tr>";
                }
                mysqli_close($conn);
                ?>
            </tbody>
        </table>
    </div>
</body>

</html>