<?php
declare(strict_types=1);
define('BASE_PATH', dirname(__DIR__));
require BASE_PATH.'/vendor/autoload.php';
$config=require BASE_PATH.'/config/database.php';
$server=new PDO(sprintf('mysql:host=%s;port=%s;charset=%s',$config['host'],$config['port'],$config['charset']),$config['username'],$config['password'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
$database=preg_replace('/[^a-zA-Z0-9_]/','',$config['database']);
$server->exec("CREATE DATABASE IF NOT EXISTS `$database` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$pdo=new PDO(sprintf('mysql:host=%s;port=%s;dbname=%s;charset=%s',$config['host'],$config['port'],$database,$config['charset']),$config['username'],$config['password'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
$applied = (new \NaijaSolarShop\Core\MigrationRunner($pdo))->migrate(BASE_PATH.'/database/migrations');
$productCount = (int) $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
$seeded = false;
if ($productCount === 0) {
    $pdo->beginTransaction();
    try {
        \NaijaSolarShop\Models\ProductCatalog::seed($pdo);
        $pdo->commit();
        $seeded = true;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        throw $e;
    }
}
echo 'Migrations complete; '.count($applied).' migration(s) applied. ';
echo $seeded ? 'Initial catalogue seeded with '.count(\NaijaSolarShop\Models\ProductCatalog::seedData())." products.\n" : "Existing catalogue left unchanged ({$productCount} products).\n";
