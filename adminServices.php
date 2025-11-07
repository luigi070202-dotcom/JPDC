<?php
session_start();
require "adminConx.php";

// Check if the user is logged in and is an admin
if (!isset($_SESSION['userID']) || $_SESSION['userLevel'] != 1) {
    header("Location: loginForm.php");
    exit();
}

if (isset($_POST['logout'])) {
    // Destroy the session
    session_destroy();

    // Redirect to login form
    header("Location: index.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&display=swap" rel="stylesheet">
    <link rel="icon" href="images/ToothLogo.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <title>Services</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .sidebar {
            height: 100vh;
            width: 250px;
            background-color: #419bc4;
            padding-top: 20px;
            position: fixed;
        }

        .sidebar a {
            display: block;
            color: white;
            padding: 16px;
            text-decoration: none;
            text-align: left;
            font-size: 18px;
            position: relative; /* To position the ::before element */
        }

        .sidebar a:hover {
            background-color: #11566e;
        }

        .sidebar a.active {
            background-color: #11566e;
        }

        /* White rectangle for active menu item */
        .sidebar a.active::before {
            content: '';
            position: absolute;
            left: -15px; /* Adjust as needed */
            top: 0;
            bottom: 0;
            width: 10px; /* Width of the rectangle */
            background-color: white; /* Color of the rectangle */
            border-radius: 5px; /* Optional: rounded corners */
        }

        .content {
            margin-left: 250px; /* Same as the sidebar width */
            padding: 30px 40px; /* Increased padding for better spacing */
            background-color: #f5f5f5; /* Subtle background color */
            min-height: 100vh; /* Ensure it fills the entire height */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Slightly larger shadow for more depth */
            border-radius: 10px; /* Rounded corners */
        }

        .content h1, .content h2 {
            color: #333;
            margin-bottom: 20px;
            font-family: 'Arial', sans-serif;
        }

        .add-button {
            background-color: #419bc4;
            color: white;
            border: none;
            padding: 10px 20px;
            width: 400px;
            margin-bottom: 30px;
            cursor: pointer;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .add-button:hover {
            background-color: #11566e;
        }

        .center {
            text-align: center;
        }


        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            border-radius: 8px;
            overflow: hidden; /* To apply border-radius to the table */
        }

        table th, table td {
            padding: 12px; /* Increased padding for better spacing */
            border: 1px solid #ddd;
            text-align: left;
            background-color: #f9f9f9; /* Light background color for table rows */
        }

        table th {
            background-color: #419bc4; /* Header background color */
            color: white; /* Header text color */
            font-weight: bold;
            text-align: center; /* Center align headers */
        }

        table tbody tr:nth-child(even) {
            background-color: #f2f2f2; /* Alternate row coloring */
        }

        table tbody tr:hover {
            background-color: #e6f7ff; /* Row hover effect */
            cursor: pointer; /* Pointer cursor on hover */
        }

        .action-buttons form {
            display: inline-block; /* Align form buttons horizontally */
            margin-left: 10px;
        }

        .action-buttons input {
            background-color: #419bc4;
            color: white;
            border: none;
            padding: 6px 12px; /* Adjusted padding for action buttons */
            cursor: pointer;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .action-buttons input:hover {
            background-color: #11566e; /* Darken on hover */
        }


        .logout-btn input {
            background-color: #419bc4;
            color: white;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 5px;
            margin-top: 50px;
            height: 50px;
            width: 250px;
            transition: background-color 0.3s;
        }

        .logout-btn input:hover {
            background-color: #11566e;
        }

        /* Modal CSS */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.4);
            padding-top: 100px;
        }

        .modal-content {
            background-color: #fff;
            margin: 5% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            max-width: 600px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            border-radius: 10px;
        }

        .modal-content h2 {
            color: #333;
            margin-bottom: 10px;
        }

        .modal-content h3 {
            color: #555;
        }

        .modal-content p a {
            color: #419bc4;
            text-decoration: underline;
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }

        .close:hover,
        .close:focus {
            color: #000;
            text-decoration: none;
            cursor: pointer;
        }


        .profile-section {
            display: flex;
            align-items: center;
            padding: 20px;
            color: white;
        }

        .profile-section img {
            border-radius: 50%;
            width: 60px;
            height: 60px;
            margin-right: 10px;
        }

        .profile-section div {
            line-height: 1.5;
        }

        .profile-section div span {
            display: block;
        }

        .profile-section div span.email {
            font-size: 10px;
        }

        .logo {
            position: absolute;
            bottom: 50px;
            left: 50%;
            transform: translateX(-50%);
            width: 200px; /* Adjust as needed */
        }
        button {
            background-color: transparent; /* No background color */
            color: white; /* Text color */
            border: 2px solid white; /* White outline */
            cursor: pointer; /* Pointer cursor on hover */
            font-size: 16px; /* Font size */
            border-radius: 8px; /* Optional: rounded corners */
            transition: background-color 0.3s, color 0.3s; /* Smooth transition */
        }

        button:hover {
            background-color: white; /* Background color on hover */
            color: #419bc4; /* Change text color on hover */
        }
    </style>
</head>
<body>
    <?php

        $userID = $_SESSION['userID'];

        $sqlFetch = "SELECT * FROM users WHERE userID = :userID";
        $stmt = $conn->prepare($sqlFetch);
        $stmt->bindParam(':userID', $userID, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
    ?>

    <div class="sidebar">
        <div class="profile-section">
            <img src="images/default_pic.png" alt="Admin Profile">
            <div>
                <?php if ($row) { ?>
                    <span><strong><?php echo htmlspecialchars($row['userFName'] . " " . $row['userLName']); ?></strong></span>
                    <span class="email"><?php echo htmlspecialchars($row['userEmail']); ?></span>
                <?php } ?>
            </div>
        </div>
        <a href="adminPage.php" >Dashboard</a>
        <a href="adminAppointList.php">Appointments</a>
        <a href="adminServices.php" class="active">Services</a>
        <a href="adminUserList.php">User Profiles</a>
        <a href="adminAuditTrail.php">User Activity</a>
        <?php if ($row) { ?>
        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" class="logout-btn">
                    <input type="submit" name="logout" value="Logout">
                </form>
        <?php } ?>

        <img src="images/ToothJPDCWhite.png" alt="Joy Pascual Dental Clinic" class="logo">
    </div>

    <div class="content">
 
        <div class="container">          
            <h1>Services</h1>
            <center>
                <form action="adminAddServices.php" method="post">
                    <input type="submit" value="Add Service" class="add-button">
                </form>
            </center>
            <table>
                <thead>
                    <tr>
                        <th>Service ID</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Include the database connection file
                    require "adminConx.php";

                    try {
                        // Prepare the SQL query
                        $sql = "SELECT * FROM services";
                        $stmt = $conn->prepare($sql);
                        $stmt->execute();

                        // Check if there are services
                        if ($stmt->rowCount() > 0) {
                            // Fetch and display each service
                            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                echo "<tr>";
                                echo "<td>" . $row['servID'] . "</td>";
                                echo "<td>" . $row['servName'] . "</td>";
                                echo "<td>" . $row['servPrice'] . "</td>";
                                echo "<td class='action-buttons'>";
                                echo "<form action='adminEditServices.php' method='post'>";
                                echo "<input type='hidden' name='servID' value='" . $row['servID'] . "'>";
                                echo "<input type='submit' name='editService' value='Edit'>";
                                echo "</form>";
                                echo "<form action='adminDeleteServices.php' method='post'>";
                                echo "<input type='hidden' name='servID' value='" . $row['servID'] . "'>";
                                echo "<input type='submit' name='deleteService' value='Delete'>";
                                echo "</form>";
                                echo "</td>";
                                echo "</tr>";
                            }
                        } else {
                            // Display a message if no services found
                            echo "<tr><td colspan='6'>No services found.</td></tr>";
                        }
                    } catch (PDOException $e) {
                        // Display error message if an exception occurs
                        echo "<tr><td colspan='6'>Error: " . $e->getMessage() . "</td></tr>";
                    }

                    // Close the database connection
                    $conn = null;
                    ?>
                </tbody>
            </table>
        </div> 
    </div>

    <script>

    </script>
</body>
</html>