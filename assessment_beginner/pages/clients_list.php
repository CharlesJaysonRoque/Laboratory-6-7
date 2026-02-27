<?php
include "../db.php";
$result = mysqli_query($conn, "SELECT * FROM clients ORDER BY client_id DESC");
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Clients</title>
  <link rel="stylesheet" href="/assessment_beginner/assets/nav_styles.css">
  <link rel="stylesheet" href="/assessment_beginner/assets/clients_styles.css">
</head>
<body>
<?php 
include "../nav.php"; 

$result = mysqli_query($conn, "SELECT * FROM clients");
?>

<div class="page-container">
  <h2>Clients</h2>
  <a href="clients_add.php" class="add-btn">+ Add Client</a>

  <table>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Email</th>
      <th>Phone</th>
      <th>Address</th>
      <th>Action</th>
    </tr>
    <?php if($result && mysqli_num_rows($result) > 0): ?>
        <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
          <td><?php echo $row['client_id']; ?></td>
          <td><?php echo $row['full_name']; ?></td>
          <td><?php echo $row['email']; ?></td>
          <td><?php echo $row['phone']; ?></td>
          <td><?php echo $row['address']; ?></td>
          <td>
            <a href="clients_edit.php?id=<?php echo $row['client_id']; ?>">Edit</a>
          </td>
        </tr>
        <?php } ?>
    <?php else: ?>
        <tr>
          <td colspan="6" style="text-align:center;">No clients found.</td>
        </tr>
    <?php endif; ?>
  </table>
</div>
</body>
</html>