from flask import Flask, request, jsonify
from flask_cors import CORS

app = Flask(__name__)
CORS(app)  # allow requests from React

@app.route("/recommend", methods=["POST"])
def recommend():
    try:
        data = request.get_json()
        age = float(data["age"])
        bmi = float(data["bmi"])
        gender = data.get("gender", "male").lower()
        activity = data.get("activity", "moderate").lower()  # low, moderate, high
        goal = data.get("goal", "maintain").lower()          # weight_loss, muscle_gain, maintain

        # --- Base calories ---
        base_calories = 2000 if gender == "male" else 1800
        if activity == "high":
            base_calories += 400
        elif activity == "moderate":
            base_calories += 200
        else:
            base_calories -= 100

        # --- Adjust calories based on goal ---
        if goal == "weight_loss":
            calories = base_calories - 400
            food_focus = "High protein, low carbs, high fiber"
            meals = [
                {"time": "Breakfast", "foods": [
                    {"name": "Oatmeal with Banana", "calories": 350, "protein": 12, "carbs": 60, "fat": 8},
                    {"name": "Green Tea", "calories": 5, "protein": 0, "carbs": 1, "fat": 0}
                ]},
                {"time": "Lunch", "foods": [
                    {"name": "Grilled Chicken with Rice", "calories": 500, "protein": 40, "carbs": 55, "fat": 10}
                ]},
                {"time": "Dinner", "foods": [
                    {"name": "Salad with Tuna", "calories": 400, "protein": 30, "carbs": 20, "fat": 15}
                ]}
            ]
        elif goal == "muscle_gain":
            calories = base_calories + 400
            food_focus = "High protein, complex carbs, healthy fats"
            meals = [
                {"time": "Breakfast", "foods": [
                    {"name": "Scrambled Eggs with Spinach", "calories": 320, "protein": 25, "carbs": 5, "fat": 22},
                    {"name": "Whole-Wheat Toast with Avocado", "calories": 200, "protein": 8, "carbs": 25, "fat": 10}
                ]},
                {"time": "Lunch", "foods": [
                    {"name": "Quinoa Salad with Chickpeas and Veggies", "calories": 450, "protein": 20, "carbs": 60, "fat": 15},
                    {"name": "Grilled Chicken Strips", "calories": 180, "protein": 35, "carbs": 0, "fat": 4}
                ]},
                {"time": "Dinner", "foods": [
                    {"name": "Baked Cod with Lemon and Herbs", "calories": 280, "protein": 40, "carbs": 2, "fat": 12},
                    {"name": "Roasted Sweet Potatoes", "calories": 150, "protein": 3, "carbs": 35, "fat": 0},
                    {"name": "Steamed Green Beans", "calories": 60, "protein": 3, "carbs": 12, "fat": 0}
                ]}
            ]
        else:
            calories = base_calories
            food_focus = "Balanced protein, carbs, and fiber"
            meals = [
                {"time": "Breakfast", "foods": [
                    {"name": "Smoothie with oats and banana", "calories": 300, "protein": 10, "carbs": 50, "fat": 8}
                ]},
                {"time": "Lunch", "foods": [
                    {"name": "Jollof rice with fish and salad", "calories": 550, "protein": 30, "carbs": 60, "fat": 15}
                ]},
                {"time": "Dinner", "foods": [
                    {"name": "Boiled yam with vegetables", "calories": 400, "protein": 10, "carbs": 40, "fat": 5}
                ]}
            ]

        result = {
            "daily_target": {"calories": calories, "protein": 150, "carbs": 250, "fat": 70},
            "consumed": {"calories": 0, "protein": 0, "carbs": 0, "fat": 0},
            "meals": meals,
            "food_focus": food_focus
        }
        return jsonify(result)

    except Exception as e:
        return jsonify({"error": str(e)}), 400


if __name__ == "__main__":
    app.run(port=5001, debug=True)
