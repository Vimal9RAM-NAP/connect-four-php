# Connect Four

*A classic two-player Connect Four game built using PHP, HTML and CSS*
*Drop your discs into the board, take turns, and be the first player to connect four discs horizontally, vertically or diagonally!*

## Features

- Two-player local gameplay.
- Interactive 6 × 7 game board.
- Automatic player turn switching.
- Horizontal, vertical and diagonal win detection.
- Draw detection.
- Live scoreboard.
- Restart game while preserving scores.
- Reset scores and start fresh.
- Responsive interface.
- PHP session-based game state.
- No JavaScript or database required.

## Technologies Used

- PHP
- HTML5
- CSS3

## Project Structure

```text
connect-four-php/
├── index.php
├── includes/
│   ├── game.php
│   ├── board.php
│   └── functions.php
├── assets/
│   └── css/
│       └── style.css
├── README.md
└── .gitignore
```

## Getting Started

### Requirements

- PHP 8.0 or later
- A modern web browser

### Installation

1. Clone the repository:

```bash
git clone https://github.com/YOUR_USERNAME/connect-four-php.git
```

2. Navigate into the project directory:

```bash
cd connect-four-php
```

3. Start the PHP development server:

```bash
php -S localhost:8000
```

4. Open your browser and visit:

```text
http://localhost:8000
```

## How to Play

1. Player 1 starts with red discs.
2. Player 2 plays with yellow discs.
3. Players take turns selecting a column.
4. Discs automatically fall to the lowest available position.
5. Connect four discs in a row to win.
6. If the board fills without a winner, the game ends in a draw.

## Game Rules

A player wins by connecting four discs in any of these directions:

- Horizontal
- Vertical
- Diagonal (ascending)
- Diagonal (descending)

## License

This project is licensed under the `MIT License`