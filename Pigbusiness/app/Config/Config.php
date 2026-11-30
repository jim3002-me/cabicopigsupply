<?php
if(session_status()===PHP_SESSION_NONE){session_start();}
define('DB_HOST','127.0.0.1');
define('DB_NAME','hoyohoy_pig_supply_db');
define('DB_USER','root');
define('DB_PASS','');
define('APP_NAME','CABICO LIVE ANIMAL Stock');
define('BASE_URL','/Pigbusiness');
function db(){static $pdo=null; if($pdo===null){$pdo=new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4',DB_USER,DB_PASS,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);$pdo->exec("CREATE TABLE IF NOT EXISTS users (id INT AUTO_INCREMENT PRIMARY KEY,email VARCHAR(120) UNIQUE,password VARCHAR(255),role VARCHAR(40) DEFAULT 'user',verified TINYINT DEFAULT 0,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");
$pdo->exec("CREATE TABLE IF NOT EXISTS transactions (id INT AUTO_INCREMENT PRIMARY KEY,type VARCHAR(40),ref_id INT,amount DECIMAL(12,2),description TEXT,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");
$pdo->exec("ALTER TABLE wholesale_orders ADD COLUMN IF NOT EXISTS payment_method VARCHAR(40)");
$pdo->exec("ALTER TABLE wholesale_orders ADD COLUMN IF NOT EXISTS category VARCHAR(40)");
$pdo->exec("ALTER TABLE wholesale_orders ADD COLUMN IF NOT EXISTS barangay VARCHAR(120)");
$pdo->exec("ALTER TABLE wholesale_orders ADD COLUMN IF NOT EXISTS municipality VARCHAR(120)");
$pdo->exec("CREATE TABLE IF NOT EXISTS messages (id INT AUTO_INCREMENT PRIMARY KEY,session_id VARCHAR(80),sender VARCHAR(40),message TEXT,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");
$pdo->exec("CREATE TABLE IF NOT EXISTS chat_logs (id INT AUTO_INCREMENT PRIMARY KEY,session_id VARCHAR(80),sender VARCHAR(40),message TEXT,intent VARCHAR(40),ref_code VARCHAR(60),created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");
$pdo->exec("ALTER TABLE chat_logs ADD COLUMN IF NOT EXISTS intent VARCHAR(40)");
$pdo->exec("ALTER TABLE chat_logs ADD COLUMN IF NOT EXISTS ref_code VARCHAR(60)");
$pdo->exec("CREATE TABLE IF NOT EXISTS order_verifications (id INT AUTO_INCREMENT PRIMARY KEY,email VARCHAR(120),code_hash VARCHAR(255),created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");
$cnt=$pdo->query("SELECT COUNT(*) c FROM users")->fetch()['c'];if($cnt==0){$pdo->prepare("INSERT INTO users (email,password,role) VALUES (?,?,?)")->execute(['owner@hoyohoy.com',password_hash('owner123',PASSWORD_DEFAULT),'owner']);}
$pdo->exec("UPDATE users SET role='owner' WHERE role IS NULL OR role=''");
}return $pdo;}
