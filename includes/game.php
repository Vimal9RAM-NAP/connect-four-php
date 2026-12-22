<?php

// Create an empty 6 x 7 board
function createBoard()
{
    return array_fill(0, 6, array_fill(0, 7, 0));
}


// Initialize a new game
function initializeGame()
{
    return [
        'board' => createBoard(),

        'current_player' => 1,

        'game_over' => false,

        'winner' => null,

        'scores' => [
            1 => 0,
            2 => 0
        ]
    ];
}


// Drop a disc into a selected column
function dropDisc(&$game, $column)
{
    // Stop if the game has ended
    if ($game['game_over']) {
        return;
    }

    // Check whether the column is valid
    if ($column < 0 || $column >= 7) {
        return;
    }

    // Start from the bottom row
    for ($row = 5; $row >= 0; $row--) {

        // Find an empty slot
        if ($game['board'][$row][$column] === 0) {

            // Place the current player's disc
            $game['board'][$row][$column] = $game['current_player'];

            // Check for a winner
            if (checkWin($game['board'], $row, $column)) {

                $game['game_over'] = true;

                $game['winner'] = $game['current_player'];

                $game['scores'][$game['current_player']]++;

            }

            // Check for a draw
            elseif (isDraw($game['board'])) {

                $game['game_over'] = true;

            }

            // Switch players
            else {

                $game['current_player'] =
                    $game['current_player'] === 1 ? 2 : 1;

            }

            return;
        }
    }
}


// Check whether the board is full
function isDraw($board)
{
    foreach ($board[0] as $cell) {

        if ($cell === 0) {
            return false;
        }
    }

    return true;
}