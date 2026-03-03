<?php
$host = "localhost";       
$user = "root";           
$pass = "";              
$db   = "hr";    

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "SELECT * FROM emp_details";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SQL VIEWS - EMPLOYEE DETAILS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f8f9fa; 
        }

        h3 {
            text-align: center;
            font-weight: bold;
            font-style: italic;
        }
        
        td, th {
            vertical-align: middle;
        }
    </style>
</head>
<body>

    <div class="container">
        <h3 class="mt-3 mb-3 text-primary">Employee Details</h3>
        <div class="table-responsive">
        <table class="table table-striped">
            <thead class="table-primary">
                <tr>
                    <th>Employee ID</th>
                    <th>Name</th>
                    <th>Job Title</th>
                    <th>Employment Date</th>
                    <th>Manager Name</th>
                    <th>Department Name</th>
                    <th>Location</th>
                </tr>
            </thead>
            <tbody>
            <?php
                if(mysqli_num_rows($result) > 0) {
                    while($row = mysqli_fetch_assoc($result)) {
                        echo '<tr>';
                        echo '<td>' . $row['employee_id'] . '</td>';
                        echo '<td>' . $row['name'] . '</td>';
                        echo '<td>' . $row['job_title'] . '</td>';
                        echo '<td>' . $row['employment_date']. '</td>';
                        echo '<td>' . $row['manager_name'] . '</td>';
                        echo '<td>' . $row['department_name'] . '</td>';
                        echo '<td>' . $row['location'] . '</td>';
                        echo '</tr>';
                    }
                } else {
                    echo '<tr><td colspan="7" class="text-center">No employee data found</td></tr>';
                }
            ?>
            </tbody>
        </table>
        </div>
    </div>
    
</body>
</html>

<?php

mysqli_close($conn);
?>