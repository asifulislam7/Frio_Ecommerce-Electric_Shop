<?php

session_start();

require_once "../Model/config.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../index.php");
    exit();
}

$message = "";

if (isset($_SESSION["user_message"])) {
    $message = $_SESSION["user_message"];
    unset($_SESSION["user_message"]);
}

// Get customers and delivery staff
$sql = "SELECT id, name, email, gender, country, role, created_at
        FROM users
        WHERE role IN ('customer', 'delivery')
        ORDER BY id DESC";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html>
<head>

    <title>Manage Users - ElectroShop</title>

    <link rel="stylesheet" href="../css/dashboard.css">

    <style>

        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading h1 {
            color: #172554;
            margin-bottom: 8px;
        }

        .page-heading p {
            color: #64748b;
        }

        /* Add User Form */

        .form-box {
            background: #ffffff;
            padding: 25px;
            margin: 25px 0;
            border: 1px solid #8CA8D8;
            border-radius: 10px;
            width: 100%;
            box-sizing: border-box;
        }

        .form-box h2 {
            color: #172554;
            margin-top: 0;
            margin-bottom: 22px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            margin-bottom: 8px;
            color: #172554;
            font-weight: 600;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            height: 43px;
            padding: 10px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 14px;
            background: #ffffff;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #2563eb;
        }

        .form-box button {
            background: #2563eb;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
        }

        .form-box button:hover {
            background: #1d4ed8;
        }

        /* Message */

        .message {
            padding: 12px 15px;
            background: #e0eafe;
            color: #172554;
            border-radius: 6px;
            margin: 15px 0;
        }

        /* User Table */

        .user-table-section {
            margin-top: 35px;
        }

        .user-table-section h2 {
            color: #172554;
            margin-bottom: 18px;
        }

        .table-container {
            width: 100%;
            overflow-x: auto;
            background: white;
            border-radius: 10px;
            border: 1px solid #dbe3ef;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th {
            background: #172554;
            color: white;
            padding: 15px;
            text-align: left;
            white-space: nowrap;
        }

        td {
            padding: 14px 15px;
            border-bottom: 1px solid #e2e8f0;
            color: #334155;
            white-space: nowrap;
        }

        tr:hover td {
            background: #f1f5fb;
        }

        .role-badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 5px;
            font-size: 13px;
            background: #e0eafe;
            color: #172554;
        }

        .delete-btn {
            background: #dc2626;
            color: white;
            border: none;
            padding: 9px 15px;
            border-radius: 5px;
            cursor: pointer;
        }

        .delete-btn:hover {
            background: #b91c1c;
        }

        .back-link {
            display: inline-block;
            margin-top: 25px;
            color: #2563eb;
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        /* Responsive */

        @media (max-width: 900px) {

            .form-grid {
                grid-template-columns: repeat(2, 1fr);
            }

        }

        @media (max-width: 600px) {

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-box {
                padding: 18px;
            }

        }

    </style>

</head>

<body>

<!-- Navbar -->

<nav>

    <h2>ElectroShop Admin</h2>

    <div class="nav-right">

        <a href="adminDashboard.php">Dashboard</a>

        <a href="../Controller/logout.php">Logout</a>

    </div>

</nav>


<!-- Main Content -->

<div class="container">

    <div class="page-heading">

        <h1>Manage Users</h1>

        <p>View and manage customers and delivery staff.</p>

    </div>


    <!-- Success/Error Message -->

    <?php if ($message != "") { ?>

        <p class="message">
            <?php echo htmlspecialchars($message); ?>
        </p>

    <?php } ?>


    <!-- Add User Form -->

    <div class="form-box">

        <h2>Add New User</h2>

        <form action="../Controller/addUser.php" method="POST">

            <div class="form-grid">

                <div class="form-group">

                    <label>Name</label>

                    <input type="text"
                           name="name"
                           placeholder="Enter full name"
                           required>

                </div>


                <div class="form-group">

                    <label>Email</label>

                    <input type="email"
                           name="email"
                           placeholder="Enter email address"
                           required>

                </div>


                <div class="form-group">

                    <label>Password</label>

                    <input type="password"
                           name="password"
                           placeholder="Enter password"
                           required>

                </div>


                <div class="form-group">

                    <label>Gender</label>

                    <select name="gender" required>

                        <option value="">Select Gender</option>

                        <option value="Male">Male</option>

                        <option value="Female">Female</option>

                        <option value="Other">Other</option>

                    </select>

                </div>


                <div class="form-group">

                    <label>Country</label>

                    <input type="text"
                           name="country"
                           placeholder="Enter country"
                           required>

                </div>


                <div class="form-group">

                    <label>Role</label>

                    <select name="role" required>

                        <option value="">Select Role</option>

                        <option value="customer">Customer</option>

                        <option value="delivery">Delivery Staff</option>

                    </select>

                </div>

            </div>


            <button type="submit">Add User</button>

        </form>

    </div>


    <!-- User List -->

    <div class="user-table-section">

        <h2>User List</h2>

        <div class="table-container">

            <table>

                <tr>

                    <th>ID</th>

                    <th>Name</th>

                    <th>Email</th>

                    <th>Gender</th>

                    <th>Country</th>

                    <th>Role</th>

                    <th>Created At</th>

                    <th>Action</th>

                </tr>


                <?php if ($result && $result->num_rows > 0) { ?>

                    <?php while ($user = $result->fetch_assoc()) { ?>

                        <tr>

                            <td>
                                <?php echo $user["id"]; ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($user["name"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($user["email"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($user["gender"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($user["country"]); ?>
                            </td>

                            <td>

                                <span class="role-badge">

                                    <?php

                                    if ($user["role"] == "delivery") {

                                        echo "Delivery Staff";

                                    } else {

                                        echo "Customer";

                                    }

                                    ?>

                                </span>

                            </td>

                            <td>
                                <?php echo htmlspecialchars($user["created_at"]); ?>
                            </td>

                            <td>

                                <form action="../Controller/deleteUser.php"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this user?');">

                                    <input type="hidden"
                                           name="id"
                                           value="<?php echo $user["id"]; ?>">

                                    <button type="submit" class="delete-btn">
                                        Delete
                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>

                        <td colspan="8" style="text-align:center;">
                            No users found.
                        </td>

                    </tr>

                <?php } ?>

            </table>

        </div>

    </div>


    <a href="adminDashboard.php" class="back-link">
        ← Back to Dashboard
    </a>

</div>


<!-- Footer -->

<footer>

    <p>&copy; 2026 ElectroShop. All Rights Reserved.</p>

</footer>

</body>
</html>
