<?php
session_start();


$nationalid = $_SESSION['nationalid'];
$conn = mysqli_connect('localhost', 'root', '', 'super_market');

if (isset($_POST['update'])) {
    $f = fopen("actions.txt", "a+");
    foreach ($_POST['quantities'] as $itemid => $qty) {
        if ($qty <= 0) {
            $q = "delete from cart where itemid = $itemid AND userid = '$nationalid'";
            mysqli_query($conn, $q);
            fwrite($f, "$nationalid removed item $itemid from cart at " . date("Y-m-d H:i:s") . "\n");
        } else {
            $q = "update cart set quantity = $qty where itemid = $itemid AND userid = '$nationalid'";
            mysqli_query($conn, $q);
            fwrite($f, "$nationalid updated item $itemid to $qty in cart at " . date("Y-m-d H:i:s") . "\n");
        }
    }
    fclose($f);
}

if (isset($_POST['buy'])) {
    $error = false;
    $q = "select cart.itemid, cart.quantity as cart_qty, items.iname, items.iqty as stock_qty, items.price
        from cart join items on cart.itemid = items.iid where cart.userid = '$nationalid'";
    $result = mysqli_query($conn, $q);
    $itemsToBuy = [];

    while ($row = mysqli_fetch_assoc($result)) {
        if ($row['cart_qty'] > $row['stock_qty']) {
            $error = true;
            echo "<div class='alert alert-danger'>'Not enough stock for item '$row[iname]'. Available: $row[stock_qty], Requested: $row[cart_qty]<br>  '</div>";
        } else {
            $itemsToBuy[] = $row;
        }
    }
    if (!$error) {
        foreach ($itemsToBuy as $item) {
            $itemid = $item['itemid'];
            $qty    = $item['cart_qty'];
            $newQty = $item['stock_qty'] - $qty;
            $total  = $item['price'] * $qty;

            $q = "update items set iqty = $newQty where iid = $itemid";
            mysqli_query($conn, $q);

            $q = "insert into sales (userId, itemid, quantity, total_price) values ('$nationalid', $itemid, $qty, $total)";
            mysqli_query($conn, $q);
        }

        $q = "delete from cart where userid = '$nationalid'";
        mysqli_query($conn, $q);

        $f = fopen("actions.txt", "a+");
        fwrite($f, "$nationalid completed purchase at " . date("Y-m-d H:i:s") . "\n");
        fclose($f);

        echo '<div class="alert alert-success">Thank you for your purchase! Your order has been processed.</div>';
    }
}

if (isset($_POST['home'])) {
    mysqli_close($conn);
    header("Location: home.php");
}

$q = "select items.iname, items.price, cart.itemid, cart.quantity from cart
    join items ON cart.itemid = items.iid where cart.userid = '$nationalid'";
$result = mysqli_query($conn, $q);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>My Shopping Cart</title>
    <link href="css/bootstrap.min.css" rel="stylesheet" />
    <script src="js/bootstrap.bundle.min.js"></script>
</head>

<body>
    <div class="container my-5">
        <h2 class="mb-4 text-warning">My Shopping Cart</h2>
        <?php
        $row = mysqli_num_rows($result);
        if ($row == 0) {
            echo '<div class="alert alert-warning">Your cart is empty.</div>
                <a href="viewitems.php" class="btn btn-outline-warning">Back to Shop</a>
                <a href="home.php" class="btn btn-outline-warning">Back to Home</a>';
        } else {
            echo "<form method='post'>
                <table class='table table-bordered text-center align-middle'>
                <thead class='table-warning'><tr>
                    <th>Item Name</th>
                    <th>Price (JD)</th>
                    <th>Quantity</th>
                <th>totalItem (JD)</th>
                </tr></thead><tbody>";
            $total = 0;
            while ($item = mysqli_fetch_assoc($result)) {
                $totalItem = $item['quantity'] * $item['price'];
                $total += $totalItem;
                echo "<tr>
                    <td>$item[iname]</td>
                    <td>$item[price]</td>
                    <td>
                    <input type='number' name='quantities[$item[itemid]]' value='$item[quantity]' min='0' class='form-control' style='width: 80px; margin: auto;'>
                    <small class='text-muted'>Set 0 to remove</small>
                    </td>
                    <td>$totalItem</td>
                </tr>";
            }
            echo "</tbody><tfoot><tr>
                        <th colspan='3' class='text-end'>Total:</th>
                        <th>$total JD</th>
                        </tr></tfoot>
                </table>
                <div class='d-flex justify-content-between'>
                    <button type='submit' name='update' class='btn btn-outline-warning'>update Cart</button>
                    <button type='submit' name='home' class='btn btn-outline-warning'>Go To Home</button>
                    <button type='submit' name='buy' class='btn btn-warning'>Buy Now</button>
                </div>
            </form>";
        }

        mysqli_close($conn);
        ?>
    </div>
</body>

</html>