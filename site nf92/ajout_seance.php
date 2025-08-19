<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <link href="style.css" rel='stylesheet' type='text/css'>
    <meta charset="utf-8">
  </head>
  <body>
    <h1> Ajout d'une <span class="mato">séance</span> </h1> <!--class mato=couleur rouge-->
    <FORM METHOD='POST' ACTION='ajouter_seance.php'> <!--formulaire donnant les infos de la séance-->
      <label for="theme">Choisissez un thème:</label>
      <select name="theme" id="theme">
        <?php
          include ("connexion.php"); //permet la connexion a la base de donné
          $query="SELECT * FROM themes WHERE supprime=FALSE"; //ne pas prendre les thèmes supprimer
          //echo "<br>$query<br>";
          $list_themes = mysqli_query($connect,$query);
          if (!$list_themes){
            echo("<h2>Une <span class='mato'>erreur</span> a été rencontrée</h2><br>");
            echo"<br>La requête a échoué: ".mysqli_error($connect);
            exit;
          }
          while($row=mysqli_fetch_row($list_themes)){
            echo "<option value=\"$row[0]\">$row[1]</option>";//affiche le nom du thème et renvoi son id
          }
          mysqli_close($connect);
        ?>
      </select><br>
    <label for="effectif">Effectif:</label>
    <INPUT type="number" Name="effectif" id="effectif" min="1" max="100"><br>
    <label for="date">Date:</label>
    <?php
    date_default_timezone_set('Europe/Paris');
    $date=date("Y\-m\-d");
    //echo("<br>la date est: $date<br>");
    echo("<INPUT type='date' Name='date' id='date' min='$date'><br><br>")
    ?>
    <INPUT type="Submit" Name="Envoyer"><br>
    <INPUT type="Reset" Name="Réinitialiser">
    </form>
  </body>
</html>
