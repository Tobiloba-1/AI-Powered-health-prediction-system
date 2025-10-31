from fastapi import FastAPI
from pydantic import BaseModel
import joblib
import numpy as np
import uvicorn

# Load trained model
MODEL = joblib.load("models/risk_model_v1.joblib")

# Define input schema
class Profile(BaseModel):
    age: int
    sex: str
    height_cm: float
    weight_kg: float
    systolic_bp: float
    fasting_glucose: float
    smoker: int = 0

app = FastAPI(title="Health Risk Prediction API")

@app.post("/predict/risk")
def predict_risk(data: Profile):
    # Calculate BMI
    bmi = data.weight_kg / ((data.height_cm / 100) ** 2)
    sex_m = 1 if data.sex.lower() == "male" else 0

    # Arrange features in the same order as training
    features = np.array([[data.age, sex_m, bmi, data.systolic_bp, data.fasting_glucose, data.smoker]])
    proba = MODEL.predict_proba(features)[0][1]

    risk_level = (
        "Low" if proba < 0.33 else
        "Moderate" if proba < 0.66 else
        "High"
    )

    return {
        "risk_score": round(float(proba), 4),
        "risk_level": risk_level,
        "message": f"Your predicted health risk level is {risk_level}"
    }

if __name__ == "__main__":
    uvicorn.run(app, host="127.0.0.1", port=8000)
