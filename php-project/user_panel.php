<?php
session_start();
include 'db.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$message = '';

// Add item
if (isset($_POST['add']) && $_SESSION['can_add']) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $quantity = $_POST['quantity'];
    $sql = "INSERT INTO inventory (name, quantity, user_id) VALUES ('$name', $quantity, $user_id)";
    if (mysqli_query($conn, $sql)) {
        $message = 'Item added.';
    }
}

// Update item
if (isset($_POST['update']) && $_SESSION['can_update']) {
    $item_id = $_POST['item_id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $quantity = $_POST['quantity'];
    $sql = "UPDATE inventory SET name='$name', quantity=$quantity WHERE id=$item_id AND user_id=$user_id";
    if (mysqli_query($conn, $sql)) {
        $message = 'Item updated.';
    }
}

// Delete item
if (isset($_POST['delete']) && $_SESSION['can_delete']) {
    $item_id = $_POST['item_id'];
    $sql = "DELETE FROM inventory WHERE id=$item_id AND user_id=$user_id";
    if (mysqli_query($conn, $sql)) {
        $message = 'Item deleted.';
    }
}

// List inventory
$sql = "SELECT * FROM inventory WHERE user_id=$user_id";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Panel - Inventory System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Roboto', sans-serif;
        }
        body {
            background: #f5f6f7;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            width: 100%;
            max-width: 900px;
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        h2, h3 {
            color: #202124;
            margin-bottom: 15px;
            font-weight: 500;
        }
        h2 {
            font-size: 24px;
            text-align: center;
        }
        h3 {
            font-size: 18px;
            margin-top: 20px;
        }
        .message {
            text-align: center;
            margin-bottom: 20px;
            font-size: 14px;
            padding: 10px;
            border-radius: 4px;
            display: none;
        }
        .message.success {
            color: #155724;
            background: #d4edda;
            display: block;
        }
        .add-form {
            margin-bottom: 20px;
        }
        .add-form label {
            display: block;
            margin-bottom: 5px;
            color: #5f6368;
            font-size: 14px;
        }
        .add-form input {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
            border: 1px solid #dadce0;
            border-radius: 4px;
            font-size: 14px;
            outline: none;
            transition: border-color 0.3s ease;
        }
        .add-form input:focus {
            border-color: #6a11cb;
            box-shadow: 0 0 0 2px rgba(106, 17, 203, 0.2);
        }
        .add-form button {
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            background: #6a11cb;
            color: #fff;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.3s ease;
        }
        .add-form button:hover {
            background: #5a0fb3;
            transform: translateY(-1px);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border: 1px solid #dadce0;
        }
        th {
            background: #f5f6f7;
            color: #202124;
            font-weight: 500;
        }
        td form {
            display: inline-flex;
            gap: 5px;
            align-items: center;
        }
        td input[type="text"], td input[type="number"] {
            padding: 5px;
            border: 1px solid #dadce0;
            border-radius: 4px;
            font-size: 14px;
            width: 100px;
        }
        td input[type="text"]:focus, td input[type="number"]:focus {
            border-color: #6a11cb;
            box-shadow: 0 0 0 2px rgba(106, 17, 203, 0.2);
        }
        td button {
            padding: 5px 10px;
            border: none;
            border-radius: 4px;
            background: #6a11cb;
            color: #fff;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.3s ease;
        }
        td button:hover {
            background: #5a0fb3;
            transform: translateY(-1px);
        }
        .logout {
            display: block;
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: #5f6368;
        }
        .logout a {
            color: #1a73e8;
            text-decoration: none;
            font-weight: 500;
        }
        .logout a:hover {
            text-decoration: underline;
        }
        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }
            table {
                display: block;
                overflow-x: auto;
            }
            th, td {
                min-width: 100px;
            }
            .add-form {
                padding: 10px;
            }
            td form {
                flex-direction: column;
                gap: 10px;
            }
            td input[type="text"], td input[type="number"] {
                width: 80px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <?php if ($message): ?>
            <p class="message success"><?php echo $message; ?></p>
        <?php endif; ?>
        <h2>User Panel - Inventory</h2>
        
        <?php if ($_SESSION['can_add']) { ?>
        <h3>Add Item</h3>
        <div class="add-form">
            <form method="POST">
                <label for="name">Name</label>
                <input type="text" name="name" id="name" required>
                <label for="quantity">Quantity</label>
                <input type="number" name="quantity" id="quantity" min="0" required>
                <button type="submit" name="add">Add</button>
            </form>
        </div>
        <?php } ?>
        
        <h3>Your Inventory</h3>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Quantity</th>
                <th>Actions</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo htmlspecialchars($row['id']); ?></td>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['quantity']); ?></td>
                <td>
                    <?php if ($_SESSION['can_update']) { ?>
                    <form method="POST" style="display:inline-flex; gap: 5px; align-items: center;">
                        <input type="hidden" name="item_id" value="<?php echo htmlspecialchars($row['id']); ?>">
                        <input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" size="10">
                        <input type="number" name="quantity" value="<?php echo htmlspecialchars($row['quantity']); ?>" size="5" min="0">
                        <button type="submit" name="update">Update</button>
                    </form>
                    <?php } ?>
                    <?php if ($_SESSION['can_delete']) { ?>
                    <form method="POST" style="display:inline-flex; gap: 5px; align-items: center;">
                        <input type="hidden" name="item_id" value="<?php echo htmlspecialchars($row['id']); ?>">
                        <button type="submit" name="delete">Delete</button>
                    </form>
                    <?php } ?>
                </td>
            </tr>
            <?php } ?>
        </table>
        <div class="logout">
            <a href="logout.php">Logout</a>
        </div>
    </div>
</body>
</html>