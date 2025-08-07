<?php
include 'db.php';

// Check if we are in edit mode
$edit_mode = false;
$student_to_edit = null;
if (isset($_GET['edit_id'])) {
    $edit_mode = true;
    $id = $_GET['edit_id'];
    $result = $conn->query("SELECT * FROM students WHERE id = $id");
    if ($result->num_rows > 0) {
        $student_to_edit = $result->fetch_assoc();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $edit_mode ? 'Edit Student' : 'Add Student'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'navigation.php'; ?>
    <div class="container mt-5">
        
        <!-- Add/Edit Student Form -->
        <div class="card mb-4">
            <div class="card-header"><?php echo $edit_mode ? 'Edit Student' : 'Add New Student'; ?></div>
            <div class="card-body">
                <form action="<?php echo $edit_mode ? 'update.php' : 'create.php'; ?>" method="POST">
                    <?php if ($edit_mode): ?>
                        <input type="hidden" name="id" value="<?php echo $student_to_edit['id']; ?>">
                    <?php endif; ?>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" name="name" value="<?php echo $edit_mode ? $student_to_edit['name'] : ''; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="age" class="form-label">Age</label>
                            <input type="number" class="form-control" id="age" name="age" value="<?php echo $edit_mode ? $student_to_edit['age'] : ''; ?>" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="contact" class="form-label">Contact</label>
                            <input type="text" class="form-control" id="contact" name="contact" value="<?php echo $edit_mode ? $student_to_edit['contact'] : ''; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="class" class="form-label">Class</label>
                            <input type="text" class="form-control" id="class" name="class" value="<?php echo $edit_mode ? $student_to_edit['class'] : ''; ?>" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?php echo $edit_mode ? $student_to_edit['email'] : ''; ?>" required>
                    </div>
                    <button type="submit" class="btn btn-primary"><?php echo $edit_mode ? 'Update Student' : 'Add Student'; ?></button>
                    <a href="list.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
