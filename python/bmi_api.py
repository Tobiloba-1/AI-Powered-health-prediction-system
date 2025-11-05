# bmi_api.py
from fastapi import FastAPI, HTTPException
from pydantic import BaseModel
from datetime import datetime
from typing import List

app = FastAPI()

# In-memory storage (replace with DB later)
bmi_history: List[dict] = []

class BmiInput(BaseModel):
    age: int
    weight: float
    height: float
    gender: str

@app.post("/bmi/calculate")
def calculate_bmi(data: BmiInput):
    if not all([data.age, data.weight, data.height, data.gender]):
        raise HTTPException(status_code=400, detail="All fields are required")
    
    height_m = data.height / 100
    bmi_value = round(data.weight / (height_m ** 2), 1)
    
    # Store BMI with date
    today = datetime.now().strftime("%a")
    bmi_history.append({"day": today, "bmi": bmi_value})
    
    # Return latest BMI and weekly history
    return {"bmi": bmi_value, "weeklyBmi": bmi_history}

if __name__ == "__main__":
    import uvicorn
    uvicorn.run("bmi_api:app", host="127.0.0.1", port=8000, reload=True)

