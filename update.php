<?php include 'db.php'; ?>
<?php
$id = $_GET['id'];
$sql = "SELECT * FROM expenses WHERE id=$id";
$result = $conn->query($sql);
$row = $result ? $result->fetch_assoc() : null;

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $title = $_POST['title'];
    $amount = $_POST['amount'];
    $category = $_POST['category'];
    $date = $_POST['expense_date'];

    $sql = "UPDATE expenses SET title='$title', amount='$amount', category='$category', expense_date='$date' WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        header("Location: read.php");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Expense</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

<h2>Edit Expense</h2>
<?php if(!$row): ?>
    <div class="alert alert-danger">Record not found.</div>
<?php else: ?>
<form method="post" class="mt-3">
  <div class="mb-3">
    <label class="form-label">Title</label>
    <input type="text" name="title" value="<?php echo $row['title']; ?>" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Amount</label>
    <input type="number" step="0.01" name="amount" value="<?php echo $row['amount']; ?>" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Category</label>
    <select name="category" class="form-control" required>
      <option <?php if($row['category']=="Food") echo "selected"; ?>>Food</option>
      <option <?php if($row['category']=="Transport") echo "selected"; ?>>Transport</option>
      <option <?php if($row['category']=="Bills") echo "selected"; ?>>Bills</option>
      <option <?php if($row['category']=="Shopping") echo "selected"; ?>>Shopping</option>
      <option <?php if($row['category']=="Other") echo "selected"; ?>>Other</option>
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">Date</label>
    <input type="date" name="expense_date" value="<?php echo $row['expense_date']; ?>" class="form-control" required>
  </div>
  <button type="submit" class="btn btn-primary">Update</button>
  <a href="read.php" class="btn btn-secondary">Back</a>
</form>
<?php endif; ?>

</body>
</html>
