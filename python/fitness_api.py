from fastapi import FastAPI
from pydantic import BaseModel
from fastapi.middleware.cors import CORSMiddleware

app = FastAPI()

# Allow frontend requests
app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],  # restrict in production
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

class FitnessRequest(BaseModel):
    age: int
    bmi: float
    gender: str
    activity: str
    goal: str

@app.post("/fitness/plan")
async def generate_fitness_plan(req: FitnessRequest):
    print("Received request:", req.dict())  # Add this line
    age, bmi, gender, activity, goal = req.age, req.bmi, req.gender.lower(), req.activity.lower(), req.goal.lower()

    # Determine intensity based on activity
    intensity_map = {"low": "Low", "moderate": "Medium", "high": "High"}
    intensity = intensity_map.get(activity, "Medium")

    # Adjust multipliers based on goal
    if goal == "weight_loss":
        duration_multiplier = 1.2
        calorie_multiplier = 1.3
    elif goal == "muscle_gain":
        duration_multiplier = 1.0
        calorie_multiplier = 1.2
    else:  # maintain
        duration_multiplier = 1.1
        calorie_multiplier = 1.1

    # Age & BMI adjustments (more recovery for older users)
    recovery_factor = 1.0
    if age >= 50:
        recovery_factor = 0.8
    elif age >= 35:
        recovery_factor = 0.9

    # Build dynamic today's workouts
    todaysWorkout = []

    # Cardio
    cardio_duration = int(15 * duration_multiplier * recovery_factor)
    cardio_calories = int(100 * calorie_multiplier * recovery_factor)
    cardio_exercises = [
        "Jumping Jacks: 3 sets x 30s",
        "High Knees: 3 sets x 30s",
        "Butt Kicks: 3 sets x 30s",
    ]
    if bmi > 30:
        cardio_exercises.append("Low Impact Walking: 10 min")

    todaysWorkout.append({
        "name": "Morning Cardio Boost",
        "duration": cardio_duration,
        "calories": cardio_calories,
        "intensity": intensity,
        "exercises": cardio_exercises,
    })

    # Strength
    strength_duration = int(30 * duration_multiplier * recovery_factor)
    strength_calories = int(250 * calorie_multiplier * recovery_factor)
    strength_exercises = [
        "Goblet Squats: 3 sets x 12 reps",
        "Dumbbell Rows: 3 sets x 10 reps/side",
        "Push-ups: 3 sets x 10 reps",
        "Glute Bridges: 3 sets x 15 reps",
    ]
    if gender == "female":
        strength_exercises.append("Resistance Band Side Steps: 3 sets x 15 reps")

    todaysWorkout.append({
        "name": "Full-Body Strength Circuit",
        "duration": strength_duration,
        "calories": strength_calories,
        "intensity": intensity,
        "exercises": strength_exercises,
    })

    # Core
    core_duration = int(10 * duration_multiplier * recovery_factor)
    core_calories = int(80 * calorie_multiplier * recovery_factor)
    core_exercises = [
        "Plank: 3 sets x 45s hold",
        "Bicycle Crunches: 3 sets x 20 reps",
    ]
    if bmi > 25:
        core_exercises.append("Mountain Climbers: 3 sets x 20 reps")

    todaysWorkout.append({
        "name": "Core Finisher",
        "duration": core_duration,
        "calories": core_calories,
        "intensity": intensity,
        "exercises": core_exercises,
    })

    # Evening Recovery
    recovery_exercises = [
        "Cat-Cow Stretch: 10 reps",
        "Child's Pose: 60s hold",
        "Deep Breathing Exercises",
    ]
    todaysWorkout.append({
        "name": "Evening Wind-Down",
        "duration": 10,
        "calories": 30,
        "intensity": "Low",
        "exercises": recovery_exercises,
    })

    # Weekly plan customization
    weeklyPlan = []
    days = ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"]
    focuses = {
        "weight_loss": ["Cardio", "Strength & Cardio", "Active Recovery", "HIIT & Core", "Cardio", "Strength", "Rest & Recharge"],
        "muscle_gain": ["Strength", "Strength & Core", "Active Recovery", "Full Body Strength", "Strength & Flexibility", "Cardio", "Rest & Recharge"],
        "maintain": ["Strength & Cardio", "Active Recovery", "Full Body Strength", "Core & HIIT", "Strength & Flexibility", "Cardio", "Rest & Recharge"],
    }

    for i, day in enumerate(days):
        weeklyPlan.append({
            "day": day,
            "focus": focuses.get(goal, focuses["maintain"])[i],
            "completed": False,
            "today": i == 3  # Thursday as "today" for example
        })

    return {"todaysWorkout": todaysWorkout, "weeklyPlan": weeklyPlan}


if __name__ == "__main__":
    import uvicorn
    uvicorn.run("fitness_api:app", host="127.0.0.1", port=8000, reload=True)

