<?php
class Character
{
    private $name;
    private $hp;
    private $attack;
    private $defense;
    private $intelligence;
    private $especial;
    private $isDefending = false;

    public function __construct($name, $hp, $attack, $defense, $intelligence, $especial)
    {
        $this->name = $name;
        $this->hp = $hp;
        $this->attack = $attack;
        $this->defense = $defense;
        $this->intelligence = $intelligence;
        $this->especial = $especial;
    }

    public function getName()
    {
        return $this->name;
    }

    public function getHp()
    {
        return $this->hp;
    }

    public function getAttack()
    {
        return $this->attack;
    }

    public function getDefense()
    {
        return $this->defense;
    }

    public function getIntelligence()
    {
        return $this->intelligence;
    }

    public function getEspecial()
    {
        return $this->especial;
    }

    public function displayInfo()
    {
        echo "Personagem: " . $this->name . "\n";
        echo "Vida: " . $this->hp . "\n";
        echo "Ataque: " . $this->attack . "\n";
        echo "Defesa: " . $this->defense . "\n";
        echo "Inteligência: " . $this->intelligence . "\n";
        echo "Especial:" . $this->especial . "\n";
        echo "------------------------\n";
    }

    public function takeDamage($amount)
    {
        $this->hp -= $amount;
        if ($this->hp < 0) {
            $this->hp = 0;
        }
    }

    public function startDefending()
    {
        $this->isDefending = true;
    }

    public function resetDefending()
    {
        $this->isDefending = false;
    }

    public function isDefending(): bool
    {
        return $this->isDefending;
    }
}