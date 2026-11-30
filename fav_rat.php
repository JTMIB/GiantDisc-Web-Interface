<?php
/**
 * GiantDisc Web-Interface (Modernisierte Version)
 * 
 * @author Jürgen Thöns <juergen.thoens@gmx.de>
 * @copyright 2026 Jürgen Thöns
 * 
 * Basiert strukturell auf dem originalen GiantDisc-Interface von Rolf Brugger.
 * Dieses Programm ist Freie Software: Sie können es unter den Bedingungen
 * der GNU General Public License, wie von der Free Software Foundation
 * veröffentlicht, weitergeben und/oder modifizieren (Version 3 der Lizenz).
 */
 
include "control_web.inc";

  $link =  mysqli_connect( MYSQL_HOST, MYSQL_USER, MYSQL_PASS, MYSQL_DB );
  if ( ! $link )
      die( "Keine Verbindung zu MySQL" );

## Variablen aus Browser-Zeile
$cddbid=$_GET['cddbid_primnr'] ?? null;
if ($cddbid === null) { $cddbid = '000' . ($_GET['cddbid'] ?? ''); }
$evaluation=$_GET['evaluation'] ?? null;
$action=$_GET['action'] ?? null;

if($action == "set")
  {
  print "$action<br>";
  $ergebnis = mysqli_query( $link, "insert into album_fav (cddbid_primnr, evaluation) values('$cddbid', '$evaluation')" );
  }      

if($action == "update")
  {
  print "$action<br>";
  $ergebnis = mysqli_query( $link, "UPDATE album_fav SET evaluation = $evaluation WHERE cddbid_primnr LIKE '%$cddbid%'");
  } 

if($action == "delete")
  {
  print "$action<br>";
  $ergebnis = mysqli_query( $link, "DELETE FROM album_fav WHERE cddbid_primnr LIKE '%$cddbid%'");
  }

  #gd_free($ergebnis);
  mysqli_close( $link );
?>
<html>
  <head>
  <title>GiantDisc Web Interface: settings</title><meta http-equiv="Content-Type" content="text/html; charset=UTF-8"><meta name="author" content="Juergen Thoens">
  <meta name="pragma" content="no-cache">
  <meta http-equiv="cache-control" content="no-cache">
  <meta http-equiv="expires" content="100">
  <meta name="revisit-after" content="1">
<?php	print "<META HTTP-EQUIV='Refresh' CONTENT='1; URL=cover.php?cddbid=$cddbid'>";?>  
  <link href="gdweb.css" rel="stylesheet" type="text/css">
  <link rel="SHORTCUT ICON" href="img/gd16.ico">
  <link rel="stylesheet" type="text/css" href="style.css">
</head>
  <body>
<?php

#print "$cddbid<br>";
#print "$evaluation<br>";


?>
<hr noshade>
</body>
</html>  