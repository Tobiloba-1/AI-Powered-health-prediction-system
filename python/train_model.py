# train_model.py
import pandas as pd
import numpy as np
from sklearn.model_selection import train_test_split
from sklearn.ensemble import GradientBoostingClassifier
from sklearn.metrics import accuracy_score, roc_auc_score
import joblib

# Step 1: Create synthetic health data
np.random.seed(42)
n = 1000

age = np.random.randint(18, 80, n)
sex = np.random.choice(["male", "female"], n)
height_cm = np.random.randint(150, 190, n)
weight_kg = np.random.randint(50, 120, n)
systolic_bp = np.random.randint(100, 180, n)
fasting_glucose = np.random.randint(70, 200, n)
smoker = np.random.choice([0, 1], n)

# Create BMI and some logic for risk
bmi = weight_kg / ((height_cm / 100) ** 2)
risk = (
    (bmi > 30).astype(int)
    + (systolic_bp > 140).astype(int)
    + (fasting_glucose > 126).astype(int)
    + smoker
)
# Convert to binary target (1 = high risk)
risk_label = (risk >= 2).astype(int)

# Build dataframe
df = pd.DataFrame({
    "age": age,
    "sex": sex,
    "height_cm": height_cm,
    "weight_kg": weight_kg,
    "systolic_bp": systolic_bp,
    "fasting_glucose": fasting_glucose,
    "smoker": smoker,
    "bmi": bmi,
    "risk_label": risk_label
})

# Encode categorical
df["sex_m"] = (df["sex"] == "male").astype(int)

# Features and target
X = df[["age", "sex_m", "bmi", "systolic_bp", "fasting_glucose", "smoker"]]
y = df["risk_label"]

# Split
X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.2, random_state=42)

# Step 2: Train model
model = GradientBoostingClassifier()
model.fit(X_train, y_train)

# Step 3: Evaluate
y_pred = model.predict(X_test)
y_prob = model.predict_proba(X_test)[:, 1]
acc = accuracy_score(y_test, y_pred)
auc = roc_auc_score(y_test, y_prob)

print(f"Accuracy: {acc:.3f}")
print(f"AUC: {auc:.3f}")

# Step 4: Export model
joblib.dump(model, "models/risk_model_v1.joblib")
print("✅ Model saved as models/risk_model_v1.joblib")
