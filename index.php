<?php
require_once __DIR__ . "/IFightable.php";
require_once __DIR__ . "/InvalidActionException.php";
require_once __DIR__ . "/character.php";
require_once __DIR__ . "/Fighter.php";
require_once __DIR__ . "/arena.php";

$reset   = "\033[0m";
$yellow  = "\033[33m";
$green   = "\033[32m";
$red     = "\033[31m";
$cyan    = "\033[36m";
$magenta = "\033[35m";

$p1 = new Fighter("Heisenberg",       2200, 900, 700, 500, "Blue Meth",        "Precisão química absoluta!");
$p2 = new Fighter("Saul Goodman",     2200, 500, 700, 900, "Better Call Saul", "Lábia afiada como navalha!");
$p3 = new Fighter("Gus Fring",        2200, 700, 900, 500, "Los Pollos",       "Frieza de tirar o fôlego!");
$p4 = new Fighter("Mike Ehrmantraut", 2200, 800, 600, 700, "Coldly Calculated","Tiro certeiro, sem rasto!");

function clearScreen(): void
{
    echo "\033[2J\033[H";
}

function showCharacters(array $characters): void
{
    global $green, $reset;
    foreach ($characters as $idx => $char) {
        $number = $idx + 1;
        echo $green . " $number) " . $char->getName() . $reset . "\n";
        echo " Vida: " . (int)$char->getHp() . " | Ataque: " . $char->getAttack() . "\n";
        echo " Defesa: " . $char->getDefense() . " | Inteligência: " . $char->getIntelligence() . "\n\n";
    }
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

while (true) {
    clearScreen();
    echo $logo . "\n\n";
    echo $yellow . " BREAKING BAD ARENA\n";
    echo "════════════════════════════\n\n" . $reset;
    echo $green   . " 1 → Iniciar Batalha 1v1\n" . $reset;
    echo $magenta . " 0 → Sair\n\n" . $reset;
    echo $cyan    . "Escolha: " . $reset;
    $option = trim(fgets(STDIN));

    if ($option === '1') {
    clearScreen();
    $characters = [$p1, $p2, $p3, $p4];

    echo $yellow . "⚔ JOGADOR 1 ⚔\n\n" . $reset;
    echo $cyan . "Escolha seu personagem:\n\n" . $reset;
    showCharacters($characters);

    $choice1 = 0;
    while ($choice1 < 1 || $choice1 > 4) {
        echo $cyan . "Número (1-4): " . $reset;
        $choice1 = (int) trim(fgets(STDIN));
        if ($choice1 < 1 || $choice1 > 4) {
            echo $red . "Opção inválida! Digite um número entre 1 e 4.\n" . $reset;
        }
    }

    clearScreen();
    echo $yellow . "⚔ JOGADOR 2 ⚔\n\n" . $reset;
    echo $cyan . "Escolha seu personagem:\n\n" . $reset;
    showCharacters($characters);

    $choice2 = 0;
    while ($choice2 < 1 || $choice2 > 4 || $choice2 === $choice1) {
        echo $cyan . "Número (1-4): " . $reset;
        $choice2 = (int) trim(fgets(STDIN));
        if ($choice2 < 1 || $choice2 > 4) {
            echo $red . "Opção inválida! Digite um número entre 1 e 4.\n" . $reset;
        } elseif ($choice2 === $choice1) {
            echo $red . "Personagem já escolhido pelo Jogador 1! Escolha outro.\n" . $reset;
        }
    }

    $fighter1 = $characters[$choice1 - 1];
    $fighter2 = $characters[$choice2 - 1];

    $fighter1->reset();
    $fighter2->reset();

    clearScreen();
    echo $yellow . "Confronto:\n" . $reset;
    echo $yellow . " " . $fighter1->getName() . " VS " . $fighter2->getName() . "\n\n" . $reset;
    sleep(2);

    try {
        $arena = new Arena();
        $arena->startBattle($fighter1, $fighter2);
    } catch (InvalidActionException $e) {
        echo $e->getFormattedMessage() . "\n";
    }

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