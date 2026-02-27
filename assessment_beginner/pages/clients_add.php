<?php
include "../db.php";
 
$message = "";
 
if (isset($_POST['save'])) {
  $full_name = $_POST['full_name'];
  $email = $_POST['email'];
  $phone = $_POST['phone'];
  $address = $_POST['address'];
 
  if ($full_name == "" || $email == "") {
    $message = "Name and Email are required!";
  } else {
    $sql = "INSERT INTO clients (full_name, email, phone, address)
            VALUES ('$full_name', '$email', '$phone', '$address')";
    mysqli_query($conn, $sql);
    header("Location: clients_list.php");
    exit;
  }
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Add Client</title>
    <link rel="stylesheet" href="/assessment_beginner/assets/nav_styles.css">
    <link rel="stylesheet" href="/assessment_beginner/assets/clients_styles_add.css">
</head>
<body>
<?php include "../nav.php"; ?>

<div class="page-container">
    <h2>Add Client</h2>

    <?php if(!empty($message)): ?>
        <p class="message"><?php echo $message; ?></p>
    <?php endif; ?>

    <form method="post">
        <label>Full Name*</label>
        <input type="text" name="full_name" required>

        <label>Email*</label>
        <input type="email" name="email" required>

        <label>Phone</label>
        <input type="text" name="phone">

        <label>Address</label>
        <input type="text" name="address">

        <button type="submit" name="save">Save</button>
    </form>
</div>
</body>
</html>