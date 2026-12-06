
from flask import Flask, request, jsonify
from pathlib import Path
import os
import cv2
import numpy as np

from tensorflow.keras.applications import MobileNetV2
from tensorflow.keras.applications.mobilenet_v2 import preprocess_input

app = Flask(__name__)

# Limit each request to 50 MB
app.config["MAX_CONTENT_LENGTH"] = 50 * 1024 * 1024

IMAGE_SIZE = (224, 224)
MAX_CANDIDATES = 20

print("Loading CampusFind AI model...")

model = MobileNetV2(
    weights="imagenet",
    include_top=False,
    pooling="avg",
    input_shape=(224, 224, 3),
)

print("CampusFind AI model loaded successfully.")


def extract_features_from_bytes(image_bytes):
    """Extract normalized visual features from uploaded image bytes."""
    image_array = np.frombuffer(image_bytes, dtype=np.uint8)

    image = cv2.imdecode(image_array, cv2.IMREAD_COLOR)

    if image is None:
        raise ValueError("The uploaded image cannot be decoded.")

    image = cv2.cvtColor(image, cv2.COLOR_BGR2RGB)
    image = cv2.resize(image, IMAGE_SIZE)

    image = np.asarray(image, dtype=np.float32)
    image = np.expand_dims(image, axis=0)
    image = preprocess_input(image)

    features = model.predict(image, verbose=0)[0]

    # L2 normalization
    features = features / (np.linalg.norm(features) + 1e-10)

    return features


@app.route("/health", methods=["GET"])
def health():
    return jsonify({
        "status": "ok",
        "service": "CampusFind AI Image Matching",
        "model": "MobileNetV2",
    }), 200


@app.route("/match", methods=["POST"])
def match_images():
    # Read the uploaded lost-item image
    lost_file = request.files.get("lost_image")

    if lost_file is None or not lost_file.filename:
        return jsonify({
            "error": "Please upload a lost_image file."
        }), 400

    # Read multiple candidate found-item images
    found_files = [
        file
        for file in request.files.getlist("found_images")
        if file and file.filename
    ]

    if not found_files:
        return jsonify({
            "error": "Please upload at least one found_images file."
        }), 400

    if len(found_files) > MAX_CANDIDATES:
        return jsonify({
            "error": f"A maximum of {MAX_CANDIDATES} candidate images is allowed."
        }), 400

    found_ids = request.form.getlist("found_ids")

    try:
        lost_bytes = lost_file.read()

        if not lost_bytes:
            return jsonify({"error": "The lost-item image is empty."}), 400

        lost_features = extract_features_from_bytes(lost_bytes)

        results = []

        for index, found_file in enumerate(found_files):
            found_bytes = found_file.read()

            if not found_bytes:
                results.append({
                    "id": (
                        found_ids[index]
                        if index < len(found_ids)
                        else str(index + 1)
                    ),
                    "filename": found_file.filename,
                    "error": "The uploaded image is empty.",
                })
                continue

            try:
                found_features = extract_features_from_bytes(found_bytes)

                similarity = float(
                    np.dot(lost_features, found_features)
                )

                # Clamp floating-point rounding to valid cosine bounds
                similarity = max(-1.0, min(1.0, similarity))

                results.append({
                    "id": (
                        found_ids[index]
                        if index < len(found_ids)
                        else str(index + 1)
                    ),
                    "filename": found_file.filename,
                    "similarity": round(similarity, 4),
                    "similarity_percent": round(
                        max(0.0, similarity) * 100, 2
                    ),
                })

            except ValueError as error:
                results.append({
                    "id": (
                        found_ids[index]
                        if index < len(found_ids)
                        else str(index + 1)
                    ),
                    "filename": found_file.filename,
                    "error": str(error),
                })

        # Highest visual similarity first
        results.sort(
            key=lambda item: item.get("similarity", -2),
            reverse=True,
        )

        return jsonify({
            "success": True,
            "model": "MobileNetV2",
            "candidate_count": len(found_files),
            "results": results,
            "note": (
                "Similarity is a visual similarity score, "
                "not a probability of ownership."
            ),
        }), 200

    except ValueError as error:
        return jsonify({
            "success": False,
            "error": str(error),
        }), 400

    except Exception:
        app.logger.exception("Image matching failed.")

        return jsonify({
            "success": False,
            "error": "Image matching failed. Check the AI service logs."
        }), 500


if __name__ == "__main__":
    app.run(
        host="0.0.0.0",
        port=int(os.environ.get("PORT", 5001)),
        debug=False,
    )
