<?php
session_start();
?>
<!doctype html>
<html lang="en">
<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">
  <title>Register Form</title>

  <style>
    body {
      background-color: #f0f2f5;
      font-family: 'Segoe UI', sans-serif;
    }

    .container {
      max-width: 600px;
    }

    .card {
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      border-radius: 12px;
    }

    .card-header {
      background-color: #343a40;
      color: #fff;
      border-top-left-radius: 12px;
      border-top-right-radius: 12px;
    }

    .card-header h4 {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin: 0;
    }

    .btn-danger {
      border-radius: 20px;
    }

    .btn-primary {
      width: 100%;
      border-radius: 20px;
      font-weight: bold;
    }

    label {
      font-weight: 600;
    }

    input.form-control {
      border-radius: 8px;
    }

    .mb-3 {
      margin-bottom: 1.2rem;
    }
  </style>
</head>
<body>

  <div class="container mt-5">
    <?php include('message.php'); ?>
    
    <div class="card">
      <div class="card-header">
        <h4>
          Add Student
          <a href="index.php" class="btn btn-danger btn-sm">Back</a>
        </h4>
      </div>
      <div class="card-body">
        <form action="code.php" method="POST">
          <div class="mb-3">
            <label>Student Name</label>
            <input type="text" name="name" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Student Email</label>
            <input type="email" name="email" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Student Phone</label>
            <input type="text" name="phone" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Student Course</label>
            <input type="text" name="course" class="form-control" required>
          </div>

          <div class="mb-3">
            <button type="submit" name="save_student" class="btn btn-primary">Save Student</button>
          </div>
        </form>
      </div>
    </div>
  </div>

</body>
</html>
