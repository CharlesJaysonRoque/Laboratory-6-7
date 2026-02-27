<?php
include "../db.php";

/* ============================
   SOFT DELETE (Deactivate)
   ============================ */
if (isset($_GET['delete_id'])) {
    $delete_id = (int) $_GET['delete_id']; // secure

    mysqli_query($conn, "UPDATE services SET is_active=0 WHERE service_id=$delete_id");

    header("Location: services_list.php");
    exit;
}

/* ============================
   FETCH ALL SERVICES
   ============================ */
$result = mysqli_query($conn, "SELECT * FROM services ORDER BY service_id DESC");
?>

<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Services</title>

  <!-- Re-applied CSS -->
  <link rel="stylesheet" href="/assessment_beginner/assets/nav_styles.css">
  <link rel="stylesheet" href="/assessment_beginner/assets/services_list_styles.css">
</head>
<body>
<?php include "../nav.php"; ?>
<div class="page-container">
  <h2>Services</h2>
  <div class="top-bar">
    <a href="services_add.php" class="btn-add">+ Add Service</a>
  </div>
  <table>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Rate</th>
      <th>Status</th>
      <th>Action</th>
    </tr>
    <?php if($result && mysqli_num_rows($result) > 0): ?>
        <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
          <td><?php echo $row['service_id']; ?></td>
          <td><?php echo htmlspecialchars($row['service_name']); ?></td>
          <td>₱<?php echo number_format($row['hourly_rate'],2); ?></td>
          <td>
            <?php if($row['is_active'] == 1): ?>
                <span class="badge badge-yes">Active</span>
            <?php else: ?>
                <span class="badge badge-no">Inactive</span>
            <?php endif; ?>
          </td>
          <td>
            <a href="services_edit.php?id=<?php echo $row['service_id']; ?>">Edit</a>
            <?php if ($row['is_active'] == 1): ?>
              |
              <a href="services_list.php?delete_id=<?php echo $row['service_id']; ?>"
                 onclick="return confirm('Deactivate this service?')"
                 class="deactivate-link">
                 Deactivate
              </a>
            <?php endif; ?>
          </td>
        </tr>
        <?php } ?>
    <?php else: ?>
        <tr>
          <td colspan="5" style="text-align:center;">No services found.</td>
        </tr>
    <?php endif; ?>
  </table>
</div>
</body>
</html>