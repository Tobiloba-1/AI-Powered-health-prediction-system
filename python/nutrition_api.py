from flask import Flask, request, jsonify

app = Flask(__name__)

@app.route('/nutrition', methods=['POST'])
def nutrition():
    data = request.get_json()
    try:
        age = float(data['age'])
        bmi = float(data['bmi'])
        gender = data.get('gender', '').lower()
        goal = data.get('goal', '').lower()       # weight_loss, muscle_gain, maintain
        activity = data.get('activity', '').lower()  # low, moderate, high

        # --- Calculate basic calorie target ---
        if gender == "male":
            base_calories = 2000
        else:
            base_calories = 1800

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
                "Breakfast: Oats with skimmed milk and boiled eggs",
                "Lunch: Brown rice with grilled chicken and vegetables",
                "Dinner: Vegetable salad with light dressing"
            ]
        elif goal == "muscle_gain":
            calories = base_calories + 400
            food_focus = "High protein, complex carbs, healthy fats"
            meals = [
                "Breakfast: Scrambled eggs with whole-grain toast",
                "Lunch: Chicken breast with sweet potatoes",
                "Dinner: Tuna sandwich with fruit smoothie"
            ]
        elif goal == "maintain":
            calories = base_calories
            food_focus = "Balanced protein, carbs, and fiber"
            meals = [
                "Breakfast: Smoothie with oats and banana",
                "Lunch: Jollof rice with fish and salad",
                "Dinner: Boiled yam with vegetables"
            ]
        else:
            calories = base_calories
            food_focus = "General balanced diet"
            meals = [
                "Breakfast: Bread with peanut butter and fruit",
                "Lunch: Rice and beans with vegetables",
                "Dinner: Light soup and fruits"
            ]

        # --- Return structured JSON response ---
        result = {
            "calories": f"{calories} kcal/day",
            "food_focus": food_focus,
            "meal_suggestions": meals
        }

        return jsonify(result)

    except Exception as e:
        return jsonify({"error": str(e)})


if __name__ == '__main__':
    app.run(port=5003, debug=True)
