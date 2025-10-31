import pandas as pd
import numpy as np
from sklearn.ensemble import RandomForestClassifier
from sklearn.model_selection import train_test_split
import joblib

# --- 1. Generate synthetic data ---
np.random.seed(42)
n = 1000

data = pd.DataFrame({
    'age': np.random.randint(18, 70, n),
    'bmi': np.random.uniform(18, 40, n),
    'blood_pressure': np.random.uniform(90, 160, n),
    'cholesterol': np.random.uniform(150, 300, n),
    'glucose': np.random.uniform(70, 200, n),
    'gender': np.random.randint(0, 2, n),  # 0=Male, 1=Female
    'risk_score': np.random.uniform(0, 100, n)
})

# --- 2. Define target labels (recommendation type) ---
def get_recommendation(row):
    if row['risk_score'] > 70 or row['bmi'] > 32:
        return "Strict Diet & High Fitness Plan"
    elif row['risk_score'] > 40:
        return "Balanced Diet & Moderate Exercise"
    else:
        return "Maintain Current Routine"

data['recommendation'] = data.apply(get_recommendation, axis=1)

# --- 3. Train model ---
X = data[['age', 'bmi', 'blood_pressure', 'cholesterol', 'glucose', 'gender', 'risk_score']]
y = data['recommendation']

X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.2, random_state=42)
model = RandomForestClassifier(n_estimators=100, random_state=42)
model.fit(X_train, y_train)

# --- 4. Evaluate & Save ---
accuracy = model.score(X_test, y_test)
print(f"✅ Model trained with accuracy: {accuracy:.3f}")

joblib.dump(model, 'models/recommendation_model_v1.joblib')
print("Model saved as models/recommendation_model_v1.joblib")
