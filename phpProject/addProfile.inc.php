<?php
// connect to the database
include 'dbc.php';
$sql = "SELECT * FROM profiles";
$result = mysqli_query($conn, $sql);

$profiles = mysqli_fetch_all($result, MYSQLI_ASSOC);


//Export Table Excel


if(isset($_POST['ExportType'])){
  $filename = 'Profiles-Table.xls';
  

  header("Content-Type: application/vnd.ms-excel");
  header("Content-Disposition: attachment; filename=".$filename);
  ExportFile($profiles);

}
function ExportFile($profiles) {
  $heading = false;
    if(!empty($profiles))
      foreach($profiles as $profile) {
      if(!$heading) {
        // display field/column names as a first row
        echo implode("\t", array_keys($profile)) . "\n";
        $heading = true;
      }
      echo implode("\t", array_values($profile)) . "\n";
      }
    exit;
}


//download file
if (isset($_GET['profile_CIN'])) {
  $id = $_GET['profile_CIN'];



  
    $filepath = 'uploads/' . $id;

    if (file_exists($filepath)) {
        header('Content-Description: File Transfer');
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename=' . basename($filepath));
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize('uploads/' . $id));
        readfile('uploads/' . $id);

        exit;
    }

}





?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8" />
  <link rel="stylesheet" href="style.css">
  <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

  <img src="phplogo.png" height="200"></img>
  </head>





<?php

//ADD New Profile
if (isset($_POST['Add-Profile'])) { 

  $filename = $_FILES['myfile']['name'];
$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$datedenaissance = $_POST['datedenaissance'];
$cin = $_POST['cin'];

   $destination = 'uploads/' . $filename;

   $extension = pathinfo($filename, PATHINFO_EXTENSION);

   $file = $_FILES['myfile']['tmp_name'];
  $size = $_FILES['myfile']['size'];

  if (!in_array($extension, ['pdf'])) {
    echo "<script>
          
      
          
    swal({
      title: 'Your File Must Be .PDF',
      icon: 'warning',
      button: 'OK!',
    });



  


</script>";
  } elseif ($_FILES['myfile']['size'] > 1000000) {
    echo "<script>
          
      
          
    swal({
      title: 'The File Is Too Large!',
      icon: 'warning',
      button: 'OK!',
    });



  


</script>";
  } else {
      
      if (move_uploaded_file($file, $destination)) {
          $sql = "INSERT INTO profiles (Nom, Prenom, DateDeNaissance, CIN, File) Values ('".$nom."', '".$prenom."', '".$datedenaissance."','".$cin."','".$filename."');";
          if (mysqli_query($conn, $sql)) {
            echo "<script>
          
      
          
            swal({
              title: 'Profile Added Successfuly!',
              icon: 'success',
              button: 'OK!',
            });
      
      
      
          
      
      
        </script>";
          }
      } else {
        echo "<script>
          
      
          
        swal({
          title: 'An warning Occured!',
          icon: 'warning',
          button: 'OK!',
        });
  
  
  
      
  
  
    </script>";
      }
  }
}

//Edit Profile

if (isset($_POST['edit'])){
  $cinm = $_POST['CINM'];
  

   
    $sql = "SELECT * FROM profiles WHERE CIN='$cinm' ";
    $result = mysqli_query($conn, $sql);
        if(mysqli_num_rows($result) == 1) {
            header("location:modifyProfile.php?CINM=".$cinm."");
            
        } else {
          
          echo "<script>
          
      
          
            swal({
              title: 'Profile Not Found!',
              text: 'Please Check the CIN!',
              icon: 'warning',
              button: 'OK!',
            });
    
    
    
          
    
    
        </script>";
        }

  
}
      
if (isset($_POST['medit'])){


      $newfile= $_FILES['newfile']['name'];

      $cinm = $_GET ['CINM'];
      $mnom = $_POST['mnom'];
      $mprenom = $_POST['mprenom'];
      $mdatedenaissance = $_POST['mdatedenaissance'];
      $mcin = $_POST['mcin'];



  if (!isset($newfile) || trim($newfile) == ''){

      $sql1 = "UPDATE profiles SET Nom='$mnom', Prenom='$mprenom', DateDeNaissance='$mdatedenaissance', CIN='$mcin' WHERE CIN='$cinm'";
      
      if( mysqli_query($conn, $sql1))
      {
        echo "<script>
          
      
          
            swal({
              title: 'Edit Done!!',
              icon: 'success',
              button: 'OK!',
            });
    
    
    
          
    
    
        </script>";
      } else{
        echo "<script>
          
      
          
            swal({
              title: 'An warning Occured!',
              icon: 'warning',
              button: 'OK!',
            });
    
    
    
          
    
    
        </script>";
      }


  } else {

      $filenam = $_FILES['newfile']['name'];
      $destination = 'uploads/' . $filenam;

    
    $extension = pathinfo($filenam, PATHINFO_EXTENSION);

    
    $fil = $_FILES['newfile']['tmp_name'];
    $siz = $_FILES['newfile']['size'];

    if (!in_array($extension, ['pdf'])) {
      echo "<script>
          
      
          
      swal({
        title: 'Your File Must Be .PDF',
        icon: 'warning',
        button: 'OK!',
      });



    


  </script>";
    } elseif ($siz > 1000000) { 
      echo "<script>
          
      
          
      swal({
        title: 'The File Is Too Large!',
        icon: 'warning',
        button: 'OK!',
      });



    


  </script>";
    } else {
        
        if (move_uploaded_file($fil, $destination)) {
        
          $sql1 = "UPDATE profiles SET Nom='$mnom', Prenom='$mprenom', DateDeNaissance='$mdatedenaissance', CIN='$mcin', File='$filenam' WHERE CIN='$cinm'";
          
          if( mysqli_query($conn, $sql1))
          {
            echo "<script>
          
      
          
            swal({
              title: 'Edit Done!',
              icon: 'success',
              button: 'OK!',
            });
    
    
    
          
    
    
        </script>";
          } else{
            echo "<script>
          
      
          
            swal({
              title: 'An warning Occured!',
              icon: 'warning',
              button: 'OK!',
            });
    
    
    
          
    
    
        </script>";
          }
        }
    }    

  }


    
}


//Delete a profile
if (isset($_POST['delete'])) {
  $cinm = $_POST['CINM'];

    $sql = "SELECT * FROM profiles WHERE CIN='$cinm' ";
    $result = mysqli_query($conn, $sql);
        if(mysqli_num_rows($result) == 1) {
          $sql = "DELETE FROM profiles WHERE CIN='$cinm' ";
          $result = mysqli_query($conn, $sql);
            echo "<script>
          
      
          
            swal({
              title: 'Profile Deleted!',
              icon: 'success',
              button: 'OK!',
            });
    
    
    
          
    
    
        </script>";
        } else {
          
          echo  "<script>
          
      
          
          swal({
            title: 'Profile Not Found!',
            text: 'Please Check the CIN!',
            icon: 'warning',
            button: 'OK!',
          });
  
  
  
        
  
  
      </script>";
        }
}
  