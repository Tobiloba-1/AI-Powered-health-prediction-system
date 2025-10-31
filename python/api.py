from flask import Flask, request, jsonify
import joblib
import numpy as np

app = Flask(__name__)

# Load your model
model = joblib.load('models/risk_model_v1.joblib')

@app.route('/predict', methods=['POST'])
def predict():
    data = request.get_json()
    try:
        features = np.array([
    data['age'],
    data['bmi'],
    data['blood_pressure'],
    data['cholesterol'],
    data['glucose'],
    data['gender']
]).reshape(1, -1)

        
        prediction = model.predict_proba(features)[0][1]  # Risk probability
        return jsonify({'risk_probability': round(prediction * 100, 2)})
    
    except Exception as e:
        return jsonify({'error': str(e)})

        # Load the recommendation model
rec_model = joblib.load('models/recommendation_model_v1.joblib')

@app.route('/recommend', methods=['POST'])
def recommend():
    data = request.get_json()
    try:
        features = np.array([
            data['age'],
            data['bmi'],
            data['blood_pressure'],
            data['cholesterol'],
            data['glucose'],
            data['gender'],
            data['risk_score']
        ], dtype=float).reshape(1, -1)

        rec = rec_model.predict(features)[0]
        return jsonify({'recommendation': rec})
    
    except Exception as e:
        return jsonify({'error': str(e)})


if __name__ == '__main__':
    app.run(port=5001, debug=True)
