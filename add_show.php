<?php
include('index1.php');
require('connection.php');
?>
<!--<link rel="stylesheet" href="../../validation/dist/css/bootstrapValidator.css"/>
    
<script type="text/javascript" src="../../validation/dist/js/bootstrapValidator.js"></script>
   =============================================== -->
 
  
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Add Show
      </h1>
      <ol class="breadcrumb">
        <li><a href="index.php"><i class="fa fa-home"></i> Home</a></li>
        <li class="active">Add Show</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">

      <!-- Default box --> 
      <div class="box">
        <div class="box-body">
          <?php include('msgbox.php');?>
          <form action="addshow.php" method="post" id="form1">
            <div class="form-group">
              <label class="control-label">Select Movie</label>
              <select name="movie" class="form-control">
                <option value>Select Movie</option>
                <?php
                  $mv=mysqli_query($con,"select * from movies ");
                  while($movie=mysqli_fetch_array($mv))
                  {
                    ?>
                    <option value="<?php echo $movie['id'];?>"><?php echo $movie['name']; ?></option>
                    <?php
                  }
                ?>
              </select>
             
            </div>
            <div class="form-group">
              <label class="control-label">Select Screen</label>
              <select name="screen" class="form-control" id="screen">
                <option value>Select Screen</option>
                <?php
                  $sc=mysqli_query($con,"select * from screens ");
                  while($screen=mysqli_fetch_array($sc))
                  {
                    ?>
                    <option value="<?php echo $screen['screen_id']; ?>"><?php echo $screen['screen_name']; ?></option>
                    <?php
                  }
				  
                ?>
              </select>
            
            </div>
            <div class="form-group">
              <label class="control-label">Select Show Times</label>
              <select name="stime[]" class="form-control" id="stime" multiple>
                <option value="0">Select Show Times</option>
              </select>
              
            </div>
            <div class="form-group">
              <label class="control-label">Start Date</label>
              <input type="date" name="sdate" class="form-control"/>
             
            </div>
            <div class="form-group">
              <button class="btn btn-success">Add Show</button>
            </div>
          </form>
        </div> 
        <!-- /.box-footer-->
      </div>
      <!-- /.box -->

    </section>
    <!-- /.content -->
  </div>



<script type="text/javascript">
  $('#screen').change(function(){
    screen=$(this).val();
    $.ajax({
			url: 'get_showtime.php',
			type: 'POST',
			data: 'screen='+screen,
			dataType: 'html'
		})
		.done(function(data){
			//console.log(data);	
			$('#stime').html(data);    
		})
		.fail(function(){
			$('#stime').html('<option><i class="glyphicon glyphicon-info-sign"></i> Something went wrong, Please try again...</option>');
		});
  });
</script>
