<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Expense</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

<?php
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $title = $_POST['title'];
    $amount = $_POST['amount'];
    $category = $_POST['category'];
    $date = $_POST['expense_date'];

    $sql = "INSERT INTO expenses (title, amount, category, expense_date) VALUES ('$title', '$amount', '$category', '$date')";
    if ($conn->query($sql) === TRUE) {
        echo "<div class='alert alert-success'>✅ Expense added successfully!</div>";
    } else {
        echo "<div class='alert alert-danger'>Error: ".$conn->error."</div>";
    }
}
?>

<h2>Add New Expense</h2>
<form method="post" class="mt-3">
  <div class="mb-3">
    <label class="form-label">Title</label>
    <input type="text" name="title" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Amount</label>
    <input type="number" step="0.01" name="amount" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Category</label>
    <select name="category" class="form-control" required>
        <option value="Food">Food</option>
        <option value="Transport">Transport</option>
        <option value="Bills">Bills</option>
        <option value="Shopping">Shopping</option>
        <option value="Other">Other</option>
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">Date</label>
    <input type="date" name="expense_date" class="form-control" required>
  </div>
  <button type="submit" class="btn btn-primary">Save</button>
  <a href="read.php" class="btn btn-secondary">Back</a>
</form>

</body>
</html>
