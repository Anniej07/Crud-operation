<?php
session_start();
require 'dbcon.php';
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Student Dashboard</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">

    <style>
      body {
        background-color: #f8f9fa;
      }
      .navbar-brand img {
        height: 40px;
        margin-right: 10px;
      }
      .table thead {
        background-color: #343a40;
        color: #fff;
      }
      .card {
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
      }
      .btn-sm {
        margin-right: 5px;
      }
      .navbar-brand img {
  border-radius: 5px;
  object-fit: contain;
}

    </style>
  </head>
  <body>

    
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <a class="navbar-brand d-flex align-items-center" href="#">
  <img src="logo.jpg" alt="Logo" style="height: 40px; width: auto; margin-right: 10px;">
  Student Portal
</a>

  <div class="ml-auto">
    <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
  </div>
</nav>


    
    <div class="container mt-4">
      <?php include('message.php'); ?>

      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h4 class="mb-0">Student Records</h4>
          <a href="create.php" class="btn btn-primary btn-sm">+ Add Student</a>
        </div>

        <div class="card-body p-0">
          <table class="table table-bordered table-hover mb-0">
            <thead>
              <tr>
                <th>ID</th>
                <th>Student Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Course</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $query = "SELECT * FROM studentdetails";
              $query_run = mysqli_query($con, $query);

              if (mysqli_num_rows($query_run) > 0) {
                foreach ($query_run as $student) {
              ?>
              <tr>
                <td><?= $student['id']; ?></td>
                <td><?= $student['name']; ?></td>
                <td><?= $student['email']; ?></td>
                <td><?= $student['phone']; ?></td>
                <td><?= $student['course']; ?></td>
                <td>
                  <a href="view.php?id=<?= $student['id']; ?>" class="btn btn-info btn-sm">View</a>
                  <a href="update.php?id=<?= $student['id']; ?>" class="btn btn-success btn-sm">Edit</a>
                  <form action="code.php" method="POST" class="d-inline" 
                        onsubmit="return confirm('Are you sure you want to delete this student? This action cannot be undone.');">
                    <button type="submit" name="delete_student" value="<?= $student['id']; ?>" 
                            class="btn btn-danger btn-sm">Delete</button>
                  </form>
                </td>
              </tr>
              <?php
                }
              } else {
                echo "<tr><td colspan='6' class='text-center'>No records found</td></tr>";
              }
              ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.3/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/js/bootstrap.min.js"></script>
  </body>
</html>
