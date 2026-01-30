<?php
/**
 * Script untuk membuat tabel coordinators di TiDB
 * Jalankan via browser: http://localhost/ronda%20almadani/Ronda-Almadani/create_coordinators_table.php
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: text/html; charset=utf-8');

// Direct connection to TiDB
$host = 'gateway01.ap-southeast-1.prod.aws.tidbcloud.com';
$port = '4000';
$name = 'ronda';
$user = '3cmJDj1dFPpqYxA.root';
$pass = 'hBPtj3S977s7dK9Z';

$dsn = "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";

echo "<html><body><pre style='font-family: monospace; font-size: 14px;'>";
echo "=== CREATE COORDINATORS TABLE ===\n\n";

try {
    echo "1. Connecting to TiDB Cloud...\n";
    echo "   Host: {$host}:{$port}\n";
    echo "   Database: {$name}\n\n";
    
    $options = array(
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_TIMEOUT => 30,
    );
    
    // Add SSL CA certificate
    $sslCa = __DIR__ . '/config/certs/isrgrootx1.pem';
    if (file_exists($sslCa)) {
        $options[PDO::MYSQL_ATTR_SSL_CA] = $sslCa;
        echo "   SSL CA: Found\n\n";
    } else {
        echo "   SSL CA: Not found (trying without)\n\n";
    }
    
    $pdo = new PDO($dsn, $user, $pass, $options);
    echo "   Connected successfully!\n\n";

    // Create coordinators table
    echo "2. Creating table 'coordinators'...\n";
    $sql = "CREATE TABLE IF NOT EXISTS `coordinators` (
        `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        `name` VARCHAR(100) NOT NULL,
        `phone` VARCHAR(30) NULL,
        `area` VARCHAR(100) NULL,
        PRIMARY KEY (`id`)
    )";
    
    $pdo->exec($sql);
    echo "   SQL executed successfully!\n\n";

    // Verify table exists
    echo "3. Verifying table...\n";
    $stmt = $pdo->query("SHOW TABLES LIKE 'coordinators'");
    $result = $stmt->fetch();
    
    if ($result) {
        echo "   Table 'coordinators' EXISTS!\n\n";
    } else {
        echo "   Table not found (might need manual creation)\n\n";
    }

    // Show all tables
    echo "4. All tables in database:\n";
    $stmt = $pdo->query("SHOW TABLES");
    while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
        echo "   - " . $row[0] . "\n";
    }

    echo "\n=== SUCCESS ===\n";
    echo "Tabel coordinators berhasil dibuat!\n";
    echo "Silakan hapus file ini setelah selesai.\n";

} catch (PDOException $e) {
    echo "=== ERROR ===\n";
    echo "Message: " . $e->getMessage() . "\n";
    echo "Code: " . $e->getCode() . "\n";
    
    echo "\n=== SOLUSI ===\n";
    echo "Jika gagal, buat tabel manual di TiDB Cloud Console:\n\n";
    echo "CREATE TABLE IF NOT EXISTS coordinators (\n";
    echo "    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,\n";
    echo "    name VARCHAR(100) NOT NULL,\n";
    echo "    phone VARCHAR(30) NULL,\n";
    echo "    area VARCHAR(100) NULL,\n";
    echo "    PRIMARY KEY (id)\n";
    echo ");\n";
}

echo "</pre></body></html>";
