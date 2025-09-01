<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Expense List</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

<h2>💰 Daily Expense Tracker</h2>
<a href="create.php" class="btn btn-success mb-3">+ Add Expense</a>

<form method="get" class="row g-3 mb-3">
  <div class="col-md-3">
    <input type="date" name="from" class="form-control" placeholder="From">
  </div>
  <div class="col-md-3">
    <input type="date" name="to" class="form-control" placeholder="To">
  </div>
  <div class="col-md-3">
    <select name="category" class="form-control">
        <option value="">All Categories</option>
        <option value="Food">Food</option>
        <option value="Transport">Transport</option>
        <option value="Bills">Bills</option>
        <option value="Shopping">Shopping</option>
        <option value="Other">Other</option>
    </select>
  </div>
  <div class="col-md-3">
    <button type="submit" class="btn btn-primary">Filter</button>
  </div>
</form>

<table class="table table-bordered table-striped">
  <thead class="table-dark">
    <tr>
      <th>ID</th>
      <th>Title</th>
      <th>Amount</th>
      <th>Category</th>
      <th>Date</th>
      <th>Action</th>
    </tr>
  </thead>
  <tbody>

<?php
$where = "1=1";
if (!empty($_GET['from']) && !empty($_GET['to'])) {
    $from = $_GET['from'];
    $to = $_GET['to'];
    $where .= " AND expense_date BETWEEN '$from' AND '$to'";
}
if (!empty($_GET['category'])) {
    $cat = $_GET['category'];
    $where .= " AND category='$cat'";
}

$sql = "SELECT * FROM expenses WHERE $where ORDER BY expense_date DESC";
$result = $conn->query($sql);
$total = 0;

if ($result && $result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    $total += $row['amount'];
    echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['title']}</td>
            <td>{$row['amount']}</td>
            <td>{$row['category']}</td>
            <td>{$row['expense_date']}</td>
            <td>
              <a href='update.php?id={$row['id']}' class='btn btn-warning btn-sm'>Edit</a>
              <a href='delete.php?id={$row['id']}' class='btn btn-danger btn-sm'>Delete</a>
            </td>
          </tr>";
  }
} else {
  echo "<tr><td colspan='6' class='text-center'>No expenses found</td></tr>";
}
?>

  </tbody>
</table>

<h4 class="mt-3">Total Expenses: <span class="text-danger">৳ <?php echo $total; ?></span></h4>

</body>
</html>
