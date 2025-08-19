<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <link href="style.css" rel='stylesheet' type='text/css'>
    <meta charset="utf-8">
  </head>
  <body>
    <h1> Consulter un <span class="mato">élève</span> </h1> <!--class mato=couleur rouge-->
    <FORM METHOD='POST' ACTION='consulter_eleve.php'><!--formulaire pour chosir un eleve-->
      <label for="eleve">Choisissez un élève:</label>
      <select name="eleve" id="eleve">
        <?php
          include ("connexion.php"); //permet la connexion a la base de donné
          $query="SELECT * FROM eleves";
          //echo "<br>$query<br>";
          $list_eleves = mysqli_query($connect,$query);
          if (!$list_eleves){
            echo("<h2>Une <span class='mato'>erreur</span> a été rencontrée</h2><br>");
            echo"<br>La requête a échoué: ".mysqli_error($connect);
            exit;
          }else{
            while($row=mysqli_fetch_row($list_eleves)){
              echo "<option value=\"$row[0]\">$row[2] $row[1]</option>";//affiche le nom de l'élève et renvoi son id
            }
          }
          mysqli_close($connect);
        ?>
      </select><br><br>
      <INPUT type="Submit" Name="Envoyer"><br>
    </form>
  </body>
</html>
