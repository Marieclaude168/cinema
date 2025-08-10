<?php 
		include('header.php');
?>		
<section>
  <div class="container py-5">
    <div class="row">
	<br>
	<br>
	<?php
		require 'connection.php';
		$qry2=mysqli_query($con,"select * from movies  order by rand() limit 9");			
          	while($m=mysqli_fetch_array($qry2))
            {?>
      <div class="col-md-12 col-lg-4 mb-4 mb-lg-0">
        <div class="card" style="background-color:#8a5cad " >
        
          <a href="about.php?id=<?php echo $m['id'];?>"><img src="<?php echo $m['poster'];?>"class="card-img-top" alt="poster" width=250px height=500px /></a>

          <div class="card-body    " >
            <div class="d-flex justify-content-between">
              <p class="small">
			  <?php
				$row = mysqli_fetch_array(mysqli_query($con,"select * from genre where id=".$m['genreID']));
				echo "<span value=".$row['id'].">".$row['genre']."</span></label> ";							
				?></p>
              <p class="small "><?php echo $m['release_date'];?></p>
            </div>

            <div class="d-flex justify-content-between mb-3">
              <h5 class="mb-0"><?php echo $m['name'];?></h5>
              
            </div>

            
          </div>
        </div>
      </div>
			<?PHP }?>

    </div>
  </div>
</section>