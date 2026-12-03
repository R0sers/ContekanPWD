
<?php

require_once 'database.php';

$db = new Database();

$db->table('movies')
   ->where(['id' => 1])
   ->update([
       'title' => 'Avengers Endgame'
   ]);

?>
