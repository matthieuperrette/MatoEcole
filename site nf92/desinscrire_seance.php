<!DOCTYPE html>
<html>
<head lang="en" dir="ltr">
  <meta charset="utf-8">
  <link href="style.css" rel='stylesheet' type='text/css'>
</head>
<body>
  <?php
    @$infos=$_POST["infos"];
    $infos_explode=explode('|',$infos);
    //construit un tableau en séparant infos en deux autour de "|" (on a donc ideleve et idseance dans le tableau $infos_explode)
    //echo"$infos_explode[0] $infos_explode[1]";
    if (!empty($infos_explode[0])&&!empty($infos_explode[1])){
        include ("connexion.php");//connexion a la base de donnée
        //Sert à creer un tableau avec le nom prenom de l'élève, la date de la séance et le nom du thème
        $query="SELECT eleves.nom, eleves.prenom, themes.nom, seances.DateSeance
        FROM eleves
        INNER JOIN inscription ON eleves.ideleve=inscription.ideleve
        INNER JOIN seances ON seances.idseance=inscription.idseance
        INNER JOIN themes ON themes.idtheme=seances.idtheme
        WHERE inscription.ideleve=$infos_explode[0] AND inscription.idseance=$infos_explode[1]";
        //echo "<br>$query<br>";
        $result=mysqli_query($connect, $query);
        if(!$result){
          echo("<h2>Une <span class='mato'>erreur</span> a été rencontrée</h2><br>");
          echo"<br>La requête a échoué: ".mysqli_error($connect);
          exit;
        }
        $row=mysqli_fetch_row($result);
        echo"<h2>Désinscription de <span class='mato'>$row[1] $row[0]</span><br> à la <span class='mato'>séance</span> de $row[2] du $row[3]</h2>";
        $query="DELETE FROM inscription WHERE ideleve=$infos_explode[0] AND idseance=$infos_explode[1]";
        //echo "<br>$query<br>";
        $result=mysqli_query($connect, $query);
        if(!$result){
          echo("<h2>Une <span class='mato'>erreur</span> a été rencontrée</h2><br>");
          echo"<br>La requête a échoué: ".mysqli_error($connect);
          exit;
        }
        echo "<br>L'élève a correctement été désinscrit<br>";
        mysqli_close($connect);
    }else{
      echo("<h2>Une <span class='mato'>erreur</span> a été rencontrée</h2><br>");
      echo("Erreur de saisie de données<br>");
      echo("<a href='desinscription_seance.php'> Veuillez reéffectuer la requête</a><br>");
    }
  ?>
</body>
</html>
