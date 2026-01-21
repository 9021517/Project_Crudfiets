<?php
// auteur: zhulide myumyun
// functie: fiets klasse

namespace CrudFietsen\Classes;

class Fiets {
    private $id;
    private $merk;
    private $type;
    private $prijs;
    private $foto;
    
    public function __construct($merk, $type, $prijs, $foto = '', $id = null) {
        $this->id = $id;
        $this->merk = $merk;
        $this->type = $type;
        $this->prijs = $prijs;
        $this->foto = $foto;
    }
    
    // Getters
    public function getId(): ?int { return $this->id; }
    public function getMerk(): string { return $this->merk; }
    public function getType(): string { return $this->type; }
    public function getPrijs(): float { return $this->prijs; }
    public function getFoto(): string { return $this->foto; }
    
    // Setters
    public function setMerk(string $merk): void { $this->merk = $merk; }
    public function setType(string $type): void { $this->type = $type; }
    public function setPrijs(float $prijs): void { $this->prijs = $prijs; }
    public function setFoto(string $foto): void { $this->foto = $foto; }
    
    // To array voor database
    public function toArray(): array {
        return [
            'merk' => $this->merk,
            'type' => $this->type,
            'prijs' => $this->prijs,
            'foto' => $this->foto
        ];
    }
    
    // from array voor database
    public static function fromArray(array $data): self {
        return new self(
            $data['merk'],
            $data['type'],
            $data['prijs'],
            $data['foto'] ?? '',
            $data['id'] ?? null
        );
    }
}