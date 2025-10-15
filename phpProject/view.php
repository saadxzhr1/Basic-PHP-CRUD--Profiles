<?php include 'addProfile.inc.php';
?>
<title>View Profiles</title>
<button name='cancel'><a href="./index.php">Page d'accueil</button>

 <form action="<?php echo $_SERVER["PHP_SELF"]; ?>" method="post" id="export-form">
            <button type="submit" id="viewprofiles"  name='ExportType'>Download Excel</button>
					  </form>
<table>
<thead>
    <th>Nom</th>
    <th>Prenom</th>
    <th>Date de naissance</th>
    <th>CIN</th>
    <th>File</th>
    <th>Action</th>
</thead>
<tbody>
  <?php foreach ($profiles as $profile): ?>
    <tr>
      <td><?php echo $profile['Nom']; ?></td>
      <td><?php echo $profile['Prenom']; ?></td>
      <td><?php echo $profile['DateDeNaissance'] ;?></td>
      <td><?php echo $profile['CIN']; ?></td>
      <td><?php echo $profile['File']; ?></td>
      <td><a href="view.php?profile_CIN=<?php echo $profile['File'] ?>">Download pdf</a></td>
    </tr>
  <?php endforeach;?>
  
</tbody>
</table>

</body>
</html>
