<?php

define('DB_SERVERIP', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
//
// 中壢
//
define('DB_DATABASE', 'db/stock');
define('DB_SOURCE'  , 'sqlite:'.DB_DATABASE.'.db');  // SQLite3，可自訂檔案名稱
//
// 淡水
//
define('DB_DATABASE6', 'db/stock6');
define('DB_SOURCE6'  , 'sqlite:'.DB_DATABASE6.'.db');  // SQLite3，可自訂檔案名稱
/////////////////

define('SET_CHARACTER', 'set character set utf8');   // utf8 或 big5 或此列加註移除

define('ERROR_CONNECT',   'Cannot connect server');  // 無法連接伺服器
define('ERROR_DATABASE',  'Cannot open database');  // 無法開啟資料庫
define('ERROR_CHARACTER', 'Character set error');  // 無法使用指定的校對字元集
define('ERROR_QUERY',     'Error in SQL Query');  // 無法執行資料庫查詢指令


function db_open()
{
    try {
       $pdo = new PDO(DB_SOURCE, DB_USERNAME, DB_PASSWORD); 
//       $pdo = new PDO(DB_SOURCE, DB_USERNAME, DB_PASSWORD, [PDO::SQLITE_ATTR_OPEN_FLAGS => PDO::SQLITE_OPEN_READONLY]); 
//       $pdo = new PDO(DB_SOURCE, DB_USERNAME, DB_PASSWORD, "int $flags = PDO::SQLITE_OPEN_READONLY"); 
//       $pdo = new PDO(DB_SOURCE, DB_USERNAME, DB_PASSWORD, [PDO::SQLITE_ATTR_OPEN_FLAGS => PDO::SQLITE_OPEN_READONLY]);
       
       
       if(defined('SET_CHARACTER')) $pdo->query(SET_CHARACTER);
    } catch (PDOException $e) { die('Error!: ' . $e->getMessage());}
    
    return $pdo;
}

function db_open6()
{
    try {
       $pdo = new PDO(DB_SOURCE6, DB_USERNAME, DB_PASSWORD); 
//       $pdo = new PDO(DB_SOURCE, DB_USERNAME, DB_PASSWORD, [PDO::SQLITE_ATTR_OPEN_FLAGS => PDO::SQLITE_OPEN_READONLY]); 
//       $pdo = new PDO(DB_SOURCE, DB_USERNAME, DB_PASSWORD, "int $flags = PDO::SQLITE_OPEN_READONLY"); 
//       $pdo = new PDO(DB_SOURCE, DB_USERNAME, DB_PASSWORD, [PDO::SQLITE_ATTR_OPEN_FLAGS => PDO::SQLITE_OPEN_READONLY]);
       
       
       if(defined('SET_CHARACTER')) $pdo->query(SET_CHARACTER);
    } catch (PDOException $e) { die('Error!: ' . $e->getMessage());}
    
    return $pdo;
}


function db_close()
{
     $pdo->close();
}




?>