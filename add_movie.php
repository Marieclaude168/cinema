<?php
include('index1.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title></title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Add Movie
      </h1>

    </section>

    <!-- Main content -->
    <section class="content">

      <!-- Default box --> 
      <div class="box">
        <div class="box-body">
          <form action="addmovie.php" method="post" enctype="multipart/form-data" id="form1">
            <div class="form-group">
              <label class="control-label"><b>Movie Name</b></label>
              <input type="text" name="name" class="form-control"/>
             
            </div><br>
            <div class="form-group">
              <label class="control-label"><b>Cast</b></label>
              <input type="text" name="cast" class="form-control"/>
              
            </div><br>
            <div class="form-group">
              <label class="control-label"><b>Description</b></label>
              <textarea name="desc" class="form-control"></textarea>
             
            </div><br>
			<div class="form-group">
			  <label class="control-label"><b>Gener </b></label>
			  <select name=genre class="form-control">
			    <option value>Select a genre</option>
				<?php
				$q1 = "select * from genre";
				$r1 = mysqli_query($con,$q1);
				  while (  $row = mysqli_fetch_array($r1) ){
					echo "<option value=".$row['id'].">".$row['genre']."</option>";	
				  }	
				?>
			  </select>
	        </div><br>
			<div class="form-group">
			  <label class="control-label"><b>Language</b> </label>
			  <select name=lang class="form-control">
				<option value>Select a language</option>
				<?php
				$q2 = "select * from language";
				$r2 = mysqli_query($con,$q2);
				while (  $row = mysqli_fetch_array($r2)  ){
					echo "<option value=".$row['id'].">".$row['desc']."</option>";
			      }	
				?>
			  </select>			
			</div>	<br>	
            <div class="form-group">
              <label class="control-label"><b>Release Date</b></label>
              <input type="date" name="rdate" class="form-control"/>
            </div><br>
            <div class="form-group">
              <label class="control-label"><b>Image</b></label>
              <input type="file" name="image" class="form-control"/>
             
            </div><br>
            <div class="form-group">
              <label class="control-label"><b>Trailer Youtube Link</b></label>
              <input type="text" name="video" class="form-control"/>
          
            </div><br>
            <div class="form-group">
              <button type="submit" class="btn btn-success" name='add'>Add Movie</button>
            </div><br>
          </form>
        </div> 
        <!-- /.box-footer-->
      </div>
      <!-- /.box -->

    </section>
    <!-- /.content -->
  </div>
 </html>