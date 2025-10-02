<?php
session_start();
include 'db.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

// Handle update
$message = '';
if (isset($_POST['update'])) {
    $user_id = $_POST['user_id'];
    $role = $_POST['role'];
    $can_add = $_POST['can_add'];
    $can_update = $_POST['can_update'];
    $can_delete = $_POST['can_delete'];

    $sql = "UPDATE users SET role='$role', can_add=$can_add, can_update=$can_update, can_delete=$can_delete WHERE id=$user_id";
    if (mysqli_query($conn, $sql)) {
        $message = 'Updated.';
    }
}

// List users
$sql = "SELECT * FROM users";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel - Inventory System</title>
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
        h2 {
            text-align: center;
            color: #202124;
            margin-bottom: 20px;
            font-size: 24px;
            font-weight: 500;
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
        select {
            width: 100%;
            padding: 8px;
            border: 1px solid #dadce0;
            border-radius: 4px;
            font-size: 14px;
            background: #fff;
            outline: none;
            transition: border-color 0.3s ease;
        }
        select:focus {
            border-color: #6a11cb;
            box-shadow: 0 0 0 2px rgba(106, 17, 203, 0.2);
        }
        button {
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
        button:hover {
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
                min-width: 120px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <?php if ($message): ?>
            <p class="message success"><?php echo $message; ?></p>
        <?php endif; ?>
        <h2>Admin Panel - Manage Users</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Role</th>
                <th>Can Add</th>
                <th>Can Update</th>
                <th>Can Delete</th>
                <th>Action</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <form method="POST">
                    <td><?php echo htmlspecialchars($row['id']); ?></td>
                    <td><?php echo htmlspecialchars($row['username']); ?></td>
                    <td>
                        <select name="role">
                            <option value="user" <?php if($row['role'] == 'user') echo 'selected'; ?>>user</option>
                            <option value="admin" <?php if($row['role'] == 'admin') echo 'selected'; ?>>admin</option>
                        </select>
                    </td>
                    <td>
                        <select name="can_add">
                            <option value="0" <?php if(!$row['can_add']) echo 'selected'; ?>>No</option>
                            <option value="1" <?php if($row['can_add']) echo 'selected'; ?>>Yes</option>
                        </select>
                    </td>
                    <td>
                        <select name="can_update">
                            <option value="0" <?php if(!$row['can_update']) echo 'selected'; ?>>No</option>
                            <option value="1" <?php if($row['can_update']) echo 'selected'; ?>>Yes</option>
                        </select>
                    </td>
                    <td>
                        <select name="can_delete">
                            <option value="0" <?php if(!$row['can_delete']) echo 'selected'; ?>>No</option>
                            <option value="1" <?php if($row['can_delete']) echo 'selected'; ?>>Yes</option>
                        </select>
                    </td>
                    <td>
                        <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($row['id']); ?>">
                        <button type="submit" name="update">Update</button>
                    </td>
                </form>
            </tr>
            <?php } ?>
        </table>
        <div class="logout">
            <a href="logout.php">Logout</a>
        </div>
    </div>
</body>
</html>