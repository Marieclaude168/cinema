<?PhP

	require 'connection.php';
	$r=mysqli_query($con,"SELECT* FROM shows , show_time ,screens WHERE show_time.st_id =shows.st_id AND screens.screen_id= show_time.screen_id and shows.movie_id='". $_GET["q"]."'");
	?>
<form action="book_ticket.php" method="post" >	
<div class="container mt-3">           
  <table class="table table-hover">
    <thead>
      <tr>
        <th>Date</th>
        <th>Time</th>
        <th>Screen</th>
		<th>No. seats</th>
		<th>amount</th>
		<th></th>
      </tr>
    </thead>

 <?PhP
 
 while($row = mysqli_fetch_array($r)) {
	echo "<tbody><tr>";
	echo  "<td>".$row['start_date']."</td><td>".$row['start_time']."</td><td>".$row['screen_name']."</td>
		  <td>
			  <input type='number' class='form-control' id='seats' name='seats' value='1'>
			  <input type='hidden' name='amount' id='hm' value='".$row['charge']."'/>
		  </td>
		  <td id='amount'> $ ".$row['charge']."</td>
		  <td><button  class='btn-danger' id='book' value='book' name='book'>book</button></td>";
	echo "</tr>";

	$sc_name=$row['screen_name'];

	$shw_id=$row['s_id'];
 }
?>

    </tbody>
  </table>
</div>
</form>
<?php

if (isset($_POST['book'])) {

	$bookid="BKID".rand(1000000,9999999);

    $sql="INSERT INTO `bookings` VALUES (null,'$bookid',0,'".$row['s_id']."','".$row['screen_name']."','".$_POST['seats']."','".$_POST['amount']."','".$row['start_date']."',CURDATE(),'1')";
    $result=mysqli_query($con,$sql) ;	
}
 
?>
<script type="text/javascript">
	$('#seats').change(function(){
		var charge=<?php echo $row['charge'];?>;
		var amount=charge*$(this).val();
		$('#amount').html("$ "+amount);
		$('#hm').val(amount);
	});
</script>