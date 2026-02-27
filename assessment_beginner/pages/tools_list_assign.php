<?php
include "../db.php";
 
$message = "";
 
// ASSIGN TOOL
if (isset($_POST['assign'])) {
  $booking_id = $_POST['booking_id'];
  $tool_id = $_POST['tool_id'];
  $qty = $_POST['qty_used'];
 
  $toolRow = mysqli_fetch_assoc(mysqli_query($conn, "SELECT quantity_available FROM tools WHERE tool_id=$tool_id"));
 
  if ($qty > $toolRow['quantity_available']) {
    $message = "Not enough available tools!";
  } else {
    mysqli_query($conn, "INSERT INTO booking_tools (booking_id, tool_id, qty_used)
      VALUES ($booking_id, $tool_id, $qty)");
 
    mysqli_query($conn, "UPDATE tools SET quantity_available = quantity_available - $qty WHERE tool_id=$tool_id");
 
    $message = "Tool assigned successfully!";
  }
}
 
$tools = mysqli_query($conn, "SELECT * FROM tools ORDER BY tool_name ASC");
$bookings = mysqli_query($conn, "SELECT booking_id FROM bookings ORDER BY booking_id DESC");
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Tools</title>
  <link rel="stylesheet" href="/assessment_beginner/assets/nav_styles.css">
  <link rel="stylesheet" href="/assessment_beginner/assets/tools_list_assign_styles.css">
</head>
<body>

<?php include "../nav.php"; ?>

<div class="page-container">

  <h2>Tools / Inventory</h2>

  <?php if(!empty($message)) { ?>
    <p class="success-msg"><?php echo $message; ?></p>
  <?php } ?>

  <h3>Available Tools</h3>

  <table>
    <tr>
      <th>Name</th>
      <th>Total</th>
      <th>Available</th>
    </tr>

    <?php while($t = mysqli_fetch_assoc($tools)) { ?>
      <tr>
        <td><?php echo htmlspecialchars($t['tool_name']); ?></td>
        <td><?php echo $t['quantity_total']; ?></td>
        <td><?php echo $t['quantity_available']; ?></td>
      </tr>
    <?php } ?>
  </table>

  <hr class="divider">

  <h3>Assign Tool to Booking</h3>

  <div class="form-card">
    <form method="post">

      <label>Booking ID</label>
      <select name="booking_id" required>
        <?php while($b = mysqli_fetch_assoc($bookings)) { ?>
          <option value="<?php echo $b['booking_id']; ?>">
            #<?php echo $b['booking_id']; ?>
          </option>
        <?php } ?>
      </select>

      <label>Tool</label>
      <select name="tool_id" required>
        <?php
          $tools2 = mysqli_query($conn, "SELECT * FROM tools ORDER BY tool_name ASC");
          while($t2 = mysqli_fetch_assoc($tools2)) {
        ?>
          <option value="<?php echo $t2['tool_id']; ?>">
            <?php echo htmlspecialchars($t2['tool_name']); ?>
            (Avail: <?php echo $t2['quantity_available']; ?>)
          </option>
        <?php } ?>
      </select>

      <label>Qty Used</label>
      <input type="number" name="qty_used" min="1" value="1" required>

      <button type="submit" name="assign">Assign</button>

    </form>
  </div>

</div>

</body>
</html>