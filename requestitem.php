<?php
session_start();
$conn = mysqli_connect('localhost', 'root', '', 'super_market');

if (isset($_POST['request'])) {
    $iname = $_POST['iname'];
    $img   = $_POST['image'];
    $iqty  = $_POST['quantity'];

    $q = "insert into supply_requests (iname, quantity, image) values ('$iname', $iqty, '$img')";
    mysqli_query($conn, $q);
    echo '<div class="alert alert-success">Successfilly Request</div>';
}
$result = null;
$q = "select * from items";
if (isset($_GET['search']) && ($_GET['search']) !== '') {
    $search = $_GET['search'];
    $q = "select * from items where iname like '%$search%'";
}
$result = mysqli_query($conn, $q);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Request Items</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <script src="js/bootstrap.bundle.min.js"></script>
</head>

<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
        <div class="container">
            <a href="home.php" class="btn btn-light text-primary">Home</a>
        </div>
    </nav>

    <div class="container mt-5">
        <h2 class="mb-4 text-primary">Manage Items</h2>
        <form method="GET" class="mb-3">
            <div class="input-group">
                <?php
                $v = isset($_GET['search']) ? $_GET['search'] : '';
                echo "<input type='text' name='search' class='form-control' placeholder='Search by item name...' value='$v'>
				<button class='btn btn-outline-primary' type='submit'>Search</button>";
                ?>
            </div>
        </form>

        <form method="POST" class="mb-4">
            <div class="row g-2">
                <div class="col-md-3">
                    <input type="text" name="iname" class="form-control" placeholder="Item Name" required>
                </div>

                <div class="col-md-3">
                    <input type="number" name="quantity" min="0" class="form-control" placeholder="Item Quantity" required>
                </div>
                <div class="col-md-3">
                    <input type="url" name="image" class="form-control" placeholder="Item Image URL" required>
                </div>
                <div class="col-md-3">
                    <button type="submit" name="request" class="btn btn-primary w-100">Request To Add Item</button>
                </div>
            </div>
        </form>

        <table class="table table-bordered table-striped text-center">
            <thead class="table-primary">
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Price (JD)</th>
                    <th>Quantity</th>
                    <th>Expiry</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                while ($item = mysqli_fetch_assoc($result)) {
                    echo "<tr><form method='POST' class='align-middle'>
                            <input type='hidden' name='iid' value='$item[iid]'>
                            <input type='hidden' name='image' value='$item[img]'>
                            <td><img src='$item[img]' alt='$item[iname]' width='70' height='70'></td>
                            <td><input type='text' name='iname' class='form-control' value='$item[iname]' readonly></td>
                            <td><input type='number' name='price' step='0.01' class='form-control' value='$item[price]' readonly></td>
                            <td>
                                <input type='number' name='quantity' class='form-control mt-1' min = '0' placeholder='Add quantity' required>
                                Current: <strong>$item[iqty]</strong><br>
                            </td>
                            <td><input type='date' name='iexp' class='form-control' value='$item[iexp]' readonly></td>
                            <td>
                                        <button type='submit' name='request' class='btn btn-primary btn-sm'>Request</button>
                            </td></form></tr>";
                }
                mysqli_close($conn);
                ?>
            </tbody>
        </table>
    </div>
</body>

</html>