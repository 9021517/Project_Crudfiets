<?php
// auteur: zhulide myumyun
// functie: unittests voor Fiets klasse

// Laad autoloader
require_once __DIR__ . '/../vendor/autoload.php';

use PHPUnit\Framework\TestCase;

class FietsTest extends TestCase {
    
    /**
     * Test 1: Fiets constructor en getters
     */
    public function testFietsConstructorEnGetters() {
        echo "Test 1: Fiets constructor en getters... ";
        
        // Maak een nieuwe fiets
        $fiets = new CrudFietsen\Classes\Fiets(
            "Batavus",           // merk
            "Blockbuster",       // type
            999.99,              // prijs
            "fiets.jpg",         // foto
            1                    // id
        );
        
        // Test getters
        $this->assertEquals(1, $fiets->getId());
        $this->assertEquals("Batavus", $fiets->getMerk());
        $this->assertEquals("Blockbuster", $fiets->getType());
        $this->assertEquals(999.99, $fiets->getPrijs());
        $this->assertEquals("fiets.jpg", $fiets->getFoto());
        
        echo "✓ PASS\n";
    }
    
    /**
     * Test 2: Fiets setters
     */
    public function testFietsSetters() {
        echo "Test 2: Fiets setters... ";
        
        // Maak een nieuwe fiets
        $fiets = new CrudFietsen\Classes\Fiets("Test", "Test", 100);
        
        // Test setters
        $fiets->setMerk("Gazelle");
        $fiets->setType("Chamonix");
        $fiets->setPrijs(799.99);
        $fiets->setFoto("gazelle.jpg");
        
        // Controleer of setters werken
        $this->assertEquals("Gazelle", $fiets->getMerk());
        $this->assertEquals("Chamonix", $fiets->getType());
        $this->assertEquals(799.99, $fiets->getPrijs());
        $this->assertEquals("gazelle.jpg", $fiets->getFoto());
        
        echo "✓ PASS\n";
    }
    
    /**
     * Test 3: Fiets toArray() methode
     */
    public function testFietsToArray() {
        echo "Test 3: Fiets toArray()... ";
        
        // Maak een nieuwe fiets
        $fiets = new CrudFietsen\Classes\Fiets("Batavus", "Flying D", 749, "batavus.jpg", 2);
        
        // Test toArray()
        $array = $fiets->toArray();
        
        // Controleer array inhoud
        $this->assertIsArray($array);
        $this->assertArrayHasKey('merk', $array);
        $this->assertArrayHasKey('type', $array);
        $this->assertArrayHasKey('prijs', $array);
        $this->assertArrayHasKey('foto', $array);
        
        $this->assertEquals("Batavus", $array['merk']);
        $this->assertEquals("Flying D", $array['type']);
        $this->assertEquals(749, $array['prijs']);
        $this->assertEquals("batavus.jpg", $array['foto']);
        
        echo "✓ PASS\n";
    }
    
    /**
     * Test 4: Fiets fromArray() methode
     */
    public function testFietsFromArray() {
        echo "Test 4: Fiets fromArray()... ";
        
        // Test data
        $data = [
            'id' => 3,
            'merk' => 'Gazelle',
            'type' => 'Chamonix',
            'prijs' => 799,
            'foto' => 'gazelle.jpg'
        ];
        
        // Maak fiets van array
        $fiets = CrudFietsen\Classes\Fiets::fromArray($data);
        
        // Controleer
        $this->assertInstanceOf(CrudFietsen\Classes\Fiets::class, $fiets);
        $this->assertEquals(3, $fiets->getId());
        $this->assertEquals("Gazelle", $fiets->getMerk());
        $this->assertEquals("Chamonix", $fiets->getType());
        $this->assertEquals(799, $fiets->getPrijs());
        $this->assertEquals("gazelle.jpg", $fiets->getFoto());
        
        echo "✓ PASS\n";
    }
    
    /**
     * Test 5: Fiets zonder ID
     */
    public function testFietsZonderId() {
        echo "Test 5: Fiets zonder ID... ";
        
        // Maak fiets zonder ID (voor nieuwe fietsen)
        $fiets = new CrudFietsen\Classes\Fiets("Test", "Test", 100);
        
        $this->assertNull($fiets->getId());
        $this->assertEquals("Test", $fiets->getMerk());
        
        echo "✓ PASS\n";
    }
    
    /**
     * Test 6: Fiets met minimale data
     */
    public function testFietsMinimaleData() {
        echo "Test 6: Fiets met minimale data... ";
        
        // Maak fiets met alleen verplichte velden
        $fiets = new CrudFietsen\Classes\Fiets("Merk", "Type", 100);
        
        $this->assertEquals("Merk", $fiets->getMerk());
        $this->assertEquals("Type", $fiets->getType());
        $this->assertEquals(100, $fiets->getPrijs());
        $this->assertEquals("", $fiets->getFoto()); // Lege string als default
        
        echo "✓ PASS\n";
    }
    
    /**
     * Test 7: Fiets prijs als float
     */
    public function testFietsPrijsAlsFloat() {
        echo "Test 7: Fiets prijs als float... ";
        
        $fiets = new CrudFietsen\Classes\Fiets("Test", "Test", 123.45);
        
        // Prijs moet een float zijn
        $this->assertIsFloat($fiets->getPrijs());
        $this->assertEquals(123.45, $fiets->getPrijs());
        
        echo "✓ PASS\n";
    }
}
?>