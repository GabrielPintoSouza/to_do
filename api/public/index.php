<?php
define('ROOT_DIR', dirname(__DIR__));

//autoload
require_once ROOT_DIR . DIRECTORY_SEPARATOR . 'vendor' . DIRECTORY_SEPARATOR . 'autoload.php' ;

$dotenv = Dotenv\Dotenv::createImmutable(ROOT_DIR);
$dotenv->load();

//routers
echo 'Test router: '. $_ENV['DOT_ENV'];