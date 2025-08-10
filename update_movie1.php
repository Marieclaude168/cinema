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
  <?php

	require'connection.php';

	$result = mysqli_query($con,"select * from movies where id=".$_POST['m']);
	$row = mysqli_fetch_array($result);	
  ?> 
<form action="update_movie3.php" method="post" >
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->    <section class="content-header">
      <h1>
        Update Movie
      </h1>

    </section>

    <section class="content">

      <div class="box">
        <div class="box-body">

          <form action="update_movie1.php" method="post" enctype="multipart/form-data" id="form1">
		  <div class="form-group">
              <label class="control-label"><b>Movie ID</b></label>
              <input type="text" name="id" class="form-control"  value ="<?php echo $row['id']; ?>"  readonly>
              
            </div>
			<br>
            <div class="form-group">
              <label class="control-label"><b>Movie Name</b></label>
              <input type="text" name="name" class="form-control"  value ="<?php echo $row['name']; ?>" />
              
            </div><br>
            <div class="form-group">
              <label class="control-label"><b>Cast</b></label>
              <input type="text" name="cast" class="form-control"  value ="<?php echo $row['cast']; ?>" />
              
            </div><br>
            <div class="form-group">
              <label class="control-label">Description</b></label>
              <input name="desc" class="form-control"  value ="<?php echo $row['description']; ?>"/>
              
            </div><br>
			
            <div class="form-group">
              <label class="control-label"><b>Release Date</b></label>
              <input type="date" name="rdate" class="form-control"  value ="<?php echo $row['release_date']; ?>" >
              
            </div><br>
			<div class="input-group mb-3">
			<label class="control-label"><b>Poster</b></label>
				  
				  <input type="file" name="image" class="form-control"  value ="<?php echo $row['poster']; ?>"/>
				 </div><br>

            <div class="form-group">
              <label class="control-label"><b>Trailer Youtube Link</b></label>
              <input type="text" name="video" class="form-control"  value ="<?php echo $row['trailer']; ?>"/>
              
            </div><br>
			<label  class="form-label"><b>Select a genre:</b></label>
			<select class="form-select" name="g">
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
			<label  class="form-label"><b>Select a language</b></label>
			<select class="form-select" name="l">
				<?php
				$q2 = "select * from language";
				$r2 = mysqli_query($con,$q2);
				while (  $row = mysqli_fetch_array($r2)  ){
					echo "<option value=".$row['id'].">".$row['desc']."</option>";
			      }	
				?>
			  </select>		
			</div><br>
            <div class="form-group">
              <button type="submit" class="btn btn-success" name="update">Update Movie</button>
            </div>
          </form>
        </div> 

      </div>


    </section>

  </div>
