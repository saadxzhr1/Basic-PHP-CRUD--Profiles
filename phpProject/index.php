  <?php

include 'addProfile.inc.php';
?>

<title>Profiles Manager</title>
<body>

<div class='main'>
<! –– View All Profiles ––> 
<form method="POST" action="view.php">
    <button type="submit" id="viewprofiles" name="viewAll">View All Profiles</button>
</form>

  <! –– Add Profile Configuration ––> 

  
        <form action='index.php' method='POST' enctype='multipart/form-data' >
          <h1>Add New Profile</h1>
        <input name='nom' type='text' placeholder='Nom'></input>
        <input name='prenom' type='text' placeholder='Prenom'></input>
        <input name='datedenaissance' type='date' placeholder='Date De Naissance'></input>
        <input name='cin' type='text' placeholder='CIN'></input>
        <p>Upload File: </p>
          <input type='file' name='myfile'></input><br>
        <button type='submit' name='Add-Profile'>  Subbmit</button>
        </form>
        
      

<!–– Edit Profile Configuration ––> 


  <form action='' method='POST'>
  <h1>  Edit Profile:  </h1>
  <input name='CINM' type='text' placeholder='Please Enter Profile CIN to Edit'>
  <button type='submit'  name='edit'>Edit</button>
  <button type='submit'  name='delete'>Delete</button>
      </form>
      
</div>
</body>
</html>