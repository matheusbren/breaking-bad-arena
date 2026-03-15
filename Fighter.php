<?php
class Fighter extends Character
{
    private string $criticalMessage;

    public function __construct(
        string $name,
        float $hp,
        int $attack,
        int $defense,
        int $intelligence,
        string $especial,
        string $criticalMessage
    ) {
        parent::__construct($name, $hp, $attack, $defense, $intelligence, $especial);
        $this->criticalMessage = $criticalMessage;
    }

    public function getCriticalMessage(): string
    {
        return $this->criticalMessage;
    }
}