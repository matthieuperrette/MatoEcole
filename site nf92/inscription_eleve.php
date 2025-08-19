<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <link href="style.css" rel='stylesheet' type='text/css'>
    <meta charset="utf-8">
  </head>
  <body>
    <h1> Inscription d'un <span class="mato">élève</span> </h1>
    <FORM METHOD='POST' ACTION='inscrire_eleve.php' >
      <label for="seance">Choisissez une seance:</label>
      <select name="idseance" id="seance">
        <?php
          include ("connexion.php");
          //un seul tableau aurait pu etre créer avec une jointure
          $query="SELECT * FROM seances WHERE DateSeance>=CURDATE()"; //on ne prend pas les séances anciennes
          //echo "$query <br>";
          $liste_seances = mysqli_query($connect,$query);
          if (!$liste_seances){
            echo("<h2>Une <span class='mato'>erreur</span> a été rencontrée</h2><br>");
            echo"<br>La requête a échoué: ".mysqli_error($connect);
            exit;
          }
          while($row=mysqli_fetch_row($liste_seances)){
            $query="SELECT nom FROM themes WHERE idtheme=$row[3]"; // permet d'aller chercher le nom du thème
            //echo "<br>$query2<br>";
            $theme= mysqli_query($connect,$query);
            if(!$theme){
              echo("<h2>Une <span class='mato'>erreur</span> a été rencontrée</h2><br>");
              echo"<br>La requête a échoué: ".mysqli_error($connect);
              exit;
            }
            $rowTheme=mysqli_fetch_row($theme);
            echo "<option value=\"$row[0]\">$rowTheme[0] du $row[1]</option>";
            //affiche le nom du thème la date de la séance et renvoii l'id de la séance
          }
        ?>
      </select><br>
      <label for="eleve">Choisissez un élève à inscrire:</label>
      <select name="ideleve" id="eleve">
        <?php
          $query="SELECT * FROM eleves";
          //echo "$query <br>";
          $liste_eleves = mysqli_query($connect,$query);
          if (!$liste_eleves){
            echo("<h2>Une <span class='mato'>erreur</span> a été rencontrée</h2><br>");
            echo"<br>La requête a échoué: ".mysqli_error($connect);
            exit;
          }
          while($row=mysqli_fetch_row($liste_eleves)){
            echo "<option value=\"$row[0]\">$row[2] $row[1]</option>";//affiche le prénom nom d'un élève et renvoi son id
          }
          mysqli_close($connect);
        ?>
      </select><br><br>
      <INPUT type="Submit" Name="Envoyer"><br>
    </form>
  </body>
</html>
