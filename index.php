<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>SpendWise Tracker</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container">
        <h2>Add Expense</h2>
        <form action="process.php" method="POST">
            <input type="text" name="item_name" placeholder="Item Name" required>
            <input type="number" name="amount" placeholder="Amount" step="0.01" required>
            <input type="text" name="category" placeholder="Category" required>
            <button type="submit">Add</button>
        </form>

        <h2>Recent Expenses</h2>
        <table>
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Amount</th>
                    <th>Category</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $total = 0;
                $result = $conn->query("SELECT * FROM expenses ORDER BY created_at DESC");
                while($row = $result->fetch_assoc()) {
                    $total += $row['amount'];
                    echo "<tr>
                            <td>{$row['item_name']}</td>
                            <td>{$row['amount']}</td>
                            <td>{$row['category']}</td>
                            <td>{$row['created_at']}</td>
                            <td><a href='delete.php?id={$row['id']}' class='delete-btn' onclick='return confirm(\"Are you sure you want to delete this expense?\")'>Delete</a></td>
                          </tr>";
                }
                ?>
            </tbody>
        </table>

        <div class="total-section">
            Total Expenses: ₹<?php echo number_format($total, 2); ?>
        </div>
    </div>

</body>
</html>s