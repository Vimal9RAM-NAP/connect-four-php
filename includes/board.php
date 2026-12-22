<?php
// Board display
?>

<!-- Column Buttons -->

<div class="column-controls">

    <?php for ($col = 0; $col < 7; $col++): ?>

        <form method="POST">

            <button
                type="submit"
                name="column"
                value="<?= $col ?>"
                <?= ($gameOver || $board[0][$col] !== 0) ? 'disabled' : '' ?>
            >
                ↓
            </button>

        </form>

    <?php endfor; ?>

</div>


<!-- Connect Four Board -->

<div class="board">

    <?php for ($row = 0; $row < 6; $row++): ?>

        <?php for ($col = 0; $col < 7; $col++): ?>

            <?php $cell = $board[$row][$col]; ?>

            <div class="cell">

                <div class="slot <?= $cell === 1 ? 'red' : '' ?> <?= $cell === 2 ? 'yellow' : '' ?>">
                </div>

            </div>

        <?php endfor; ?>

    <?php endfor; ?>

</div>