<?php
// auteur: zhulide myumyun
// functie: unittests voor Database klasse

// Laad autoloader
require_once __DIR__ . '/../vendor/autoload.php';

use PHPUnit\Framework\TestCase;

class DatabaseTest extends TestCase {
    
    /**
     * Test 1: Database connectie
     */
    public function testDatabaseConnectie() {
        echo "Test 1: Database connectie... ";
        
        try {
            $database = CrudFietsen\Classes\Database::getInstance();
            $connection = $database->getConnection();
            
            // Controleer of connectie werkt
            $this->assertInstanceOf(PDO::class, $connection);
            
            echo "✓ PASS\n";
            
        } catch (Exception $e) {
            $this->fail("Database connectie mislukt: " . $e->getMessage());
        }
    }
    
    /**
     * Test 2: Singleton pattern
     */
    public function testSingletonPattern() {
        echo "Test 2: Singleton pattern... ";
        
        $db1 = CrudFietsen\Classes\Database::getInstance();
        $db2 = CrudFietsen\Classes\Database::getInstance();
        
        // Beide moeten dezelfde instance zijn
        $this->assertSame($db1, $db2);
        
        echo "✓ PASS\n";
    }
    
    /**
     * Test 3: Database query
     */
    public function testDatabaseQuery() {
        echo "Test 3: Database query... ";
        
        $database = CrudFietsen\Classes\Database::getInstance();
        $connection = $database->getConnection();
        
        // Test een simpele query
        $stmt = $connection->query("SELECT 1 + 1 as resultaat");
        $result = $stmt->fetch();
        
        $this->assertEquals(2, $result['resultaat']);
        
        echo "✓ PASS\n";
    }
    
    /**
     * Test 4: Database bestaat
     */
    public function testDatabaseBestaat() {
        echo "Test 4: Database bestaat... ";
        
        $database = CrudFietsen\Classes\Database::getInstance();
        $connection = $database->getConnection();
        
        try {
            // Probeer onze database te gebruiken
            $connection->exec("USE schema_fietsen_data");
            
            // Als dit werkt, bestaat de database
            $this->assertTrue(true);
            
            echo "✓ PASS\n";
            
        } catch (Exception $e) {
            $this->fail("Database 'schema_fietsen_data' bestaat niet: " . $e->getMessage());
        }
    }
    
    /**
     * Test 5: Tabel bestaat
     */
    public function testTabelBestaat() {
        echo "Test 5: Tabel bestaat... ";
        
        $database = CrudFietsen\Classes\Database::getInstance();
        $connection = $database->getConnection();
        $connection->exec("USE schema_fietsen_data");
        
        try {
            // Probeer een query op fietsen tabel
            $stmt = $connection->query("SELECT COUNT(*) as aantal FROM fietsen");
            $result = $stmt->fetch();
            
            // Als dit werkt, bestaat de tabel
            $this->assertIsNumeric($result['aantal']);
            
            echo "✓ PASS (Aantal fietsen: " . $result['aantal'] . ")\n";
            
        } catch (Exception $e) {
            $this->fail("Tabel 'fietsen' bestaat niet: " . $e->getMessage());
        }
    }
    
    /**
     * Test 6: Prepared statement
     */
    public function testPreparedStatement() {
        echo "Test 6: Prepared statement... ";
        
        $database = CrudFietsen\Classes\Database::getInstance();
        $connection = $database->getConnection();
        
        // Test een prepared statement
        $stmt = $connection->prepare("SELECT ? as test");
        $stmt->execute([42]);
        $result = $stmt->fetch();
        
        $this->assertEquals(42, $result['test']);
        
        echo "✓ PASS\n";
    }
    
    /**
     * Test 7: Database foutafhandeling
     */
    public function testDatabaseFout() {
        echo "Test 7: Database foutafhandeling... ";
        
        $database = CrudFietsen\Classes\Database::getInstance();
        $connection = $database->getConnection();
        
        try {
            // Probeer een ongeldige query
            $connection->query("SELECT * FROM onbestaande_tabel");
            $this->fail("Moet een exception gooien voor onbestaande tabel");
            
        } catch (Exception $e) {
            // Dit is goed - er moet een exception zijn
            $this->assertStringContainsString('onbestaande_tabel', $e->getMessage());
            echo "✓ PASS (Goede foutafhandeling)\n";
        }
    }
}
?>