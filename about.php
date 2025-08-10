<?php include('header.php');
	require 'connection.php';
	$qry2=mysqli_query($con,"select * from movies where id='".$_GET['id']."'");
	$movie=mysqli_fetch_array($qry2);
?>

<div class="container-fluid text-light"  id="id">
  <div class="row">
    <div class="col-sm-6 ">
      <p><img src="<?php echo $movie['poster'];?>"class="card-img-top" alt="poster" width=450px height=800px /></p>
    </div>
    <div class="col-sm-6 ">
      <h1><?php echo $movie['name'];?></h1><br><br><br>
	  <p style="font-size:15px"><span><?php echo $movie['description']; ?></span></p><br>
	  <p style="font-size:15px"><b>Cast : </b> <span style="font-size:13px"><?php echo $movie['cast']; ?></span></p>
		<p style="font-size:15px"><b>Release Date : </b><span style="font-size:13px"><?php echo $movie['release_date']; ?></span></p>
		
		
		<?php
			$row1 = mysqli_fetch_array(mysqli_query($con,"select * from genre where id=".$movie['genreID']));
			echo "<p value=".$row1['id']."><b> Genre : </b> <span style='font-size:13px'>".$row1['genre']."</span></p> ";
			?>
		<p><?php
			$row2 = mysqli_fetch_array(mysqli_query($con,"select * from language where id=".$movie['languageID']));
			echo "<p value=".$row2['id']."> <b>Language : </b><span style='font-size:13px'>".$row2['desc']."</span></p>";
					
											
			?></p>
		<button type="button" class="btn" style="background-color:#8a5cad "><a href="<?php echo $movie['trailer']; ?>" class=text-light>Watch Trailer</a></button>

		<p id="x"><button type="button" class="btn text-light " style="background-color:#8a5cad ;display: block;
				margin-left: auto;margin-right: 0;" onclick="loadDoc()" align=right >Book Ticket</button></p>

    </div>
  </div>
</div>


<script>
function loadDoc() {
  const xhttp = new XMLHttpRequest();
  xhttp.onload = function() {
    document.getElementById("x").innerHTML = this.responseText;
  }
  var id=<?php echo $movie['id'];?>;
  xhttp.open("GET", "book_ticket.php?q="+id);
  xhttp.send();

}
</script>