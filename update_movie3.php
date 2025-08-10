

<?php
    session_start();
    if (isset($_POST['update'])){
		require'connection.php';

$target_dir = "images/";
$target_file = $target_dir . basename($_FILES["image"]["name"]);
$uploadOk = 1;
$imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

// Check if image file is a actual image or fake image
  $check = getimagesize($_FILES["image"]["tmp_name"]);
  if($check !== false) {
    echo "File is an image - " . $check["mime"] . ".";
    $uploadOk = 1;
  } else {
    echo "File is not an image.";
    $uploadOk = 0;
  }
}

// Check if file already exists
if (file_exists($target_file)) {
  echo "Sorry, file already exists.";
  $uploadOk = 0;
}

// Check file size
if ($_FILES["image"]["size"] > 500000) {
  echo "Sorry, your file is too large.";
  $uploadOk = 0;
}

// Allow certain file formats
if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
&& $imageFileType != "gif"&& $imageFileType != "jfif" ) {
  echo "Sorry, only JPG, JPEG, jfif, PNG & GIF files are allowed.";
  $uploadOk = 0;
}


if ($uploadOk == 0) {
  echo "Sorry, your file was not uploaded.";

} else {
  if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
	 $flname="images/".basename($_FILES["image"]["tmp_name"]); 
    
mysqli_query($con,"update movies set name ='".$_POST['name']."' , 
			languageID ='".$_POST['l']."',genreID ='".$_POST['g']."',release_date ='".$_POST['rdate']."',cast ='".$_POST['cast']."',poster ='$flname',trailer='".$_POST['video']."',`description`='".$_POST['desc']."' where id =".$_POST['id']);


    
    header('location:add_movie.php');

  } else {
    echo "Sorry, there was an error uploading your file.";
  }
}
	
?>
?>