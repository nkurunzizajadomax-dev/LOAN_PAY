import sys
import json
import joblib
import pandas as pd
import mysql.connector
from datetime import datetime

# ============================
# Load model artifacts
# ============================
model = joblib.load("model/model.pkl")
scaler = joblib.load("model/scaler.pkl")
label_encoders = joblib.load("model/label_encoders.pkl")
feature_names = joblib.load("model/feature_names.pkl")

# ============================
# Read CSV filename from args
# ============================
if len(sys.argv) < 2:
    print(json.dumps({"error": "Please provide a CSV filename"}))
    sys.exit(1)

csv_file = sys.argv[1]

try:
    df = pd.read_csv(csv_file)
except Exception as e:
    print(json.dumps({"error": f"Cannot read CSV: {e}"}))
    sys.exit(1)

# ============================
# Encode categorical features
# ============================
for col in label_encoders:
    if col in df.columns:
        df[col] = label_encoders[col].transform(df[col])

# Ensure correct column order
df = df[feature_names]

# Scale numeric features
df_scaled = scaler.transform(df)

# Make predictions
pred_classes = model.predict(df_scaled)
pred_probs = model.predict_proba(df_scaled)

# Prepare results
results = []
for i, row in df.iterrows():
    approval_prob = round(pred_probs[i][1]*100, 2)
    rejection_prob = round(pred_probs[i][0]*100, 2)
    prediction_text = "APPROVED ✅" if pred_classes[i]==1 else "REJECTED ❌"

    results.append({
        "annual_income": row['annual_income'],
        "debt_to_income_ratio": row['debt_to_income_ratio'],
        "credit_score": row['credit_score'],
        "loan_amount": row['loan_amount'],
        "interest_rate": row['interest_rate'],
        "gender": row['gender'],
        "marital_status": row['marital_status'],
        "education_level": row['education_level'],
        "employment_status": row['employment_status'],
        "loan_purpose": row['loan_purpose'],
        "grade_subgrade": row['grade_subgrade'],
        "prediction": prediction_text,
        "approval_probability": approval_prob,
        "rejection_probability": rejection_prob
    })

# ============================
# Save to CSV
# ============================
output_csv = csv_file.replace(".csv", "_predictions.csv")
pd.DataFrame(results).to_csv(output_csv, index=False)
print(json.dumps({"success": f"Predictions saved to {output_csv}"}))

# ============================
# Optional: Save to MySQL DB
# ============================
try:
    conn = mysql.connector.connect(
        host="localhost",
        user="root",
        password="",
        database="loan_applications"
    )
    cursor = conn.cursor()
    for r in results:
        cursor.execute("""
            INSERT INTO predictions 
            (annual_income, debt_to_income_ratio, credit_score, loan_amount, interest_rate, gender, marital_status, education_level, employment_status, loan_purpose, grade_subgrade, prediction, approval_probability, rejection_probability, created_at)
            VALUES (%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,NOW())
        """, (
            r['annual_income'], r['debt_to_income_ratio'], r['credit_score'], r['loan_amount'], r['interest_rate'],
            r['gender'], r['marital_status'], r['education_level'], r['employment_status'], r['loan_purpose'],
            r['grade_subgrade'], r['prediction'], r['approval_probability'], r['rejection_probability']
        ))
    conn.commit()
    cursor.close()
    conn.close()
    print(json.dumps({"success": "All predictions inserted into database"}))
except Exception as e:
    print(json.dumps({"error": f"Database error: {e}"}))
