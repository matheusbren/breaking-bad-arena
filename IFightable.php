<?php
interface IFightable
{
    public function attack(IFightable $target): void;
    public function defend(): void;
    public function useSpecial(IFightable $target): void;
    public function takeDamage(float $amount): void;
    public function isAlive(): bool;
}