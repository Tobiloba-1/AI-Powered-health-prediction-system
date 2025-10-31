import joblib
import numpy as np

model = joblib.load("models/risk_model_v1.joblib")

# Example input: a 45-year-old male, 170cm, 90kg, BP=145, glucose=130, smoker=1
age = 45
sex_m = 1
height_cm = 170
weight_kg = 90
systolic_bp = 145
fasting_glucose = 130
smoker = 1
bmi = weight_kg / ((height_cm/100)**2)

features = np.array([[age, sex_m, bmi, systolic_bp, fasting_glucose, smoker]])
proba = model.predict_proba(features)[0][1]

print(f"Predicted Risk Probability: {proba:.2%}")
