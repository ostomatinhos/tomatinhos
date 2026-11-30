<?php

?>
<aside class="menu-aulas" aria-label="Aulas do curso">
    <h2>Aulas do curso</h2>

    <ol>
        <?php for ($i = 1; $i <= TOTAL_AULAS; $i++): ?>
            <?php
            $feita    = $concluidas >= $i;
            $liberada = $concluidas >= $i - 1;
            $estado   = $feita ? 'Concluída' : ($liberada ? 'Liberada' : 'Bloqueada');
            $classe   = ($feita ? 'concluida' : '') . ($i === $aulaAtual ? ' atual' : '');
            ?>
            <li>
                <?php if ($liberada): ?>
                    <a href="<?= $raiz ?>aluno/aula<?= $i ?>.php" class="<?= trim($classe) ?>"<?= $i === $aulaAtual ? ' aria-current="page"' : '' ?>>
                        <span class="menu-marca"><?= $feita ? '&#10003;' : $i ?></span>
                        <span>Aula <?= $i ?>: <?= htmlspecialchars($AULAS[$i]['titulo']) ?></span>
                        <span class="menu-estado"><?= $estado ?></span>
                    </a>
                <?php else: ?>
                    <span class="item-bloqueado">
                        <span class="menu-marca"><?= $i ?></span>
                        <span>Aula <?= $i ?>: <?= htmlspecialchars($AULAS[$i]['titulo']) ?></span>
                        <span class="menu-estado"><?= $estado ?></span>
                    </span>
                <?php endif; ?>
            </li>
        <?php endfor; ?>

        <li class="menu-simulado">
            <a href="<?= $raiz ?>aluno/prova1.php">
                <span>Simulado</span>
                <span class="menu-estado">10 questões</span>
            </a>
        </li>
    </ol>
</aside>
