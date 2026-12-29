from flask import Flask, request, jsonify
from ultralytics import YOLO
from PIL import Image
import io
import base64
import os

app = Flask(__name__)

# Load model best.pt sekali saja saat server dinyalakan
MODEL_PATH = os.path.join(os.path.dirname(os.path.abspath(__file__)), "best.pt")
model = YOLO(MODEL_PATH)

LABEL_MAP = {
    "damaged_apple": "Apel Busuk",
}

@app.route("/predict", methods=["POST"])
def predict():
    if "image" not in request.files:
        return jsonify({"error": "Tidak ada file gambar yang dikirim"}), 400

    file = request.files["image"]
    image = Image.open(file.stream).convert("RGB")

    try:
        conf_threshold = float(request.form.get("conf", 0.45))
    except (TypeError, ValueError):
        conf_threshold = 0.45
    conf_threshold = max(0.1, min(0.95, conf_threshold))

    # Jalankan deteksi YOLOv8
    results = model.predict(image, conf=conf_threshold)
    result = results[0]

    # Ubah nama kelas pada result agar bounding box memakai label Bahasa Indonesia
    result.names = {
        k: LABEL_MAP.get(v, v) for k, v in result.names.items()
    }

    # Ambil daftar objek yang terdeteksi
    detections = []
    for box in result.boxes:
        cls_id = int(box.cls[0])
        conf = float(box.conf[0])
        label = result.names.get(cls_id, str(cls_id))
        detections.append({
            "label": label,
            "confidence": round(conf * 100, 1)
        })

    # Ambil gambar hasil deteksi (dengan kotak bounding box) & ubah ke Base64
    res_plotted = result.plot()[:, :, ::-1]  # BGR ke RGB
    pil_img = Image.fromarray(res_plotted)
    buffer = io.BytesIO()
    pil_img.save(buffer, format="JPEG")
    img_base64 = base64.b64encode(buffer.getvalue()).decode("utf-8")

    return jsonify({
        "status": "success",
        "total": len(detections),
        "detections": detections,
        "image_base64": f"data:image/jpeg;base64,{img_base64}"
    })

if __name__ == "__main__":
    app.run(host="127.0.0.1", port=5000, debug=True)