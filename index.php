
<?php
session_start();

// Початковий стан гри
if (!isset($_SESSION['board'])) {
    $_SESSION['board'] = array_fill(0, 9, '');
    $_SESSION['currentPlayer'] = 'X';
    $_SESSION['winner'] = '';
    $_SESSION['winningLine'] = [];
}

function checkWinner($board) {
    $combinations = [
        [0, 1, 2],
        [3, 4, 5],
        [6, 7, 8],
        [0, 3, 6],
        [1, 4, 7],
        [2, 5, 8],
        [0, 4, 8],
        [2, 4, 6]
    ];

    foreach ($combinations as $line) {
        if (
            $board[$line[0]] !== '' &&
            $board[$line[0]] === $board[$line[1]] &&
            $board[$line[1]] === $board[$line[2]]
        ) {
            return $line;
        }
    }

    return [];
}

// Обробка ходу
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'reset') {
        $_SESSION['board'] = array_fill(0, 9, '');
        $_SESSION['currentPlayer'] = 'X';
        $_SESSION['winner'] = '';
        $_SESSION['winningLine'] = [];
    }

    if ($action === 'move' && $_SESSION['winner'] === '') {
        $index = filter_var(
            $_POST['index'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (
            $index !== false &&
            $index >= 0 &&
            $index < 9 &&
            $_SESSION['board'][$index] === ''
        ) {
            $_SESSION['board'][$index] =
                $_SESSION['currentPlayer'];

            $line = checkWinner($_SESSION['board']);

            if (!empty($line)) {
                $_SESSION['winner'] =
                    $_SESSION['currentPlayer'];

                $_SESSION['winningLine'] = $line;
            } elseif (!in_array('', $_SESSION['board'], true)) {
                $_SESSION['winner'] = 'draw';
            } else {
                $_SESSION['currentPlayer'] =
                    $_SESSION['currentPlayer'] === 'X' ? 'O' : 'X';
            }
        }
    }

    header('Location: index.php');
    exit;
}

$board = $_SESSION['board'];
$winner = $_SESSION['winner'];
$currentPlayer = $_SESSION['currentPlayer'];
$winningLine = $_SESSION['winningLine'];
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Хрестики-нулики</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="game-container">
    <h1>Хрестики-нулики</h1>

    <div class="status">
        <?php if ($winner === 'draw'): ?>
            <p>Нічия!</p>
        <?php elseif ($winner !== ''): ?>
            <p>Переміг гравець <?= htmlspecialchars($winner) ?>!</p>
        <?php else: ?>
            <p>Хід гравця:
                <strong><?= htmlspecialchars($currentPlayer) ?></strong>
            </p>
        <?php endif; ?>
    </div>

    <form method="POST" id="gameForm">
        <input type="hidden" name="action" id="action">
        <input type="hidden" name="index" id="index">

        <div class="board">
            <?php foreach ($board as $i => $cell): ?>
                <button
                    type="button"
                    class="cell
                    <?= $cell === 'X' ? 'x' : '' ?>
                    <?= $cell === 'O' ? 'o' : '' ?>
                    <?= in_array($i, $winningLine) ? 'winner' : '' ?>"
                    onclick="makeMove(<?= $i ?>)"
                    <?= $cell !== '' || $winner !== '' ? 'disabled' : '' ?>
                >
                    <?= htmlspecialchars($cell) ?>
                </button>
            <?php endforeach; ?>
        </div>
    </form>

    <form method="POST">
        <input type="hidden" name="action" value="reset">
        <button type="submit" class="reset-button">
            Нова гра
        </button>
    </form>
</div>

<script src="script.js"></script>
</body>
</html>
