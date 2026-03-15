# Breaking Bad Arena ⚔️

Jogo de batalha 1v1 em PHP no terminal, baseado nos personagens da série **Breaking Bad**.

## Como jogar

**Requisitos:** PHP 8.0 ou superior instalado.

```bash
php index.php
```

No menu principal, escolha a opção `1` para iniciar uma batalha. Cada jogador escolhe um personagem e, em cada rodada, pode:

1. **Atacar** — causa dano baseado no atributo de ataque menos a defesa do adversário
2. **Usar habilidade especial** — dano aumentado (limitado a 2 usos por batalha)
3. **Defender** — reduz o dano recebido pela metade e pode gerar um contra-ataque

A batalha continua até um dos personagens chegar a 0 de HP.

## Personagens

| Personagem       | HP   | Ataque | Defesa | Inteligência | Especial           |
|------------------|------|--------|--------|--------------|--------------------|
| Heisenberg       | 2000 | 820    | 540    | 980          | Blue Meth          |
| Saul Goodman     | 1600 | 460    | 520    | 920          | Better Call Saul   |
| Gus Fring        | 2200 | 740    | 800    | 990          | Los Pollos         |
| Mike Ehrmantraut | 2400 | 880    | 860    | 800          | Coldly Calculated  |

## Estrutura do projeto

```
index.php               # Ponto de entrada, menu e seleção de personagens
Arena.php               # Lógica da batalha, turnos e resolução de ações
Character.php           # Classe abstrata com atributos e mecânicas de combate
Fighter.php             # Implementação concreta de Character
IFightable.php          # Interface de combate
InvalidActionException.php  # Exceção para ações inválidas (ex: especial esgotada)
```

## Mecânicas de combate

- **Crítico:** chance baseada na inteligência do personagem; causa 1,5x de dano
- **Contra-ataque:** ao defender, há chance de revidar com 40% do ataque
- **Especial:** causa 1,3x de dano; não pode ser usada mais de 2 vezes por batalha
- **Defesa:** reduz o dano recebido em 50% naquele turno
