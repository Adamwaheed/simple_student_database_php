<?php
include 'db.php';

// Check if the 'students' table exists
$table_exists_query = "SHOW TABLES LIKE 'students'";
$table_exists_result = $conn->query($table_exists_query);
$table_exists = $table_exists_result->num_rows > 0;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'navigation.php'; ?>
    <div class="container mt-5">
        <h1 class="text-center">Student Database</h1>

        <?php if (!$table_exists): ?>
            <div class="alert alert-warning" role="alert">
                The 'students' table does not exist in the database.
            </div>
            <a href="migrate.php" class="btn btn-primary">Create Table</a>
        <?php else: ?>
            <div class="d-flex justify-content-between mb-4">
                <a href="form.php" class="btn btn-primary">Add New Student</a>
                <!-- Search Form -->
                <form class="d-flex" method="GET">
                    <input type="text" class="form-control me-2" placeholder="Search by name..." name="search">
                    <button class="btn btn-secondary" type="submit">Search</button>
                </form>
            </div>

            <!-- Student List -->
            <div class="card">
                <div class="card-header">Student List</div>
                <div class="card-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Age</th>
                                <th>Contact</th>
                                <th>Class</th>
                                <th>Email</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $search = isset($_GET['search']) ? $_GET['search'] : '';
                            $sql = "SELECT * FROM students WHERE name LIKE '%$search%'";
                            $result = $conn->query($sql);

                            if ($result->num_rows > 0) {
                                while($row = $result->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td>" . $row["id"] . "</td>";
                                    echo "<td>" . $row["name"] . "</td>";
                                    echo "<td>" . $row["age"] . "</td>";
                                    echo "<td>" . $row["contact"] . "</td>";
                                    echo "<td>" . $row["class"] . "</td>";
                                    echo "<td>" . $row["email"] . "</td>";
                                    echo "<td>
                                            <a href='form.php?edit_id=" . $row["id"] . "' class='btn btn-warning btn-sm'>Edit</a>
                                            <a href='delete.php?id=" . $row["id"] . "' class='btn btn-danger btn-sm'>Delete</a>
                                          </td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='7' class='text-center'>No students found</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>