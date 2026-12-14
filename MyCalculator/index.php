<?php
require_once 'db.php';

// Initialize variables
$num1_raw = $_POST['num1'] ?? '';
$num2_raw = $_POST['num2'] ?? '';
$num1 = '';
$num2 = '';

// Check if operator came from a direct operator button or the hidden field
$operator = $_POST['operator'] ?? $_POST['selected_operator'] ?? '';
$result = null;
$error = null;

// Handle "New Calculation" button click
if (isset($_POST['reset_all'])) {
    $num1_raw = '';
    $num2_raw = '';
    $operator = '';
} elseif ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!is_numeric($num1_raw) || !is_numeric($num2_raw)) {
        $error = "Please enter valid numeric values.";
    } else {
        $num1 = (float)$num1_raw;
        $num2 = (float)$num2_raw;

        switch ($operator) {
            case '+':
                $result = $num1 + $num2;
                break;
            case '-':
                $result = $num1 - $num2;
                break;
            case '*':
                $result = $num1 * $num2;
                break;
            case '/':
                if ($num2 == 0) {
                    $error = "Division by zero is not allowed.";
                } else {
                    $result = $num1 / $num2;
                }
                break;
            case '%':
                if ($num2 == 0) {
                    $error = "Modulo by zero is not allowed.";
                } else {
                    $result = fmod($num1, $num2);
                }
                break;
            case '^':
                $result = pow($num1, $num2);
                break;
            default:
                $error = "Select a valid operator.";
        }
    }

    // Insert record into Database table calculateEntries using Prepared Statements
    $stmt = $conn->prepare("INSERT INTO `claculateentries` (`num1`, `num2`, `operator`, `result`, `error`, `dt`) VALUES (?, ?, ?, ?, ?, NOW())");
    
    $val_result = ($result !== null) ? (string)$result : null;
    $val_error  = ($error !== null)  ? (string)$error  : null;
    $val_num1   = (string)$num1_raw;
    $val_num2   = (string)$num2_raw;

    $stmt->bind_param("sssss", $val_num1, $val_num2, $operator, $val_result, $val_error);
    $stmt->execute();
    $stmt->close();
}

// Fetch calculation history from database
$history_query = "SELECT * FROM `claculateentries` ORDER BY `srNo.` DESC LIMIT 10";
$history_result = $conn->query($history_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Awesome PHP Calculator</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="calculator-container">
    <div class="calculator-card">
        <div class="header">
            <h1>PHP Calculator</h1>
            <p>Database Connected Edition</p>
        </div>

        <!-- Display Screen -->
        <div class="display-container">
            <div class="previous-expression">
                <?php 
                    if ($num1_raw !== '' && $num2_raw !== '' && $operator !== '') {
                        echo htmlspecialchars("$num1_raw $operator $num2_raw =");
                    }
                ?>
            </div>
            <div class="current-result">
                <?php 
                    if ($error !== null) {
                        echo "<span class='error-message'>" . htmlspecialchars($error) . "</span>";
                    } elseif ($result !== null) {
                        echo htmlspecialchars((string)$result);
                    } else {
                        echo "0";
                    }
                ?>
            </div>
        </div>

        <!-- Form & Keypad -->
        <form method="POST" action="" class="calc-form">
            <div class="input-group">
                <input type="number" step="any" name="num1" id="num1" class="num-input" placeholder="First number" value="<?php echo htmlspecialchars((string)$num1_raw); ?>" required>
                <input type="number" step="any" name="num2" id="num2" class="num-input" placeholder="Second number" value="<?php echo htmlspecialchars((string)$num2_raw); ?>" required>
            </div>

            <!-- Hidden field to remember current operator when submit is pressed -->
            <input type="hidden" name="selected_operator" value="<?php echo htmlspecialchars($operator); ?>">

            <div class="keypad">
                <button type="submit" name="operator" value="+" class="btn btn-op">+</button>
                <button type="submit" name="operator" value="-" class="btn btn-op">-</button>
                <button type="submit" name="operator" value="*" class="btn btn-op">×</button>
                <button type="submit" name="operator" value="/" class="btn btn-op">÷</button>

                <button type="submit" name="operator" value="%" class="btn btn-op">%</button>
                <button type="submit" name="operator" value="^" class="btn btn-op">xʸ</button>
                <button type="submit" name="reset_all" value="1" class="btn btn-clear">New Question</button>

                <button type="submit" class="btn btn-equals">=</button>
            </div>
        </form>
    </div>

    <!-- Live Database Calculation Log -->
    <div class="history-card">
        <h2>Calculation History</h2>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Expression</th>
                        <th>Result / Status</th>
                        <th>Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($history_result && $history_result->num_rows > 0): ?>
                        <?php while ($row = $history_result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['srNo.']); ?></td>
                                <td><?php echo htmlspecialchars($row['num1'] . " " . $row['operator'] . " " . $row['num2']); ?></td>
                                <td>
                                    <?php 
                                        if ($row['error']) {
                                            echo "<span class='log-error'>" . htmlspecialchars($row['error']) . "</span>";
                                        } else {
                                            echo htmlspecialchars($row['result']);
                                        }
                                    ?>
                                </td>
                                <td><?php echo htmlspecialchars(date("H:i:s", strtotime($row['dt']))); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4">No entries found yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="script.js"></script>
</body>
</html>