<?php


$bmi = "";
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $weight = floatval($_POST["weight"]);
    $height = floatval($_POST["height"]);

    if ($weight > 0 && $height > 0) {
        $bmi = $weight / pow(($height / 100), 2);

        if ($bmi < 18.5) {
            $message = "You are Underweight.";
        } elseif ($bmi >= 18.5 && $bmi < 24.9) {
            $message = "You have a Normal weight.";
        } elseif ($bmi >= 25 && $bmi < 29.9) {
            $message = "You are Overweight.";
        } else {
            $message = "You are Obese.";
        }
    } else {
        $message = "Please enter valid values.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BMI Calculator</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="col-md-6 mx-auto bg-white shadow-lg rounded p-4">
        <h3 class="text-center mb-4">BMI Calculator</h3>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Weight (kg)</label>
                <input type="number" name="weight" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Height (cm)</label>
                <input type="number" name="height" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Calculate BMI</button>
        </form>

        <?php if ($bmi): ?>
        <div class="alert alert-info mt-4 text-center">
            <strong>Your BMI:</strong> <?= number_format($bmi, 1) ?><br>
            <span><?= $message ?></span>
        </div>
        <form action="nutrition.php" method="GET" class="mt-3 text-center">
            <input type="hidden" name="bmi" value="<?= number_format($bmi, 1) ?>">
            <button type="submit" class="btn btn-success">Proceed to Nutrition Recommendation</button>
        </form>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
