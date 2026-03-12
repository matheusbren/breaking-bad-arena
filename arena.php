<?php
class Arena
{
    private $character1;
    private $character2;
    private $round = 0;

    public function __construct(Character $p1, Character $p2)
    {
        $this->character1 = $p1;
        $this->character2 = $p2;
    }

    public function startInteractiveBattle(Character $player, Character $enemy)
    {
        $this->round = 0;
        $playerDefendingThisTurn = false;

        echo "====================================\n";
        echo " BATALHA INTERATIVA COMEÇA AGORA! \n";
        echo " Você controla: " . $player->getName() . "\n";
        echo " Oponente: " . $enemy->getName() . "\n";
        echo "====================================\n\n";

        while ($player->getHp() > 0 && $enemy->getHp() > 0) {
            $this->round++;
            echo "\n--- Rodada $this->round ---\n\n";

            $this->showStatus($player, $enemy);

            $this->showTurnOptions($player);
            $choice = (int) trim(fgets(STDIN));

            $player->resetDefending();
            $playerDefendingThisTurn = false;

            $this->handlePlayerAction($choice, $player, $enemy);

            if ($enemy->getHp() <= 0) break;

            if ($choice === 3) {
                $player->startDefending();
                $playerDefendingThisTurn = true;
            }

            if ($enemy->getHp() > 0) {
                echo "\n" . $enemy->getName() . " está pensando...\n";
                sleep(1);

                $this->enemyAIAction($enemy, $player);

                if ($playerDefendingThisTurn) {
                    $player->resetDefending();
                }

                if ($player->getHp() <= 0) break;
            }

            sleep(1);
        }

        echo "\n====================================\n";
        if ($player->getHp() > 0) {
            echo "  VOCÊ VENCEU! " . $player->getName() . " é o campeão!\n";
        } else {
            echo "  DERROTA... " . $enemy->getName() . " venceu.\n";
        }
        echo "====================================\n\n";
    }

    private function attack(Character $attacker, Character $defender)
    {
        $baseDamage = $attacker->getAttack();
        $reduction = $defender->getDefense() * 0.4;
        $finalDamage = max(1, $baseDamage - $reduction);

        if (rand(1, 100) <= $attacker->getIntelligence() / 5) {
            $finalDamage *= 1.5;
            echo $attacker->getName() . " acertou um golpe CRÍTICO!\n";
        }

        if ($defender->isDefending()) {
            $finalDamage = max(1, $finalDamage * 0.5);
            echo $defender->getName() . " está defendendo! Dano reduzido pela metade!\n";
        }

        $defender->takeDamage($finalDamage);

        echo $attacker->getName() . " ataca " . $defender->getName() . "!\n";
        echo "Dano causado: " . round($finalDamage) . "\n";
        echo $defender->getName() . " agora tem " . $defender->getHp() . " de vida.\n\n";
    }

    private function showStatus(Character $p1, Character $p2)
    {
        echo "Seu status:    " . $p1->getName() . " | HP: " . $p1->getHp() . "\n";
        echo "Inimigo:       " . $p2->getName() . " | HP: " . $p2->getHp() . "\n";
        echo "------------------------\n";
    }

    private function showTurnOptions(Character $player)
    {
        echo "\nO que você vai fazer, " . $player->getName() . "?\n";
        echo "1) Atacar normalmente\n";
        echo "2) Usar habilidade especial (" . $player->getEspecial() . ")\n";
        echo "3) Defender (reduz dano recebido pela metade)\n";
        echo "\nEscolha (1-3): ";
    }

    private function handlePlayerAction(int $choice, Character $player, Character $enemy)
    {
        switch ($choice) {
            case 1:
                $this->attack($player, $enemy);
                break;

            case 2:
                $damage = $player->getAttack() * 1.8;
                $enemy->takeDamage($damage);
                echo $player->getName() . " usou " . $player->getEspecial() . "!\n";
                echo "Dano massivo: " . round($damage) . "!\n";
                break;

            case 3:
                echo $player->getName() . " entrou em posição de DEFESA!\n";
                echo "O próximo ataque do inimigo será reduzido pela metade.\n";
                break;

            default:
                echo "Opção inválida! Você perde o turno.\n";
                break;
        }
    }

    private function enemyAIAction(Character $enemy, Character $player)
    {
        if (rand(1, 100) <= 80) {
            $this->attack($enemy, $player);
        } else {
            $damage = $enemy->getAttack() * 1.4;
            $player->takeDamage($damage);
            echo $enemy->getName() . " usou uma técnica rápida!\n";
            echo "Dano: " . round($damage) . "\n";
        }
    }
}