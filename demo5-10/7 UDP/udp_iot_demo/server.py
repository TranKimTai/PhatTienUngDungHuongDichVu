import socket
import json
from datetime import datetime

UDP_IP = "0.0.0.0"
UDP_PORT = 5005
BUFFER_SIZE = 1024

sock = socket.socket(socket.AF_INET, socket.SOCK_DGRAM)
sock.bind((UDP_IP, UDP_PORT))

print("=" * 65)
print("     HỆ THỐNG GIÁM SÁT CẢM BIẾN IOT REAL-TIME (UDP SERVER)")
print("=" * 65)
print(f"[*] Server đang lắng nghe dữ liệu sensor tại cổng {UDP_PORT}...\n")

while True:
    data, addr = sock.recvfrom(BUFFER_SIZE)
    
    try:
        payload = json.loads(data.decode('utf-8'))
        
        sensor_id = payload.get("sensor_id", "UNKNOWN")
        temp = payload.get("temperature", 0.0)
        humidity = payload.get("humidity", 0.0)
        status = payload.get("status", "NORMAL")
        timestamp = payload.get("timestamp", datetime.now().strftime("%H:%M:%S"))

        if temp > 80.0:
            alert_str = "🔥 [CRITICAL WARNING] Nhiệt độ vượt ngưỡng an toàn!"
        elif temp > 60.0:
            alert_str = "⚠️ [WARNING] Nhiệt độ tăng cao!"
        else:
            alert_str = "✅ [OK] Trạng thái bình thường"

        # Gom toàn bộ thông tin vào một chuỗi duy nhất để in ra một lần, tránh bị đan xen dòng
        log_output = (
            f"\n[RX-PACKET] [{timestamp}] Từ Sensor: {sensor_id} ({addr[0]}:{addr[1]})\n"
            f" ┣ 🌡️  Nhiệt độ : {temp:.1f}°C\n"
            f" ┣ 💧  Độ ẩm    : {humidity:.1f}%\n"
            f" ┣ ⚙️   Trạng thái: {status}\n"
            f" ┗ 📢  Cảnh báo  : {alert_str}\n"
            f"-----------------------------------------------------------------"
        )
        print(log_output)

        response = {
            "status": "ACK",
            "message": "Đã nhận dữ liệu telemetry thành công",
            "server_time": datetime.now().strftime("%H:%M:%S")
        }
        sock.sendto(json.dumps(response).encode('utf-8'), addr)

    except json.JSONDecodeError:
        print(f"[-] Nhận gói tin không đúng định dạng từ {addr}")