index.php
<?php
session_start();
require'dbcon.php'; 
?>
<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
    
    <title>Students</title>
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.3/dist/umd/popper.min.js" integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/js/bootstrap.min.js" integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" crossorigin="anonymous"></script>
  </head>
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
    </style>
  <body>
    <div class="container mt-4">
      <?php
      include('message.php');
      ?>
      <div class="row">
        <div class="col-md-12">
          <h4>Student Details
            <a href="create.php" class="btn btn-primary float-right">Add Students</a> 
          </h4>

        </div>
        <div class="card-body">   
          <table class="table table-bordered table-striped ">
            <thead>
              <tr>
                <th>Student Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Course</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $query="SELECT *FROM studentdetails";
              $query_run=mysqli_query($con,$query);
              if(mysqli_num_rows($query_run)>0){
                foreach($query_run as $student){
                  ?>
                  <tr>
                 <td><?=$student['id'];?></td>
                 <td><?=$student['name'];?></td>
                 <td><?=$student['email'];?></td>
                 <td><?=$student['phone'];?></td>
                 <td><?=$student['course'];?></td>
                 <td>
                  <a href="view.php?id=<?=$student['id'];?>" class="btn btn-info btn-sm">View</a>
                  <a href="update.php?id=<?=$student['id'];?>" class="btn btn-success btn-sm">Edit</a>
                   <form action="code.php" method="POST" class="d-inline"
      onsubmit="return confirm('Are you sure you want to delete this student? This action cannot be undone.');">
  <button type="submit" name="delete_student" value="<?= $student['id']; ?>" class="btn btn-danger btn-sm">Delete</button>
</form>


                  <!--<form action="code.php" method="POST" class="d-inline">
    <button type="submit" name="delete_student" value="<?= $student['id']; ?>" class="btn btn-danger btn-sm">Delete</button>
  </form>-->
                </td>
                 </tr>
                <?php
                }

              }
              else{
                Echo "<h5>No Record Found </h5>";
              }
              ?>
              
            </tbody>
</table>
        </div>
      </div>
    </div>

    
  </body>
</html>
<view class="php"></view>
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

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">

    <title>Student Edit</title>
  </head>
  <body>
    <div class="container mt-5">
          
         
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                <div class="card-header">
                    <h4>Student View Details
                        <a href="index.php" class="btn btn-danger float-right">BACK</a>
                    </h4>
                </div>
                <div class="card-body">
                    <?php
                    if(isset($_GET['id'])){
                        $student_id=mysqli_real_escape_string($con,$_GET['id']);
                        $query="SELECT * from studentdetails WHERE id='$student_id'";
                        $query_run=mysqli_query($con,$query);
                        if(mysqli_num_rows($query_run)>0){
                            $student=mysqli_fetch_array($query_run);
                           
                    ?>
                    
       <input type="hidden" name="student_id" value="<?=$student_id?>">         
    <div class="mb-3">
        <label>Student Name</label>
        
        <p class='form-control'>
            <?php echo $student['name']; ?>
        </p>

    </div>

    <div class="mb-3">
        <label>Student Email</label>
        <p class='form-control'>
        <?php echo $student['email']; ?>
       </p>
    </div>

    <div class="mb-3">
        <label>Student Phone</label>
        <p class='form-control'>
        <?php echo $student['phone']; ?>
       </p>
        
    </div>

    <div class="mb-3">
        <label>Student Course</label>
        <p class='form-control'>
        <?php echo $student['course']; ?>
       </p>
        
    </div>

    
      
    <?php 

    }
    else{
         echo "<h5>No Such id Found</h5>";
        }
                

                        
            }
                ?>
            

                </div>

            
                
            </div>
        </div>
    </div>

    
  </body>
</html>
    update
<?php
session_start();
require 'dbcon.php';
<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">

    <title>Student Edit</title>
  </head>
  <body>
    <div class="container mt-5">
          
         <?php include('message.php');?>  
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                <div class="card-header">
                    <h4>Student Edit
                        <a href="index.php" class="btn btn-danger float-right">BACK</a>
                    </h4>
                </div>
                <div class="card-body">
                    <?php
                    if(isset($_GET['id'])){
                        $student_id=mysqli_real_escape_string($con,$_GET['id']);
                        $query="SELECT * from studentdetails WHERE id='$student_id'";
                        $query_run=mysqli_query($con,$query);
                        if(mysqli_num_rows($query_run)>0){
                            $student=mysqli_fetch_array($query_run);
                           
                    ?>
                    
                <?php 

                }
                else{
                    echo "<h5>No Such id Found</h5>";
                }
                

                        
            }
            ?>
            <form action="code.php" method="POST"> 
       <input type="hidden" name="student_id" value="<?=$student_id?>">         
    <div class="mb-3">
        <label>Student Name</label>
        <input type="text" name="name" value="<?php echo $student['name']; ?>" class="form-control">
    </div>

    <div class="mb-3">
        <label>Student Email</label>
        <input type="text" name="email" value="<?php echo $student['email']; ?>" class="form-control">
    </div>

    <div class="mb-3">
        <label>Student Phone</label>
        <input type="text" name="phone" value="<?php echo $student['phone']; ?>" class="form-control">
    </div>

    <div class="mb-3">
        <label>Student Course</label>
        <input type="text" name="course" value="<?php echo $student['course']; ?>" class="form-control">
    </div>

    <div class="mb-3">
        <button type="submit" name="update_student" class="btn btn-primary">Update Student</button>
    </div>
    </form>

                </div>

            
                
            </div>
        </div>
    </div>

    
  </body>
</html>
    add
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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">

    <title>Register Form</title>
  </head>
  <body>
    <div class="container mt-5">
          
         <?php include('message.php');?>  
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                <div class="card-header">
                    <h4>Student Add
                        <a href="index.php" class="btn btn-danger float-right">BACK</a>
                    </h4>
                </div>
                <div class="card-body">
                    <form action="code.php" method="POST">
                    
                    <div class="mb-3">
                        <label>Student Name</label>
                    <input type="text" name="name"  class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Student Email</label>
                    <input type="text" name="email"  class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Student Phone</label>
                    <input type="text" name="phone"  class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Student course </label>
                    <input type="text" name="course"  class="form-control">
                    </div>
                    <div class="mb-3">
                        <button type="submit" name="save_student" class="btn btn-primary">Save Student</button>
                    </div>
</form>
                </div>

            
                
            </div>
        </div>
    </div>

    
  </body>
</html>
    



<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
      <a class="navbar-brand" href="#">
        <img src="website/logo.png" alt="Logo"> Student Portal
      </a>
      <div class="ml-auto">
        <a href="logo.php" class="btn btn-outline-light btn-sm">Logout</a>
      </div>
    </nav>
