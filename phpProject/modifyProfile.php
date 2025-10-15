<?php
include 'addProfile.inc.php';



?>


<div class='main'>
      <form action='' method='POST' enctype='multipart/form-data'>
      <p>Nom:   </p> <input name='mnom' type='text' placeholder='Nom'>
      <p>Prenom: </p><input name='mprenom' type='text' placeholder='Prenom'>
      <p>Date de naissance: </p><input name='mdatedenaissance' type='date' placeholder='Date De Naissance'>
      <p>CIN: </p><input name='mcin' type='text' placeholder='CIN'>
      <p>Upload New File: </p>
          <input type='file' name='newfile'></input><br>
      <button type='submit' name='medit'>Submit</button>
		<button name='cancel' ><a href="./index.php">Cancel</button>

      </form>

</div>
</body>
</html>