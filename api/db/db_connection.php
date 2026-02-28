<?php
require_once dirname(__FILE__) . DIRECTORY_SEPARATOR . 'db_config.php';

function connection(){
    return new PDO(DB_TYPE . ':host=' . HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASSWORD);
}