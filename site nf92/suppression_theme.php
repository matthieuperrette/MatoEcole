<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <link href="style.css" rel='stylesheet' type='text/css'>
    <meta charset="utf-8">
  </head>
  <body>
    <h1> Suppression d'un <span class="mato">thème</span> </h1> <!--class mato=couleur rouge-->
    <FORM METHOD='POST' ACTION='supprimer_theme.php'>
      <label for="theme">Choisissez un thème:</label>
      <select name="idtheme" id="theme">
        <?php
          include ("connexion.php"); //permet la connexion a la base de donné
          $query="SELECT * FROM themes WHERE supprime=FALSE"; //ne pas prendre les thèmes déjà supprimer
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
      </select><br><br>
      <INPUT type="Submit" Name="Envoyer" value="Supprimer"><br>
    </form>
  </body>
</html>
