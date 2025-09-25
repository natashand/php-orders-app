<?php
try {
    $pdo = new PDO('mysql:host=db;dbname=testdb;charset=utf8', 'root', 'root');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

$sort = $_GET['sort'] ?? 'id';
$order = $_GET['order'] ?? 'ASC';
$valid_columns = ['id', 'title', 'cost', 'name'];

if (!in_array($sort, $valid_columns)) {
    $sort = 'id';
}
if (!in_array($order, ['ASC', 'DESC'])) {
    $order = 'ASC';
}

$sql = "SELECT o.id, o.title, o.cost, u.name 
        FROM orders o 
        JOIN users u ON o.user_id = u.id 
        ORDER BY " . ($sort === 'name' ? 'u.name' : 'o.' . $sort) . " " . $order;

$stmt = $pdo->prepare($sql);
$stmt->execute();
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders Table</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 10px;
        }

        #filter {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
            box-sizing: border-box;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        @media (min-width: 601px) {
            table {
                display: table;
            }

            thead {
                display: table-header-group;
            }

            tbody {
                display: table-row-group;
            }

            tr {
                display: table-row;
                margin-bottom: 0;
            }

            th,
            td {
                display: table-cell;
                padding: 8px;
                text-align: left;
                border: 1px solid #ddd;
            }

            td:before {
                content: none;
            }

            th {
                background-color: #f2f2f2;
            }
        }
    </style>
</head>

<body>
    <input type="text" id="filter" placeholder="Filter by user name...">

    <table id="ordersTable">
        <thead>
            <tr>
                <th><a href="?sort=id&order=<?php echo ($sort === 'id' && $order === 'ASC') ? 'DESC' : 'ASC'; ?>">ID</a></th>
                <th><a href="?sort=title&order=<?php echo ($sort === 'title' && $order === 'ASC') ? 'DESC' : 'ASC'; ?>">Title</a></th>
                <th><a href="?sort=cost&order=<?php echo ($sort === 'cost' && $order === 'ASC') ? 'DESC' : 'ASC'; ?>">Cost</a></th>
                <th><a href="?sort=name&order=<?php echo ($sort === 'name' && $order === 'ASC') ? 'DESC' : 'ASC'; ?>">User Name</a></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['id']); ?></td>
                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                    <td><?php echo htmlspecialchars($row['cost']); ?></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <script>
        document.getElementById('filter').addEventListener('input', function() {
            const filterValue = this.value.toLowerCase();
            const rows = document.querySelectorAll('#ordersTable tbody tr');
            rows.forEach(row => {
                const userName = row.querySelector('td:nth-of-type(4)').textContent.toLowerCase();
                row.style.display = userName.includes(filterValue) ? '' : 'none';
            });
        });
    </script>
</body>

</html>