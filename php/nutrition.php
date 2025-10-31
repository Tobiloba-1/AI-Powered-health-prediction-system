<?php
// nutrition.php
$bmi = isset($_GET['bmi']) ? floatval($_GET['bmi']) : '';
$recommendation = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $bmi = floatval($_POST['bmi']);
    $age = intval($_POST['age']);
    $gender = $_POST['gender'];
    $activity = $_POST['activity_level'];
    $goal = $_POST['goal'];

    // Send data to the Python AI API
    $api_url = "http://127.0.0.1:5002/nutrition"; // nutrition_api.py endpoint
    $data = [
        "bmi" => $bmi,
        "age" => $age,
        "gender" => $gender,
        "activity_level" => $activity,
        "goal" => $goal
    ];

    $options = [
        "http" => [
            "header"  => "Content-Type: application/json\r\n",
            "method"  => "POST",
            "content" => json_encode($data)
        ]
    ];

    $context  = stream_context_create($options);
    $result = @file_get_contents($api_url, false, $context);

    if ($result === FALSE) {
        $recommendation = "Error connecting to nutrition API.";
    } else {
        $response = json_decode($result, true);
        $recommendation = $response['recommendation'] ?? "No recommendation received.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nutrition Recommendation</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="col-md-8 mx-auto bg-white shadow-lg rounded p-4">
        <h3 class="text-center mb-4">Personalized Nutrition Recommendation</h3>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Age</label>
                <input type="number" name="age" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Gender</label>
                <select name="gender" class="form-select" required>
                    <option value="">-- Select Gender --</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                </select>
            </div>

            <input type="hidden" name="bmi" value="<?= htmlspecialchars($bmi) ?>">

            <div class="mb-3">
                <label class="form-label">Your BMI</label>
                <input type="number" class="form-control" value="<?= $bmi ?>" required>
            </div>


            <div class="mb-3">
                <label class="form-label">Activity Level</label>
                <select name="activity_level" class="form-select" required>
                    <option value="">-- Select Activity Level --</option>
                    <option value="low">Low (sedentary)</option>
                    <option value="moderate">Moderate (light exercise)</option>
                    <option value="high">High (daily workouts)</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Goal</label>
                <select name="goal" class="form-select" required>
                    <option value="">-- Select Your Goal --</option>
                    <option value="weight_loss">Lose Weight</option>
                    <option value="maintain">Maintain Weight</option>
                    <option value="muscle_gain">Gain Muscle</option>
                </select>
            </div>

          

            <button type="submit" class="btn btn-success w-100">Get Nutrition Plan</button>
        </form>

        <?php if ($recommendation): ?>
        <div class="alert alert-info mt-4">
            <h5 class="text-center">AI Recommendation</h5>
            <p class="text-center"><?= nl2br(htmlspecialchars($recommendation)) ?></p>
        </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
