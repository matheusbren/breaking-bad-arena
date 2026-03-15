<?php
abstract class Character implements IFightable
{
    const MAX_HP = 3000;
    const MIN_DAMAGE = 1;
    const SPECIAL_MAX_USES = 2;
    const DEFENSE_REDUCTION = 0.4;
    const SPECIAL_MULTIPLIER = 1.3;
    const CRITICAL_MULTIPLIER = 1.5;
    const BALANCED_STAT_SUM = 2100;

    private string $name;
    private float $hp;
    private float $maxHp;
    private int $attack;
    private int $defense;
    private int $intelligence;
    private string $especial;
    private bool $isDefending = false;
    private int $specialUses = 0;

    public function __construct(
        string $name,
        float $hp,
        int $attack,
        int $defense,
        int $intelligence,
        string $especial
    ) {
        $this->name = $name;
        $this->maxHp = min($hp, self::MAX_HP);
        $this->hp = $this->maxHp;
        [$this->attack, $this->defense, $this->intelligence] = self::normalizeStats(
            $attack,
            $defense,
            $intelligence
        );

        $this->especial = $especial;
    }

    public function getName(): string { return $this->name; }
    public function getHp(): float { return $this->hp; }
    public function getMaxHp(): float { return $this->maxHp; }
    public function getAttack(): int { return $this->attack; }
    public function getDefense(): int { return $this->defense; }
    public function getIntelligence(): int { return $this->intelligence; }
    public function getEspecial(): string { return $this->especial; }
    public function isCurrentlyDefending(): bool { return $this->isDefending; }
    public function getSpecialUses(): int { return $this->specialUses; }

    public function takeDamage(float $amount): void
    {
        $this->hp -= $amount;
        if ($this->hp < 0) $this->hp = 0;
    }

    public function defend(): void
    {
        $this->isDefending = true;
    }

    public function startDefending(): void { $this->isDefending = true; }
    public function resetDefending(): void { $this->isDefending = false; }

    public function isAlive(): bool
    {
        return $this->hp > 0;
    }

    public function attack(IFightable $target): void
    {
        $baseDamage = $this->attack;
        $reduction = 0;

        if ($target instanceof Character) {
            $reduction = $target->getDefense() * self::DEFENSE_REDUCTION;
        }

        $finalDamage = max(self::MIN_DAMAGE, $baseDamage - $reduction);

        if (rand(1, 100) <= $this->intelligence / 10) {
            $finalDamage *= self::CRITICAL_MULTIPLIER;
            echo "\033[33m" . $this->getCriticalMessage() . "\033[0m\n";
        }

        if ($target instanceof Character && $target->isCurrentlyDefending()) {
            $finalDamage = max(self::MIN_DAMAGE, $finalDamage * 0.5);
            echo $target->getName() . " está defendendo! Dano reduzido pela metade!\n";
        }

        $target->takeDamage($finalDamage);

        echo $this->name . " ataca " . ($target instanceof Character ? $target->getName() : "o alvo") . "!\n";
        echo "Dano causado: " . round($finalDamage) . "\n";

        if ($target instanceof Character) {
            echo $target->getName() . " agora tem " . (int)$target->getHp() . " de vida.\n\n";
        }
    }

    public function useSpecial(IFightable $target): void
    {
        if ($this->specialUses >= self::SPECIAL_MAX_USES) {
            throw new InvalidActionException("Habilidade especial de " . $this->name . " está esgotada!");
        }

        $this->specialUses++;
        $damage = $this->attack * self::SPECIAL_MULTIPLIER;

        if ($target instanceof Character && $target->isCurrentlyDefending()) {
            $damage = max(self::MIN_DAMAGE, $damage * 0.5);
            echo $target->getName() . " está defendendo! Dano reduzido!\n";
        }

        $target->takeDamage($damage);
        echo $this->name . " usou " . $this->especial . "!\n";
        echo "Dano especial: " . round($damage) . "!\n";

        if ($target instanceof Character) {
            echo $target->getName() . " agora tem " . (int)$target->getHp() . " de vida.\n\n";
        }
    }

    public function tryCounterAttack(IFightable $target): bool
    {
        $chance = ($this->intelligence / 1000) * 30;
        if (rand(1, 100) <= $chance) {
            $damage = max(self::MIN_DAMAGE, ($this->attack * 0.4));
            $target->takeDamage($damage);
            echo "\033[35m" . $this->name . " realizou um CONTRA-ATAQUE!\033[0m\n";
            echo "Dano: " . round($damage) . "\n\n";
            return true;
        }
        return false;
    }

    public function reset(): void
    {
        $this->hp = $this->maxHp;
        $this->isDefending = false;
        $this->specialUses = 0;
    }

    abstract public function getCriticalMessage(): string;

    private static function normalizeStats(int $attack, int $defense, int $intelligence): array
    {
        $current = $attack + $defense + $intelligence;
        if ($current === 0) {
            return [$attack, $defense, $intelligence];
        }

        $ratio = self::BALANCED_STAT_SUM / $current;
        $newAttack = max(1, (int) round($attack * $ratio));
        $newDefense = max(1, (int) round($defense * $ratio));
        $newIntelligence = max(1, (int) round($intelligence * $ratio));
        $sum = $newAttack + $newDefense + $newIntelligence;
        $diff = self::BALANCED_STAT_SUM - $sum;
        if ($diff !== 0) {
            $newAttack += $diff;
            if ($newAttack < 1) {
                $newAttack = 1;
            }
        }

        return [$newAttack, $newDefense, $newIntelligence];
    }
}