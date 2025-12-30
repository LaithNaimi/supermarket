<?php
session_start();

$user_type  = $_SESSION['user_type'];
$nationalid = $_SESSION['nationalid'];

$f = fopen("actions.txt", "a+"); {
    if (isset($_POST['feedback'])) {
        fwrite($f, "$nationalid go to feedback page at " . date("Y-m-d H:i:s") . "\n");
        fclose($f);
        header("Location: feedback.php");
    }

    if (isset($_POST['stats'])) {
        fwrite($f, "$nationalid go to stats page at " . date("Y-m-d H:i:s") . "\n");
        fclose($f);
        header("Location: stats.php");
    }

    if (isset($_POST['mso'])) {
        fwrite($f, "$nationalid go to Manage supplier offers page at " . date("Y-m-d H:i:s") . "\n");
        fclose($f);
        header("Location: Managesupplieroffers.php");
    }

    if (isset($_POST['sp'])) {
        fwrite($f, "$nationalid go to  supplier panel page at " . date("Y-m-d H:i:s") . "\n");
        fclose($f);
        header("Location: supplierpanel.php");
    }
    if (isset($_POST['edit'])) {
        fwrite($f, "$nationalid go to edit users at " . date("Y-m-d H:i:s") . "\n");
        fclose($f);
        header("Location: edituser.php");
    }

    if (isset($_POST['item'])) {
        fwrite($f, "$nationalid go to edit items at " . date("Y-m-d H:i:s") . "\n");
        fclose($f);
        header("Location: requestitem.php");
    }
    if (isset($_POST['shop'])) {
        fwrite($f, "$nationalid go to shop at " . date("Y-m-d H:i:s") . "\n");
        fclose($f);
        header("Location: viewitems.php");
    }
    if (isset($_POST['cart'])) {
        fwrite($f, "$nationalid go to cart at " . date("Y-m-d H:i:s") . "\n");
        fclose($f);
        header("Location: viewcart.php");
    }
    if (isset($_POST['wish'])) {
        fwrite($f, "$nationalid go to wish at " . date("Y-m-d H:i:s") . "\n");
        fclose($f);
        header("Location: wishlist.php");
    }
    if (isset($_POST['logout'])) {
        fwrite($f, "$nationalid log out at " . date("Y-m-d H:i:s") . "\n");
        fclose($f);
        session_destroy();
        header("Location: login.php");
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Home</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <script src="js/bootstrap.bundle.min.js"></script>
</head>

<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-success px-3">
        <span class="navbar-brand mx-auto">Super Market </span>

    </nav>
    <div class="container py-5">
        <div class="card mx-auto shadow" style="max-width: 500px;">
            <div class="card-body text-center">
                <h3 class="card-title mb-4">Welcome, <?php echo $_SESSION['username']; ?>!</h3>
                <form method="post" class="d-grid gap-3">
                    <?php
                    if ($_SESSION['user_type'] == 5) {
                        echo "<button type='submit' name='stats' class='btn btn-outline-danger btn-lg'>View Stats</button>";
                        echo "<button type='submit' name='mso' class='btn btn-outline-primary btn-lg'>Manage Supplier Offers</button>";
                        echo "<button type='submit' name='sp' class='btn btn-outline-info btn-lg'>Super Market Needs</button>";
                    }
                    if ($_SESSION['user_type'] > 3)
                        echo "<button type='submit' name='edit' class='btn btn-outline-warning btn-lg'>Edit Users</button>";

                    if ($_SESSION['user_type'] > 2)
                        echo "<button type='submit' name='item' class='btn btn-outline-primary btn-lg'>Request Items</button>";

                    if ($_SESSION['user_type'] == 2)
                        echo "<button type='submit' name='sp' class='btn btn-outline-info btn-lg'>Supplier Panel</button>";

                    ?>
                    <button type="submit" name="shop" class="btn btn-outline-success btn-lg">Go to Shop</button>
                    <button type="submit" name="cart" class="btn btn-outline-warning btn-lg">View My Shopping Cart</button>
                    <button type="submit" name="wish" class="btn btn-outline-primary btn-lg">Wish List</button>
                    <?php
                    if ($_SESSION['user_type'] <= 2)
                        echo "<button type='submit' name='feedback' class='btn btn-outline-info btn-lg'>Submit Feedback</button>";
                    ?>
                    <button type="submit" name="logout" class="btn btn-danger btn-lg">Log Out</button>
                </form>
            </div>
        </div>
    </div>

</body>

</html>