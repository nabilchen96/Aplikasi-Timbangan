from flask import Flask, jsonify
from flask_cors import CORS  # tambahkan
import serial

app = Flask(__name__)
CORS(app)  # izinkan semua origin mengakses API

@app.route('/berat')
def get_berat():
    try:
        ser = serial.Serial('COM1', 9600, timeout=1)  # Ganti sesuai port
        berat = ser.readline().decode().strip()
        ser.close()

        # Ambil hanya angka
        berat = ''.join(filter(str.isdigit, berat))
        if not berat:
            berat = "0"

        return jsonify({'berat': berat})
    except Exception:
        return jsonify({'berat': "0"})

if __name__ == '__main__':
    app.run(host='127.0.0.1', port=5000)
