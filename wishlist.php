<?php
session_start();

$nationalid = $_SESSION['nationalid'];
$conn = mysqli_connect('localhost', 'root', '', 'super_market');

if (isset($_POST['remove'])) {
    $itemid = intval($_POST['remove']);
    $q = "delete from wishlist where userid = '$nationalid' and itemid = $itemid";
    mysqli_query($conn, $q);
}

if (isset($_POST['add'])) {
    $itemid = $_POST['add'];

    $q = "select * from cart where userid = '$nationalid' and itemid = $itemid";
    $result = mysqli_query($conn, $q);

    if (mysqli_num_rows($result) == 0) {
        $q = "insert into cart (userid, itemid, quantity) values ('$nationalid', $itemid, 1)";
        mysqli_query($conn, $q);
    }

    $q = "delete from wishlist where userid = '$nationalid' and itemid = $itemid";
    mysqli_query($conn, $q);
}

$query = "select items.iname, items.price, items.iid from wishlist
    join items on wishlist.itemid = items.iid where wishlist.userid = '$nationalid'";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>My Wishlist</title>
    <link href="css/bootstrap.min.css" rel="stylesheet" />
    <script src="js/bootstrap.bundle.min.js"></script>
</head>

<body>
    <div class="container my-5">
        <h2 class="mb-4 text-primary">My Wishlist</h2>

        <?php
        if (mysqli_num_rows($result) == 0) {
            echo '<div class="alert alert-info">Your wishlist is empty.</div>';
        } else {
            echo "<form method='post'>
                <table class='table table-bordered text-center align-middle'>
                    <thead class='table-primary'>
                        <tr>
                        <th>Item Name</th>
                        <th>Price (JD)</th>
                        <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>";
            while ($item = mysqli_fetch_assoc($result)) {
                echo "<tr>
                    <td>$item[iname]</td>
                    <td>$item[price]</td>
                    <td><button type='submit' name='add' value='$item[iid]' class='btn btn-success btn-sm'>Add to Cart</button>
                    <button type='submit' name='remove' value='$item[iid]' class='btn btn-danger btn-sm'>Remove</button>
                    </td></tr>";
            }
            echo " </tbody></table></form>";
        }
        echo ' <a href="viewitems.php" class="btn btn-outline-primary">Go To Shop</a>
              <a href="home.php" class="btn btn-outline-primary">Go To Home</a>';
        mysqli_close($conn);
        ?>
    </div>
</body>

</html>