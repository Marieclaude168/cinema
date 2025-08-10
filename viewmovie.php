<?php
include ('index1.php');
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

<form action="delete_movie.php" method="post" >	
<div class="content-wrapper">

    <section class="content-header">
      <h1>
        Movies List
      </h1>
	 
    </section>
 <section class="content">
            <div class="container mt-3">
  <ol class="list-group list-group-numbered">
                 <?php 
				 require'connection.php';
                        $qry7=mysqli_query($con,"select * from movies");
                        if(mysqli_num_rows($qry7))
                        {
                        while($c=mysqli_fetch_array($qry7))
                        {
                        ?>
                <li class="list-group-item" name=movie><?php echo $c['name'];?>
                    <input type=submit class="o btn btn-danger" name='del' value='Delete' style="display: block;
				margin-left: auto;margin-right: 0;" onclick="del(<?php echo $c['id'];?>)">
              <input name='m' hidden value='<?php echo $c['id'];?>'>
                </li>
                  <?php
                       }}
                     ?>
                      </ol>
					  
            </div>
          

    </section>
    <!-- /.content -->
  </div>
<script>
function del(m)
    {
        if (confirm("Are you want to delete this movie") == true) 
        {
            window.location="del_movie.php?mid="+m;
        } 
    }
    </script>
