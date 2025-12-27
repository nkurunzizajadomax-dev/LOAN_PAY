import sys
import json
import joblib
import pandas as pd

# Load model artifacts
model = joblib.load("model/model.pkl")
scaler = joblib.load("model/scaler.pkl")
label_encoders = joblib.load("model/label_encoders.pkl")
feature_names = joblib.load("model/feature_names.pkl")

# Read input JSON from stdin
input_json = sys.stdin.read().strip()
data = json.loads(input_json)

# Extract name if present
name = data.get("name", "Unknown")

# Create DataFrame with features only
df = pd.DataFrame([data])

# Remove 'name' column if exists
if 'name' in df.columns:
    df = df.drop(columns=['name'])

# Encode categorical features safely
for col in label_encoders:
    le = label_encoders[col]
    df[col] = df[col].apply(lambda x: x if x in le.classes_ else le.classes_[0])
    df[col] = le.transform(df[col])

# Ensure correct order
df = df[feature_names]

# Scale features
df_scaled = scaler.transform(df)

# Predict
prediction = int(model.predict(df_scaled)[0])  # 1=approved, 0=rejected
probabilities = model.predict_proba(df_scaled)[0]  # [rejection_prob, approval_prob]

# Output JSON
output = {
    "name": name,
    "prediction": prediction,
    "approval_probability": round(float(probabilities[1]) * 100, 2),
    "rejection_probability": round(float(probabilities[0]) * 100, 2)
}

sys.stdout.write(json.dumps(output))
sys.stdout.flush()
