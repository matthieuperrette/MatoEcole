<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <link href="style.css" rel='stylesheet' type='text/css'>
    <meta charset="utf-8">
  </head>
  <body>
    <h1> Désinscrire un <span class="mato">élève</span> </h1> <!--class mato=couleur rouge-->
    <FORM METHOD='POST' ACTION='desinscrire_seance.php'>
      <label for="ideleve">Choisissez un élève:</label>
      <select name="infos" id="ideleve">
        <?php
          include ("connexion.php"); //permet la connexion a la base de donné
          //renvoi toutes les informations concernant une inscription
          $query="SELECT inscription.ideleve, eleves.nom, eleves.prenom, themes.nom, seances.DateSeance, inscription.idseance
          FROM eleves
          INNER JOIN inscription ON eleves.ideleve=inscription.ideleve
          INNER JOIN seances ON seances.idseance=inscription.idseance
          INNER JOIN themes ON themes.idtheme=seances.idtheme
          WHERE  seances.DateSeance>=CURDATE()
          ORDER BY seances.DateSeance ASC"; // met le tableau dans l'ordre ascendant par rapport a la date de la séance
          //echo "<br>$query<br>";
          $list=mysqli_query($connect,$query);
          if (!$list){
            echo("<h2>Une <span class='mato'>erreur</span> a été rencontrée</h2><br>");
            echo"<br>La requête a échoué: ".mysqli_error($connect);
            exit;
          }
          while($row=mysqli_fetch_row($list)){
            echo "<option value=\"$row[0]|$row[5]\">$row[2] $row[1] inscrit(e) à $row[3] du $row[4]</option>"; // renvoi ideleve|idseance et permet l'affichage du nom, prenom, le nom du theme et la date de la seance
          }
          mysqli_close($connect);
        ?>
      </select><br><br>
      <INPUT type="Submit" Name="Envoyer"><br>
    </form>
  </body>
</html>
