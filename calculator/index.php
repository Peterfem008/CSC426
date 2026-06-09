<?php
$result = '';
$expression = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $expression = $_POST['expression'] ?? '';
    $cleaned = trim($expression);

    if ($cleaned === '') {
        $error = 'Enter a calculation first.';
    } else {
        // Allow digits, decimal points, whitespace, parentheses and calculator operator symbols.
        if (!preg_match('#^[0-9+\-*/%^().\s\\\\]+$#', $cleaned)) {
            $error = 'Invalid characters in expression.';
        } else {
            // Replace calculator-friendly tokens with PHP-compatible operations.
            $phpExpression = str_replace('\\', '/', $cleaned);
            $phpExpression = str_replace('^', '**', $phpExpression);
            $phpExpression = preg_replace('/\s+/', '', $phpExpression);

            try {
                // Evaluate using a safe closure context.
                $result = eval('return ' . $phpExpression . ';');
                if ($result === false && preg_match('/\%/', $phpExpression)) {
                    // In case modulo returns false due to invalid operands,
                    // let the normal result show or error below.
                }
            } catch (ParseError | Error $e) {
                $error = 'Could not parse expression. Please check syntax.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple PHP Calculator</title>
    <style>
        body {
            background: linear-gradient(135deg, #0f172a, #1e293b);
            color: #f8fafc;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .calculator {
            width: 320px;
            padding: 24px;
            border-radius: 24px;
            background: rgba(15, 23, 42, 0.92);
            box-shadow: 0 20px 60px rgba(15, 23, 42, 0.45);
        }
        .calculator h1 {
            margin: 0 0 18px;
            font-size: 1.5rem;
            text-align: center;
        }
        .display {
            width: 100%;
            margin-bottom: 18px;
            border-radius: 18px;
            background: #0f172a;
            border: 1px solid rgba(148, 163, 184, 0.18);
            color: #e2e8f0;
            padding: 18px 16px;
            font-size: 1.15rem;
            min-height: 60px;
            box-sizing: border-box;
            overflow-wrap: break-word;
            word-break: break-all;
        }
        .display .value {
            display: block;
            font-size: 1.2rem;
            letter-spacing: 0.02em;
        }
        .error {
            color: #fecaca;
            font-size: 0.95rem;
            margin-bottom: 12px;
            text-align: center;
        }
        .buttons {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 10px;
        }
        .button {
            width: 100%;
            padding: 18px 0;
            border: none;
            border-radius: 14px;
            font-size: 1.05rem;
            cursor: pointer;
            transition: transform 0.16s ease, background-color 0.16s ease;
            color: #e2e8f0;
        }
        .button:hover {
            transform: translateY(-1px);
        }
        .button.operator {
            background: #334155;
        }
        .button.function {
            background: #334155;
        }
        .button.equals {
            background: #38bdf8;
            color: #0f172a;
            grid-column: span 2;
        }
        .button.clear {
            background: #fb7185;
        }
        .button.number {
            background: #1e293b;
        }
        .button:active {
            transform: translateY(1px);
        }
        form {
            margin: 0;
        }
        input[name="expression"] {
            position: absolute;
            left: -9999px;
            width: 1px;
            height: 1px;
            overflow: hidden;
        }
        .footer {
            margin-top: 18px;
            text-align: center;
            color: #94a3b8;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="calculator">
        <h1>PHP Calculator</h1>
        <?php if ($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <div class="display" id="display">
            <span class="value" id="expressionDisplay"><?= htmlspecialchars($expression !== '' ? $expression : '0') ?></span>
            <?php if ($result !== '' && !$error): ?>
                <span class="value">= <?= htmlspecialchars((string)$result) ?></span>
            <?php endif; ?>
        </div>
        <form method="post" id="calculatorForm">
            <input type="hidden" name="expression" id="expressionInput" value="<?= htmlspecialchars($expression) ?>">
            <div class="buttons">
                <button type="button" class="button function clear" data-action="clear">C</button>
                <button type="button" class="button operator" data-value="(">(</button>
                <button type="button" class="button operator" data-value=")">)</button>
                <button type="button" class="button operator" data-value="\">\</button>

                <button type="button" class="button number" data-value="7">7</button>
                <button type="button" class="button number" data-value="8">8</button>
                <button type="button" class="button number" data-value="9">9</button>
                <button type="button" class="button operator" data-value="/">/</button>

                <button type="button" class="button number" data-value="4">4</button>
                <button type="button" class="button number" data-value="5">5</button>
                <button type="button" class="button number" data-value="6">6</button>
                <button type="button" class="button operator" data-value="*">*</button>

                <button type="button" class="button number" data-value="1">1</button>
                <button type="button" class="button number" data-value="2">2</button>
                <button type="button" class="button number" data-value="3">3</button>
                <button type="button" class="button operator" data-value="-">-</button>

                <button type="button" class="button number" data-value="0">0</button>
                <button type="button" class="button number" data-value=".">.</button>
                <button type="button" class="button operator" data-value="%">%</button>
                <button type="button" class="button operator" data-value="+">+</button>

                <button type="button" class="button operator" data-value="^">^</button>
                <button type="submit" class="button equals">=</button>
            </div>
        </form>
        <div class="footer">Balogun Oluwafemi Peter - 220404020</div>
    </div>

    <script>
        const expressionInput = document.getElementById('expressionInput');
        const expressionDisplay = document.getElementById('expressionDisplay');
        const display = document.getElementById('display');
        const buttons = document.querySelectorAll('.button[data-value], .button[data-action]');

        let current = expressionInput.value || '';

        function updateDisplay() {
            expressionDisplay.textContent = current === '' ? '0' : current;
            expressionInput.value = current;
        }

        buttons.forEach(button => {
            button.addEventListener('click', () => {
                const action = button.dataset.action;
                const value = button.dataset.value;

                if (action === 'clear') {
                    current = '';
                    updateDisplay();
                    return;
                }

                if (value) {
                    current += value;
                    updateDisplay();
                }
            });
        });
    </script>
</body>
</html>
