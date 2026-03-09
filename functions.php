<?php
if ( ! defined( 'ABSPATH' ) ) {
  exit;
}
$sage_includes = [
  'lib/assets.php',
  'lib/setup.php',
  'lib/wrapper.php',
  'lib/admin.php',
  'lib/login.php',
  'lib/images.php',   
  'lib/emails.php',   
  'lib/globals.php', 
  'lib/navbar.php', 
  'lib/editor.php', 
  'lib/custom.php', 
  'lib/acf.php', 
  'lib/roles.php', 
  'lib/security.php',
  'lib/optimize.php',
  //'lib/ajax.php',
  //'lib/updates.php' // comentar esta llamada para actualizar core y plugins
];
foreach ($sage_includes as $file) {
  if (!$filepath = locate_template($file)) {
    trigger_error(sprintf( 'Error locating %s for inclusion' , $file), E_USER_ERROR);
  }
  require_once $filepath;
}
unset($file, $filepath);