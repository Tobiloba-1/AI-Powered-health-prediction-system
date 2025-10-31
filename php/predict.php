<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = [
        'age' => $_POST['age'],
        'bmi' => $_POST['bmi'],
        'blood_pressure' => $_POST['blood_pressure'],
        'cholesterol' => $_POST['cholesterol'],
        'glucose' => $_POST['glucose'],
        'gender' => $_POST['gender']
    ];

    // 1️⃣ Get health risk prediction
    $ch = curl_init('http://127.0.0.1:5001/predict');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    $response = curl_exec($ch);
    curl_close($ch);

    $result = json_decode($response, true);
    $risk_score = $result['risk_probability'] ?? 0;

    // 2️⃣ Get recommendation
    $data['risk_score'] = $risk_score;

    $ch = curl_init('http://127.0.0.1:5001/recommend');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    $rec_response = curl_exec($ch);
    curl_close($ch);

    $recommendation = json_decode($rec_response, true);
}
?>

<form method="post">
    <input type="number" name="age" placeholder="Age" required><br>
    <input type="text" name="bmi" placeholder="BMI" required><br>
    <input type="text" name="blood_pressure" placeholder="Blood Pressure" required><br>
    <input type="text" name="cholesterol" placeholder="Cholesterol" required><br>
    <input type="text" name="glucose" placeholder="Glucose Level" required><br>
    <select name="gender" required>
        <option value="">Select Gender</option>
        <option value="0">Male</option>
        <option value="1">Female</option>
    </select><br><br>
    <button type="submit">Predict & Recommend</button>
</form>

<?php if (!empty($result)): ?>
    <p><strong>Predicted Health Risk:</strong> <?= $risk_score ?>%</p>
    <?php if (isset($recommendation['recommendation'])): ?>
        <p><strong>AI Recommendation:</strong> <?= $recommendation['recommendation'] ?></p>
    <?php else: ?>
        <p>Error: <?= $recommendation['error'] ?? 'Unknown error' ?></p>
    <?php endif; ?>
<?php endif; ?>
