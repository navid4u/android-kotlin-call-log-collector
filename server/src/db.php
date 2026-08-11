<?php
declare(strict_types=1);
function db(): PDO {
 static $pdo;if($pdo)return $pdo;$d=config()['database'];
 $dsn=sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',$d['host'],$d['port'],$d['name']);
 return $pdo=new PDO($dsn,$d['user'],$d['password'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);
}

