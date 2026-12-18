<?php



$lib_path = LIB_PATH;
$document = run_perl("parser-kvs.pl", "$path/$dir");

$minDocLength = 1;

if (strlen($document) > $minDocLength){ 
 
  echo $document;}
 else {
   echo "Nothing to Show";


}
?>
