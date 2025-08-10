<?php
include('index1.php');
     
  ?> 
 <!DOCTYPE html>
<html lang="en">
<head>
  <title>Bootstrap Example</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
  <div class="container mt-3">
  <h2>Update movie </h2>
  <form action="update_movie1.php" method="post" >
    <label  class="form-label">Select list (select one):</label>
    <select class="form-select" name="m">
      <option value>Select a movie</option>
				<?php
				require 'connection.php';
				$result = mysqli_query($con,"SELECT * FROM movies");
				while($row = mysqli_fetch_array($result)) {
					
					echo "<option value=".$row['id'] .">".$row['id'] 
					."-".$row['name']."</option>";
				}?>

			
    </select><br>
    <button type="submit" class="btn btn-success" value="Show info">Show info</button>
		</form>
			</div> 
			
