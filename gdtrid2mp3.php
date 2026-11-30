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
 
### Set MIME-Type

# Parameters:
# $mp3f:    mp3 file like "tr0xab10f90c-4.mp3"
# $playtp:  play method. 
#			  "rd" Redirect URL
#			  "df" Dynamically generate mp3 file
#			  "pr" Winamp m3u Playlist remote file (URL)
# $locpath: local path to mp3 directories like "E:\"

include "control_web.inc";

#$link =  mysqli_connect(MYSQL_HOST,MYSQL_USER,MYSQL_PASS,MYSQL_DB);
#  if ( ! $link )
#      die( "Keine Verbindung zu MySQL" );

## Variablen aus Browser-Zeile
$playtp=$_GET['playtp'] ?? null;
$prAlbum=$_GET['prAlbum'] ?? null;
$albid=$_GET['albid'] ?? null;
$id=$_GET['id'] ?? null;
$mp3f = $_GET['mp3f'] ?? null;
$prPlaylist = $_GET['prPlaylist'] ?? null;
				
if(isset($mp3f)){
  $mp3path = full_mp3_fname($mp3f);
}

$httphost = $_SERVER["HTTP_HOST"] ?? null;

### Dynamically send file
if (strcmp(gd_str($playtp), "df")==0){
  header("Content-Type: audio/mp3");
  header("Content-Location: ".$mp3path);
  #header("Content-Disposition: filename=".$mp3path);
  if(!readfile($mp3path));
  exit; # if file doesn't exist, id3 tag is not correctly displayed in winamp!
}


##########################################################################
### Winamp Playlist remote file (URL / http)

if (strcmp(gd_str($playtp), "pr")==0 && !isset($prAlbum)){

 if ($prPlaylist >= 0){
 $link =  mysqli_connect( MYSQL_HOST, MYSQL_USER, MYSQL_PASS, MYSQL_DB );
  if ( ! $link )
      die( "Keine Verbindung zu MySQL" );
 $abfrage = "SELECT tracks.length, tracks.artist, tracks.title, tracks.mp3file
  FROM tracks, playlistitem
  WHERE playlistitem.playlist = $prPlaylist AND playlistitem.trackid = tracks.id ORDER BY playlistitem.tracknumber";
 $recset = mysqli_query ( $link, $abfrage);

    header("Content-disposition: inline; filename=playlist.m3u");
    header("Content-Type: audio/x-mpegurl");
    header("Content-Location: playlist.m3u");
    print "#EXTM3U\n";


$a = 0;
while ( $datensatz = gd_fetch_row($recset) )
    {
    foreach (gd_arr($datensatz) as $feld )
		  {
		  if ( $a == 0 )
			{
			print "#EXTINF:"."$feld".",";
			$a++;
			}
		  else
			{
			if ( $a == 1)
				{print "$feld"." - ";}
			if ( $a == 2)
				{print "$feld"."\n";}
			if ( $a == 3)
				{
				$l = strlen(gd_str($PATH_ABSOLUTE_mp3)) - 3;
				$mp3path = substr($PATH_ABSOLUTE_mp3,$l,3);
				print "http://$httphost/music"."$mp3path"."/";
				print "$feld"."\n";
				}
			$a++;
			}
		  if ( $a == 4)
		  		{$a = 0;}
		  }
	}
 gd_free($recset);
 mysqli_close( $link );  
 }
 else
 {
 $link =  mysqli_connect( MYSQL_HOST, MYSQL_USER, MYSQL_PASS, MYSQL_DB );
  if ( ! $link )
      die( "Keine Verbindung zu MySQL" );
  $abfrage = "SELECT * FROM tracks WHERE id=".$id." ";    	
  $recset = mysqli_query ( $link , $abfrage);
  if($row = gd_fetch_array($recset)) {
    header("Content-disposition: inline; filename=foo.m3u");
    header("Content-Type: audio/x-mpegurl");
    header("Content-Location: foo.m3u");
    print "#EXTM3U\n";
    print "#EXTINF:".$row['length'].",".$row['artist']." - ".$row['title']."\n";
    print "http://$httphost/~music/webint/".$mp3path."\n";
    gd_free($recset);
    mysqli_close( $link );  
 }
  }

exit;

?>

<?php
exit;
}


##########################################################################
### Winamp Playlist for album (by Merlot)
if(isset($prAlbum))
{
$link =  mysqli_connect( MYSQL_HOST, MYSQL_USER, MYSQL_PASS, MYSQL_DB );
  if ( ! $link )
      die( "Keine Verbindung zu MySQL" );
  $sql="SELECT * FROM tracks WHERE sourceid_primnr='$albid' ORDER BY tracknb ";
  $recset = mysqli_query ( $link, $sql);

   header("Content-disposition: inline; filename=playlist.m3u");
   header("Content-Type: audio/x-mpegurl");
   header("Content-Location: playlist.m3u");

  print "#EXTM3U\n";
  while($row = gd_fetch_array($recset)) {
   ###  Sonderzeichen zurück tauschen
   if (isset($row['artist'])) {
    $row['artist'] = str_replace("&#39;", "'", $row['artist']);
   }
   if (isset($row['title'])) {
    $row['title'] = str_replace("&#39;", "'", $row['title']);
   }    
  
   print "#EXTINF:";
   print "{$row['length']}";
   print ",";
   print "{$row['artist']}";
   print " - ";
   print "{$row['title']}";
   print "\n";
   

    $l = strlen(gd_str($PATH_ABSOLUTE_mp3)) - 3;
    $mp3path = substr($PATH_ABSOLUTE_mp3,$l,3);
    print "http://$httphost/music"."$mp3path"."/";
    print "{$row['mp3file']}";
    print "\n";

}
   gd_free($recset);
   mysqli_close( $link );   
#   exit;
}

  
##########################################################################
### Redirect to mp3 file
if (strcmp(gd_str($playtp), "rd")==0){
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<html>
<head>
<meta http-equiv="Refresh" content="0; URL=<?php print $mp3path;?> "> 
<title>mp3 redirector</title>
</head>
<body>
mp3 redirector
<br>
download file <?php print $mp3f; ?>
</body>
</html>
<?php
}
?>

