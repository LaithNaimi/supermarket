<?php
session_start();
$conn = mysqli_connect('localhost', 'root', '', 'super_market');

if (isset($_POST['approve'])) {
    $offerid = $_POST['offerid'];
    $iname   = $_POST['iname'];
    $sprice  = $_POST['sprice'];


    $q      = "select * from supplier_offers where id = $offerid";
    $result = mysqli_query($conn, $q);
    $rowO   = mysqli_fetch_assoc($result);

    $requestid = $rowO['requestID'];
    $pprice    = $rowO['price'];
    $iexp      = $rowO['exp'];

    $q      = "select * from supply_requests where id = $requestid";
    $result = mysqli_query($conn, $q);
    $rowR   = mysqli_fetch_assoc($result);

    $itemname = $rowR['iname'];
    $image    = $rowR['image'];
    $quantity = $rowR['quantity'];
    $amount   = $quantity * $pprice;


    $q      = "insert into expenses (category, amount) values ('$itemname', $amount)";
    $result = mysqli_query($conn, $q);


    $q      = "select * from items where iname = '$itemname'";
    $result = mysqli_query($conn, $q);

    if (mysqli_num_rows($result) > 0) {
        $row       = mysqli_fetch_assoc($result);
        $quantity += $row['iqty'];

        $q = "update items set  price=$sprice, iqty= $quantity,iexp = '$iexp', img = '$image', wprice = $pprice  where iname = '$itemname'";
        mysqli_query($conn, $q);
    } else {
        $q = "insert into items (iname, price, iqty, iexp, img) values ('$itemname', $sprice, $quantity, '$iexp', '$image')";
        mysqli_query($conn, $q);
    }
    $q = "delete from supply_requests where id = $requestid";


    // stoped here...

    mysqli_query($conn, "update supply_requests set status = 2 where id = $requestid");
    $q = "delete from supplier_offers where id = $offerid";
    mysqli_query($conn, $q);
    echo '<div class="alert alert-success">The offer was approved</div>';
}
if (isset($_POST['reject'])) {
    $offerid = $_POST['offerid'];
    $iname   = $_POST['iname'];
    $sprice  = $_POST['sprice'];

    echo '<div class="alert alert-success">The offer was rejected</div>';
}

$q = " select o.id as offerid, o.supplier_id, o.requestID, o.price, o.offer_date,o.exp, i.iname, i.image, i.quantity
        from supplier_offers o join supply_requests i on o.requestID = i.id";
$result = mysqli_query($conn, $q);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Review Supplier Offers</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <script src="js/bootstrap.bundle.min.js"></script>
</head>

<body class="bg-light">
    <nav class="navbar navbar-dark bg-primary mb-4">
        <div class="container">
            <span class="navbar-brand">Manage Supplier Offers</span>
            <a href="home.php" class="btn btn-light text-primary">Home</a>
        </div>
    </nav>

    <div class="container">
        <h3 class="text-primary mb-4">Pending Supplier Offers</h3>

        <table class="table table-bordered table-striped">
            <thead class="table-primary">
                <tr>
                    <th>Image</th>
                    <th>Item</th>
                    <th>Quantity</th>
                    <th>Purchase Price (JD)</th>
                    <th>Expiration date</th>
                    <th>Supplier ID</th>
                    <th>selling Price (JD)</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr><form method='POST'>
                            <td><img src='$row[image]' alt='$row[iname]' width='70' height='70'></td>
                            <td> <input type='text' name='iname' value='$row[iname]' class='form-control mt-1' readonly></td>
                            <td>$row[quantity] </td>
                            <td>$row[price]</td>
                            <td>$row[exp] </td>
                            <td>$row[supplier_id] </td>
                            <td> <input type='number' step='0.01' min = '0' name='sprice' class='mt-1 form-control'>
                            </td>
                            <td>
                                <input type='hidden' name='offerid' value='$row[offerid]'>
                                <button type='submit' name='approve' class='btn btn-success btn-sm'>Approve</button>
                                <button type='submit' name='reject' class='btn btn-danger btn-sm'> Reject </button>
                            </td></form></tr>";
                }
                mysqli_close($conn);
                ?>
            </tbody>
        </table>
    </div>
</body>

</html>