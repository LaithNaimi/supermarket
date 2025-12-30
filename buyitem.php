<?php
session_start();

$conn   = mysqli_connect('localhost', 'root', '', 'super_market');
if (isset($_POST['add'])) {

	$nationalid = $_SESSION['nationalid'];
	$itemid   	= $_POST['itemid'];
	$quantity 	= $_POST['quantity'];


	$q 			= "select iqty from items where iid = $itemid";
	$result 	= mysqli_query($conn, $q);
	$row 		= mysqli_fetch_assoc($result);

	if ($row['iqty'] < $quantity) {
		echo " <div class='alert alert-danger'>We have only $row[iqty] of this item.</div>";
	} else {

		$q 		  = "select quantity from cart where itemid = $itemid and userid = $nationalid";
		$result   = mysqli_query($conn, $q);
		$rows     = mysqli_num_rows($result);


		if ($rows > 0) {
			$quantity += $rows['quantity'];
			$q = "update cart set quantity = $quantity where itemid = $itemid and userid = $nationalid";
		} else
			$q = "insert into cart(userid, itemid, quantity)  values ('$nationalid', $itemid, $quantity)";



		$result = mysqli_query($conn, $q);
		$rows   = mysqli_affected_rows($conn);
		if ($rows > 0) {
			$f = fopen("actions.txt", "a+");
			fwrite($f, "$nationalid successfully add $quantity of  $itemid to cart at" . date("Y-m-d H:i:s") . "\n");
			fclose($f);
			echo '<div class="alert alert-success">Add to cart successful.</div>';
		} else
			echo '<div class="alert alert-danger">Add failed.</div>';
	}
}

if (isset($_POST['wish'])) {

	$nationalid = $_SESSION['nationalid'];
	$itemid   	= $_POST['itemid'];


	$q 	    = "select itemid from wishlist where itemid = $itemid and userid = $nationalid";
	$result = mysqli_query($conn, $q);
	$row 	= mysqli_num_rows($result);


	if ($row > 0)
		echo " <div class='alert alert-warning'>the item is already in the wish list.</div>";
	else {
		$q    	  = "insert into wishlist(userid, itemid)  values ('$nationalid', $itemid)";
		$result   = mysqli_query($conn, $q);
		$rows    = mysqli_affected_rows($conn);
		if ($rows > 0) {
			$f = fopen("actions.txt", "a+");
			fwrite($f, "$nationalid successfully add $itemid to wish list at" . date("Y-m-d H:i:s") . "\n");
			fclose($f);
			echo '<div class="alert alert-success">Add to wish list successful.</div>';
		} else
			echo '<div class="alert alert-danger">Add failed.</div>';
	}
}
mysqli_close($conn);

?>

<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<title>Item Info</title>
	<link href="css/bootstrap.min.css" rel="stylesheet">
	<script src="js/bootstrap.bundle.min.js"></script>
	<style>
		body {
			background-color: #f8f9fa;
			padding: 40px;
		}

		.container {
			background-color: #fff;
			padding: 30px;
			border-radius: 12px;
			box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
		}
	</style>
</head>

<body>

	<div class="container">
		<?php
		if (isset($_GET['itemid'])) {
			$conn = mysqli_connect('localhost', 'root', '', 'super_market');

			$itemid = ($_GET['itemid']);
			$q      = "select * from items where iid = $itemid";
			$result = mysqli_query($conn, $q);

			if ($row = mysqli_fetch_assoc($result)) {
				echo "<div class='row'>
              <div class='col-md-5 text-center'>
                <img src='$row[img]' class='img-fluid rounded' alt='Item Image'>
              </div>
              <div class='col-md-7'>
                <h2>$row[iname]</h2>
                <p><strong>Price:</strong> $row[price] JD</p>
                <p><strong>Expiry Date:</strong> $row[iexp]</p>
                <p><strong>Description:</strong> Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque eu erat lacus.</p>
                <form action='' method='POST' class='mt-4'>
                  <input type='hidden' name='itemid' value='$row[iid]'>
                  <div class='mb-3'>
                  <label for='quantity' class='form-label'><strong>Quantity:</strong></label>
                  <input type='number' name='quantity' id='quantity' class='form-control' value='1' min='1' required>
                  </div>
                  <button type='submit' class='btn btn-outline-success' name = 'add'>Add to Cart</button>
				  <button type='submit' class='btn btn-outline-success' name = 'wish'>Add to Wish List</button>
                  <a href='viewitems.php' class='btn btn-outline-success ms-2'>Back to Shop</a>
                </form>

              </div>
            </div>";
			} else {
				echo "<div class='alert alert-warning'>Item not found.</div>";
			}

			mysqli_close($conn);
		} else {
			echo "<div class='alert alert-danger'>Invalid item ID.</div>";
		}
		?>
	</div>

</body>

</html>