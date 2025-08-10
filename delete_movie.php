
<?php
if (isset($_POST['del'])){
require'connection.php';
    $movie = $_POST['m'];
    
    $query="DELETE FROM movies WHERE id = ".$movie;
	
    $res = mysqli_query($con,$query);
	
	if ($res == 1) 
        echo "the movie $movie is succesfuly deleted";
    mysqli_close($con);
	}

?></div>
