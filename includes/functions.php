<?php

// Count matching discs in a particular direction
function countDirection($board, $row, $column, $rowStep, $columnStep, $player)
{
    $count = 0;

    $row += $rowStep;
    $column += $columnStep;

    while (
        $row >= 0 &&
        $row < 6 &&
        $column >= 0 &&
        $column < 7 &&
        $board[$row][$column] === $player
    ) {
        $count++;

        $row += $rowStep;
        $column += $columnStep;
    }

    return $count;
}


// Check whether a player has connected four discs
function checkWin($board, $row, $column)
{
    $player = $board[$row][$column];

    // Horizontal, vertical, diagonal and reverse diagonal
    $directions = [
        [0, 1],
        [1, 0],
        [1, 1],
        [1, -1]
    ];

    foreach ($directions as $direction) {

        $rowStep = $direction[0];
        $columnStep = $direction[1];

        $count = 1;

        // Count in the forward direction
        $count += countDirection(
            $board,
            $row,
            $column,
            $rowStep,
            $columnStep,
            $player
        );

        // Count in the opposite direction
        $count += countDirection(
            $board,
            $row,
            $column,
            -$rowStep,
            -$columnStep,
            $player
        );

        if ($count >= 4) {
            return true;
        }
    }

    return false;
}