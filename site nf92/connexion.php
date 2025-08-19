<?php
  $dbhost='tuxa.sme.utc';
  $dbuser='nf92a063';
  $dbpass='zeUW8wVv';
  $dbname='nf92a063';
  $connect=mysqli_connect($dbhost, $dbuser, $dbpass, $dbname) or die ('Erreur de connection à mysql');
  mysqli_set_charset($connect, 'utf8');//donne l'information qu'on code en utf8
?>
