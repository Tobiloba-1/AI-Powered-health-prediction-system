<?php
// nutrition.php
$nutritionData = null;
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $bmi = floatval($_POST['bmi']);
    $age = intval($_POST['age']);
    $gender = $_POST['gender'];
    $activity = $_POST['activity_level'];
    $goal = $_POST['goal'];

    $api_url = "http://127.0.0.1:5003/nutrition"; // Flask API endpoint

    $data = [
        "bmi" => $bmi,
        "age" => $age,
        "gender" => $gender,
        "activity" => $activity,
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
        $error = "Error connecting to nutrition API.";
    } else {
        $response = json_decode($result, true);
        if (isset($response['error'])) {
            $error = "AI Error: " . $response['error'];
        } else {
            $nutritionData = $response;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI-Powered Nutrition Plan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="col-lg-8 mx-auto bg-white shadow p-4 rounded">
        <h3 class="text-center text-success mb-4">AI-Powered Nutrition Plan</h3>

        <!-- Input Form -->
        <form method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Age</label>
                    <input type="number" name="age" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Gender</label>
                    <select name="gender" class="form-select" required>
                        <option value="">-- Select Gender --</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">BMI</label>
                <input type="number" step="0.1" name="bmi" class="form-control" placeholder="e.g., 22.5" required>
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

            <div class="mb-4">
                <label class="form-label">Goal</label>
                <select name="goal" class="form-select" required>
                    <option value="">-- Select Goal --</option>
                    <option value="weight_loss">Lose Weight</option>
                    <option value="maintain">Maintain Weight</option>
                    <option value="muscle_gain">Gain Muscle</option>
                </select>
            </div>

            <button type="submit" class="btn btn-success w-100 py-2">Generate Nutrition Plan</button>
        </form>

        <?php if ($nutritionData): ?>
            <hr class="my-5">

            <h4 class="text-center mb-3 text-success">Your Personalized Nutrition Strategy</h4>
            <p class="text-center text-muted">Fuel your body with precision-guided meal plans for optimal performance.</p>

            <!-- Calorie & Macro Dashboard -->
            <div class="row text-center mt-4">
                <div class="col-md-3 mb-3">
                    <h5><?= $nutritionData['calories']['intake'] ?> / <?= $nutritionData['calories']['target'] ?> kcal</h5>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: <?= ($nutritionData['calories']['intake'] / $nutritionData['calories']['target']) * 100 ?>%"></div>
                    </div>
                    <small>Calorie Intake</small>
                </div>

                <div class="col-md-3 mb-3">
                    <h5><?= $nutritionData['macros']['protein']['intake'] ?> / <?= $nutritionData['macros']['protein']['target'] ?> g</h5>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: <?= ($nutritionData['macros']['protein']['intake'] / $nutritionData['macros']['protein']['target']) * 100 ?>%"></div>
                    </div>
                    <small>Protein</small>
                </div>

                <div class="col-md-3 mb-3">
                    <h5><?= $nutritionData['macros']['carbs']['intake'] ?> / <?= $nutritionData['macros']['carbs']['target'] ?> g</h5>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: <?= ($nutritionData['macros']['carbs']['intake'] / $nutritionData['macros']['carbs']['target']) * 100 ?>%"></div>
                    </div>
                    <small>Carbohydrates</small>
                </div>

                <div class="col-md-3 mb-3">
                    <h5><?= $nutritionData['macros']['fats']['intake'] ?> / <?= $nutritionData['macros']['fats']['target'] ?> g</h5>
                    <div class="progress">
                        <div class="progress-bar bg-danger" style="width: <?= ($nutritionData['macros']['fats']['intake'] / $nutritionData['macros']['fats']['target']) * 100 ?>%"></div>
                    </div>
                    <small>Healthy Fats</small>
                </div>
            </div>

            <hr class="my-4">
            <h5 class="mb-3">Today's Meal Plan</h5>

            <?php foreach ($nutritionData['meals'] as $meal): ?>
                <div class="card mb-3 shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="fw-bold text-success"><?= htmlspecialchars($meal['name']) ?></h6>
                        <p class="mb-1"><strong>Total:</strong> <?= $meal['total_calories'] ?> kcal, <?= $meal['total_protein'] ?>g Protein</p>
                        <ul class="list-unstyled mb-0">
                            <?php foreach ($meal['items'] as $item): ?>
                                <li>• <?= htmlspecialchars($item['name']) ?> —
                                    <?= $item['calories'] ?> kcal |
                                    <?= $item['protein'] ?>g P,
                                    <?= $item['carbs'] ?>g C,
                                    <?= $item['fats'] ?>g F
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php elseif ($error): ?>
            <div class="alert alert-danger mt-4 text-center"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
