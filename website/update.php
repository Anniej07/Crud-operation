<?php
session_start();
require 'dbcon.php';
?>
<!doctype html>
<html lang="en">
<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Edit Student</title>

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
    .card {
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }
    label {
      font-weight: 600;
    }
    .navbar-brand img {
  border-radius: 5px;
  object-fit: contain;
}
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <a class="navbar-brand d-flex align-items-center" href="#">
  <img src="logo.jpg" alt="Logo" style="height: 40px; width: auto; margin-right: 10px;">
  Student Portal
</a>

  <div class="ml-auto">
    <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
  </div>
</nav>

<div class="container mt-5">
  <?php include('message.php'); ?>

  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card">
        <div class="card-header bg-primary text-white">
          <h5 class="mb-0">Edit Student Information</h5>
        </div>
        <div class="card-body">
          <?php
          if (isset($_GET['id'])) {
              $student_id = mysqli_real_escape_string($con, $_GET['id']);
              $query = "SELECT * FROM studentdetails WHERE id='$student_id'";
              $query_run = mysqli_query($con, $query);

              if (mysqli_num_rows($query_run) > 0) {
                  $student = mysqli_fetch_array($query_run);
          ?>
          <form action="code.php" method="POST">
            <input type="hidden" name="student_id" value="<?= $student_id ?>">
            <div class="form-group">
              <label>Student Name</label>
              <input type="text" name="name" value="<?= $student['name']; ?>" class="form-control" required>
            </div>

            <div class="form-group">
              <label>Student Email</label>
              <input type="email" name="email" value="<?= $student['email']; ?>" class="form-control" required>
            </div>

            <div class="form-group">
              <label>Student Phone</label>
              <input type="text" name="phone" value="<?= $student['phone']; ?>" class="form-control" required>
            </div>

            <div class="form-group">
              <label>Student Course</label>
              <input type="text" name="course" value="<?= $student['course']; ?>" class="form-control" required>
            </div>

            <button type="submit" name="update_student" class="btn btn-success w-100">Update Student</button>
          </form>
          <?php
              } else {
                  echo "<h5 class='text-danger'>No such ID found.</h5>";
              }
          } else {
              echo "<h5 class='text-danger'>No ID provided.</h5>";
          }
          ?>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.3/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/js/bootstrap.min.js"></script>

</body>
</html>
