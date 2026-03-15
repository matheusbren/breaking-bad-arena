<?php
class Arena
{
    private int $round = 0;

    private function hpBar(float $current, float $max, int $size = 20): string
    {
        $filled = (int) round(($current / $max) * $size);
        $empty = $size - $filled;
        $bar = str_repeat("█", $filled) . str_repeat("░", $empty);

        if ($filled > $size * 0.6) {
            $color = "\033[32m";
        } elseif ($filled > $size * 0.3) {
            $color = "\033[33m";
        } else {
            $color = "\033[31m";
        }

        return $color . "[" . $bar . "]\033[0m " . (int)$current . "/" . (int)$max;
    }

    public function startBattle(Character $p1, Character $p2): void
    {
        $this->round = 0;

        echo "====================================\n";
        echo "       BATALHA 1v1 COMEÇA!\n";
        echo " Jogador 1: " . $p1->getName() . "\n";
        echo " Jogador 2: " . $p2->getName() . "\n";
        echo "====================================\n\n";
        sleep(1);

        while ($p1->isAlive() && $p2->isAlive()) {
            $this->round++;
            echo "\n--- Rodada $this->round ---\n\n";
            $this->showStatus($p1, $p2);

            echo "\n\033[33m>>> Turno de " . $p1->getName() . " (Jogador 1) <<<\033[0m\n";
            $choice1 = $this->getPlayerChoice($p1);

            echo "\n\033[36m>>> Turno de " . $p2->getName() . " (Jogador 2) <<<\033[0m\n";
            $choice2 = $this->getPlayerChoice($p2);

            echo "\n--- Ações da rodada ---\n\n";

            $p1->resetDefending();
            $p2->resetDefending();

            if ($choice1 === 3) $p1->startDefending();
            if ($choice2 === 3) $p2->startDefending();

            $this->resolveAction($choice1, $p1, $p2);
            if (!$p2->isAlive()) break;

            $this->resolveAction($choice2, $p2, $p1);
            if (!$p1->isAlive()) break;

            sleep(1);
        }

        $winner  = $p1->isAlive() ? $p1 : $p2;
        $winnerN = $p1->isAlive() ? "JOGADOR 1" : "JOGADOR 2";

        echo "\n====================================\n";
        echo "        FIM DE BATALHA!\n";
        echo "====================================\n";
        echo "  Vencedor:       $winnerN - " . $winner->getName() . "\n";
        echo "  Turnos:         " . $this->round . "\n";
        echo "  HP restante:    " . (int)$winner->getHp() . "/" . (int)$winner->getMaxHp() . "\n";
        echo "====================================\n\n";
    }

    private function getPlayerChoice(Character $player): int
    {
        $usesLeft = Character::SPECIAL_MAX_USES - $player->getSpecialUses();
        $specialStatus = $usesLeft <= 0
            ? "\033[31m(esgotada)\033[0m"
            : "\033[32m($usesLeft usos restantes)\033[0m";

        while (true) {
            echo "O que " . $player->getName() . " vai fazer?\n";
            echo "1) Atacar\n";
            echo "2) Usar habilidade especial (" . $player->getEspecial() . ") $specialStatus\n";
            echo "3) Defender (reduz dano recebido pela metade + chance de contra-ataque)\n";
            echo "Escolha (1-3): ";

            $input = trim(fgets(STDIN));

            if (is_numeric($input) && (int)$input >= 1 && (int)$input <= 3) {
                echo "\033[2J\033[H";
                return (int)$input;
            }

            echo "\033[31m[ERRO] Entrada inválida! Digite apenas 1, 2 ou 3.\033[0m\n\n";
        }
    }

    private function resolveAction(int $choice, Character $attacker, Character $defender): void
    {
        switch ($choice) {
            case 1:
                $attacker->attack($defender);
                if ($defender->isCurrentlyDefending() && $defender->isAlive()) {
                    $defender->tryCounterAttack($attacker);
                }
                break;

            case 2:
                try {
                    $attacker->useSpecial($defender);
                } catch (InvalidActionException $e) {
                    echo $e->getFormattedMessage() . "\n";
                    echo $attacker->getName() . " perdeu o turno!\n\n";
                }
                break;

            case 3:
                echo $attacker->getName() . " entrou em posição de DEFESA!\n\n";
                break;
        }
    }

    private function showStatus(Character $p1, Character $p2): void
    {
        echo "\033[33mJogador 1 - " . $p1->getName() . "\033[0m\n";
        echo "HP: " . $this->hpBar($p1->getHp(), $p1->getMaxHp()) . "\n\n";
        echo "\033[36mJogador 2 - " . $p2->getName() . "\033[0m\n";
        echo "HP: " . $this->hpBar($p2->getHp(), $p2->getMaxHp()) . "\n";
        echo "------------------------\n";
    }
}