<?php
/** This config file is used by the local version of the web interface */

if (!isset($_config_included)) {
$_config_included = true;

require("class/DBDriver.interface.php");
require("class/drivermysql.class.php");

date_default_timezone_set("UTC");

$sqlDrv = new MySqlDriver(array(SQL_HOST => 'localhost', SQL_PORT => 3306, SQL_USER => 'storagerw', SQL_PASS => '', SQL_DB=> 'storage'));

}
?>
