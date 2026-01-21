<?php
// auteur: zhulide myumyun
// functie: unittests voor FietsCrud klasse

// Laad autoloader
require_once __DIR__ . '/../vendor/autoload.php';

use PHPUnit\Framework\TestCase;

class FietsCrudTest extends TestCase {
    private $fietsCrud;
    private $testFietsId;
    
    /**
     * Setup voor elke test
     */
    protected function setUp(): void {
        // Maak database connectie
        $database = CrudFietsen\Classes\Database::getInstance();
        
        // Maak FietsCrud instance volgens class diagram
        $this->fietsCrud = new CrudFietsen\Classes\FietsCrud($database->getConnection());
        
        // Voeg test fiets toe voor tests
        $testData = [
            'merk' => 'TestMerk_' . rand(1000, 9999),
            'type' => 'TestType',
            'prijs' => 999.99,
            'foto' => 'test.jpg'
        ];
        
        $this->fietsCrud->create($testData);
        $this->testFietsId = $database->getConnection()->lastInsertId();
    }
    
    /**
     * Cleanup na elke test
     */
    protected function tearDown(): void {
        // Verwijder test fiets
        if ($this->testFietsId) {
            try {
                $this->fietsCrud->delete($this->testFietsId);
            } catch (Exception $e) {
                // Negeer cleanup errors
            }
        }
    }
    
    /**
     * Test 1: Constructor volgens class diagram
     */
    public function testConstructorVolgensClassDiagram() {
        echo "Test 1: Constructor volgens class diagram... ";
        
        $database = CrudFietsen\Classes\Database::getInstance();
        $crud = new CrudFietsen\Classes\FietsCrud($database->getConnection());
        
        $this->assertInstanceOf(CrudFietsen\Classes\FietsCrud::class, $crud);
        
        echo "✓ PASS\n";
    }
    
    /**
     * Test 2: getAll() methode volgens class diagram
     */
    public function testGetAllMethode() {
        echo "Test 2: getAll() methode... ";
        
        $result = $this->fietsCrud->getAll();
        
        // Volgens class diagram: getAll(): array
        $this->assertIsArray($result);
        
        // Er moeten fietsen in zitten
        $this->assertNotEmpty($result);
        
        echo "✓ PASS (Aantal: " . count($result) . ")\n";
    }
    
    /**
     * Test 3: getById() methode volgens class diagram
     */
    public function testGetByIdMethode() {
        echo "Test 3: getById() methode... ";
        
        // Test met bestaand ID
        $result = $this->fietsCrud->getById($this->testFietsId);
        
        // Volgens class diagram: getById(int $id): ?array
        $this->assertIsArray($result);
        $this->assertEquals($this->testFietsId, $result['id']);
        
        // Test met niet-bestaand ID
        $nullResult = $this->fietsCrud->getById(999999);
        $this->assertNull($nullResult);
        
        echo "✓ PASS\n";
    }
    
    /**
     * Test 4: create() methode volgens class diagram
     */
    public function testCreateMethode() {
        echo "Test 4: create() methode... ";
        
        $testData = [
            'merk' => 'NieuweMerk',
            'type' => 'NieuweType',
            'prijs' => 123.45,
            'foto' => 'nieuw.jpg'
        ];
        
        // Volgens class diagram: create(array $data): bool
        $result = $this->fietsCrud->create($testData);
        $this->assertTrue($result);
        
        echo "✓ PASS\n";
    }
    
    /**
     * Test 5: update() methode volgens class diagram
     */
    public function testUpdateMethode() {
        echo "Test 5: update() methode... ";
        
        $updateData = [
            'merk' => 'BijgewerktMerk',
            'type' => 'BijgewerktType',
            'prijs' => 888.88,
            'foto' => 'update.jpg'
        ];
        
        // Volgens class diagram: update(int $id, array $data): bool
        $result = $this->fietsCrud->update($this->testFietsId, $updateData);
        $this->assertTrue($result);
        
        // Controleer of update werkt
        $updated = $this->fietsCrud->getById($this->testFietsId);
        $this->assertEquals('BijgewerktMerk', $updated['merk']);
        
        echo "✓ PASS\n";
    }
    
    /**
     * Test 6: delete() methode volgens class diagram
     */
    public function testDeleteMethode() {
        echo "Test 6: delete() methode... ";
        
        // Maak eerst een tijdelijke fiets
        $database = CrudFietsen\Classes\Database::getInstance();
        
        $tempData = [
            'merk' => 'TempMerk',
            'type' => 'TempType',
            'prijs' => 555.55,
            'foto' => 'temp.jpg'
        ];
        
        $this->fietsCrud->create($tempData);
        $tempId = $database->getConnection()->lastInsertId();
        
        // Volgens class diagram: delete(int $id): bool
        $result = $this->fietsCrud->delete($tempId);
        $this->assertTrue($result);
        
        // Controleer of verwijderd is
        $deleted = $this->fietsCrud->getById($tempId);
        $this->assertNull($deleted);
        
        echo "✓ PASS\n";
    }
    
    /**
     * Test 7: Complete CRUD workflow
     */
    public function testCompleteCrudWorkflow() {
        echo "Test 7: Complete CRUD workflow... ";
        
        $database = CrudFietsen\Classes\Database::getInstance();
        
        // 1. CREATE
        $newData = [
            'merk' => 'WorkflowMerk',
            'type' => 'WorkflowType',
            'prijs' => 777.77,
            'foto' => 'workflow.jpg'
        ];
        
        $createResult = $this->fietsCrud->create($newData);
        $this->assertTrue($createResult);
        
        $newId = $database->getConnection()->lastInsertId();
        
        // 2. READ (getById)
        $readResult = $this->fietsCrud->getById($newId);
        $this->assertEquals('WorkflowMerk', $readResult['merk']);
        
        // 3. UPDATE
        $updateData = [
            'merk' => 'UpdatedWorkflow',
            'type' => 'UpdatedType',
            'prijs' => 888.88,
            'foto' => 'updated.jpg'
        ];
        
        $updateResult = $this->fietsCrud->update($newId, $updateData);
        $this->assertTrue($updateResult);
        
        // 4. READ (getAll)
        $allResult = $this->fietsCrud->getAll();
        $found = false;
        foreach ($allResult as $fiets) {
            if ($fiets['id'] == $newId && $fiets['merk'] == 'UpdatedWorkflow') {
                $found = true;
                break;
            }
        }
        $this->assertTrue($found);
        
        // 5. DELETE
        $deleteResult = $this->fietsCrud->delete($newId);
        $this->assertTrue($deleteResult);
        
        // 6. VERIFY DELETE
        $verifyDelete = $this->fietsCrud->getById($newId);
        $this->assertNull($verifyDelete);
        
        echo "✓ PASS\n";
    }
}
?>