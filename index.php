<?php
require_once "character.php";
require_once "arena.php";

$reset = "\033[0m";
$yellow = "\033[33m";
$green = "\033[32m";
$red = "\033[31m";
$cyan = "\033[36m";
$magenta = "\033[35m";

$p1 = new Character("Heisenberg", 55, 75, 60, 100, "Cozinha Azul");
$p2 = new Character("Saul Goodman", 65, 45, 70, 90, "Plano B");
$p3 = new Character("Gus Fring", 85, 85, 90, 95, "Olhar Mortal");
$p4 = new Character("Mike Ehrmantraut", 90, 95, 85, 80, "Silêncio Profissional");

function clearScreen()
{
    echo "\033[2J\033[H";
}

$logo = <<<LOGO
⣿⣿⣿⣿⣿⣿⣿⣿⣿⣿⣿⣿⣿⡿⠿⠿⠿⠿⢿⣿⣿⣿⣿⣿⣿⣿⣿⣿⣿⣿⣿⣿⣿
⣿⣿⣿⣿⣿⣿⣿⣿⠟⠋⠁⠀⠀⠀⠀⠀⠀⠀⠀⠉⠻⣿⣿⣿⣿⣿⣿⣿⣿⣿⣿⣿
⣿⣿⣿⣿⣿⣿⣿⠁⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢺⣿⣿⣿⣿⣿⣿⣿⣿⣿⣿
⣿⣿⣿⣿⣿⣿⣿⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠆⠜⣿⣿⣿⣿⣿⣿⣿⣿⣿⣿
⣿⣿⣿⣿⠿⠿⠛⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠉⠻⣿⣿⣿⣿⣿
⣿⣿⡏⠁⠀⠀⠀⠀⠀⣀⣠⣤⣤⣶⣶⣶⣶⣶⣦⣤⡄⠀⠀⠀⠀⢀⣴⣿⣿⣿⣿⣿
⣿⣿⣷⣄⠀⠀⠀⢠⣾⣿⣿⣿⣿⣿⣿⣿⣿⣿⣿⢿⡧⠇⢀⣤⣶⣿⣿⣿⣿⣿⣿⣿
⣿⣿⣿⣿⣿⣿⣾⣮⣭⣿⡻⣽⣒⠀⣤⣜⣭⠐⢐⣒⠢⢰⢸⣿⣿⣿⣿⣿⣿⣿⣿⣿
⣿⣿⣿⣿⣿⣿⣿⣏⣿⣿⣿⣿⣿⣿⡟⣾⣿⠂⢈⢿⣷⣞⣸⣿⣿⣿⣿⣿⣿⣿⣿⣿
⣿⣿⣿⣿⣿⣿⣿⣿⣽⣿⣿⣷⣶⣾⡿⠿⣿⠗⠈⢻⣿⣿⣿⣿⣿⣿⣿⣿⣿⣿⣿⣿
⣿⣿⣿⣿⣿⣿⣿⣿⣿⣿⣿⣿⡿⠻⠋⠉⠑⠀⠀⢘⢻⣿⣿⣿⣿⣿⣿⣿⣿⣿⣿⣿
⣿⣿⣿⣿⣿⣿⣿⡿⠟⢹⣿⣿⡇⢀⣶⣶⠴⠶⠀⠀⢽⣿⣿⣿⣿⣿⣿⣿⣿⣿⣿⣿
⣿⣿⣿⣿⣿⣿⡿⠀⠀⢸⣿⣿⠀⠀⠣⠀⠀⠀⠀⠀⡟⢿⣿⣿⣿⣿⣿⣿⣿⣿⣿⣿
⣿⣿⣿⡿⠟⠋⠀⠀⠀⠀⠹⣿⣧⣀⠀⠀⠀⠀⡀⣴⠁⢘⡙⢿⣿⣿⣿⣿⣿⣿⣿⣿
⠉⠉⠁⠀⠀⠀⠀⠀⠀⠀⠀⠈⠙⢿⠗⠂⠄⠀⣴⡟⠀⠀⡃⠀⠉⠉⠟⡿⣿⣿⣿⣿
⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⢷⠾⠛⠂⢹⠀⠀⠀⢡⠀⠀⠀⠀⠀⠙⠛⠿⢿
LOGO;

function CharactersWithAttributes($characters)
{
    global $green, $cyan, $reset;
    foreach ($characters as $idx => $char) {
        $number = $idx + 1;
        echo $green . " $number) " . $char->getName() . $reset . "\n";
        echo " Vida: " . $char->getHp() . " Ataque: " . $char->getAttack() . "\n";
        echo " Defesa: " . $char->getDefense() . " Inteligência: " . $char->getIntelligence() . "\n\n";
    }
}

while (true) {
    clearScreen();
    echo $logo . "\n\n";
    echo $yellow . " BREAKING BAD ARENA \n";
    echo "════════════════════════════\n\n" . $reset;
    echo $green . " 1 → Iniciar Batalha\n" . $reset;
    echo $magenta . " 0 → Sair\n\n" . $reset;
    echo $cyan . "Escolha: " . $reset;
    $option = trim(fgets(STDIN));

    if ($option === '1') {
        clearScreen();
        echo $yellow . "⚔⚔ BATALHA INICIADA ⚔⚔\n\n" . $reset;
        $characters = [$p1, $p2, $p3, $p4];
        echo $cyan . "Escolha o Lutador 1:\n" . $reset;
        CharactersWithAttributes($characters);
        echo $cyan . "Número (1-4): " . $reset;
        $choice1 = (int) trim(fgets(STDIN));

        clearScreen();
        echo $cyan . "Escolha o Lutador 2:\n" . $reset;
        CharactersWithAttributes($characters);
        echo $cyan . "Número (1-4): " . $reset;
        $choice2 = (int) trim(fgets(STDIN));

        if ($choice1 < 1 || $choice1 > 4 || $choice2 < 1 || $choice2 > 4 || $choice1 === $choice2) {
            echo $red . "\nEscolha inválida ou personagens iguais!\nVoltando ao menu...\n" . $reset;
            sleep(2);
            continue;
        }

        $fighter1 = $characters[$choice1 - 1];
        $fighter2 = $characters[$choice2 - 1];

        clearScreen();
        echo $yellow . "Lutadores selecionados:\n" . $reset;
        echo " • " . $fighter1->getName() . " (Vida: " . $fighter1->getHp() . ")\n";
        echo " • " . $fighter2->getName() . " (Vida: " . $fighter2->getHp() . ")\n\n";

        $arena = new Arena($fighter1, $fighter2);
        $arena->startInteractiveBattle($fighter1, $fighter2);

        echo "\n" . $green . "Pressione ENTER para voltar ao menu..." . $reset;
        fgets(STDIN);
    } elseif ($option === '0' || strtolower($option) === 'sair') {
        clearScreen();
        echo $magenta . "\n Até mais, parceiro...\n\n" . $reset;
        sleep(1);
        exit;
    } else {
        echo $red . "\n Opção inválida!\n" . $reset;
        sleep(1);
    }
}