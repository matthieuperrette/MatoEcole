<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <link href="style.css" rel='stylesheet' type='text/css'>
    <meta charset="utf-8">
  </head>
  <body>
    <h2>Veuillez remplir les notes des <span class='mato'>élèves</span></h2><br>
    <FORM METHOD='POST' ACTION='noter_eleve.php'><!--formulaire pour les notes des élèves-->
      <?php
        $i=0;//sert a vérifier l'entrée dans la boucle ligne 27
        @$idseance=$_POST["idseance"];
        if (!empty($idseance)){
          include ("connexion.php");
          //va chercher l'id, le nom, le prenom, la note des élèves inscris à la séance
          $query="SELECT eleves.ideleve, prenom, nom, note
          FROM eleves
          INNER JOIN inscription ON eleves.ideleve=inscription.ideleve
          WHERE idseance=$idseance";
          //echo "<br>$query<br>";
          $result= mysqli_query($connect,$query);
          if(!$result){
            echo("<h2>Une <span class='mato'>erreur</span> a été rencontrée</h2><br>");
            echo"<br>La requête a échoué: ".mysqli_error($connect);
            exit;
          }
          while($row_eleve_note=mysqli_fetch_row($result)){
            //echo"$row_eleve_note[3]<br>"; ancien test pour deboguer
            $i=1;
            if($row_eleve_note[3]!=-1){
              echo"<label for='$row_eleve_note[0]'>$row_eleve_note[1] $row_eleve_note[2]</label> ";
              echo"<INPUT type='number' name='$row_eleve_note[0]' value='$row_eleve_note[3]' id='$row_eleve_note[0]' min='0' max='40'>";
            }else{
              echo"<label for='$row_eleve_note[0]'>$row_eleve_note[1] $row_eleve_note[2]</label> ";
              echo"<INPUT type='number' name='$row_eleve_note[0]' id='$row_eleve_note[0]' min='0' max='40'>";
            }
            echo"<br>";
          }
          if ($i==0){//pas d'entrée dans la boucle aucun élève n'a participé a cette séance
            echo"aucun élève n'a participé a cette séance<br>";
            echo("<a href='validation_seance.php'>Veuillez noter une autre séance</a><br>");
          }else{
            echo"<br>";
            echo"<INPUT type='hidden' name='idseance' value='$idseance'>";
            echo"<INPUT type='Submit' Name='Envoyer' value='Envoyer'><br>";
            echo"<INPUT type='Reset' Name='Réinitialiser' value='Réinitialiser'><br>";
          }
          mysqli_close($connect);
        }else{
          echo("<h2>Une <span class='mato'>erreur</span> a été rencontrée</h2><br>");
          echo("Une erreur a été rencontrée<br>");
          echo("<a href='validation_seance.php'> Veuillez refaire la requête</a><br>");
        }

    ?>
   </form>
  </body>
</html>
