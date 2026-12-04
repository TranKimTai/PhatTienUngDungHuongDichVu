import socket
import json
import time
import random
from datetime import datetime

UDP_IP = "udp-server"
UDP_PORT = 5005
BUFFER_SIZE = 1024

sock = socket.socket(socket.AF_INET, socket.SOCK_DGRAM)

# Chờ Server khởi động và phân giải tên miền Docker
print("[*] Đang kết nối tới mạng Docker nội bộ...")
time.sleep(4)

sensor_id = "SENSOR-FACTORY-01"
print(f"[*] Khởi động Thiết bị Cảm biến IoT [{sensor_id}]...\n")

packet_id = 1

while True:
    temperature = round(random.uniform(30.0, 95.0), 2)
    humidity = round(random.uniform(40.0, 85.0), 2)
    status = "OVERHEAT" if temperature > 80.0 else "OPERATIONAL"

    sensor_data = {
        "packet_id": packet_id,
        "sensor_id": sensor_id,
        "temperature": temperature,
        "humidity": humidity,
        "status": status,
        "timestamp": datetime.now().strftime("%H:%M:%S")
    }

    json_payload = json.dumps(sensor_data)

    # Thử gửi gói tin UDP với cơ chế bắt lỗi DNS
    try:
        sock.sendto(json_payload.encode('utf-8'), (UDP_IP, UDP_PORT))
        print(f"[*] [Gửi Gói #{packet_id}] -> Temp: {temperature}°C | Humidity: {humidity}%")

        sock.settimeout(3.0)
        data, addr = sock.recvfrom(BUFFER_SIZE)
        ack_response = json.loads(data.decode('utf-8'))
        print(f"[+] [Server ACK] Status: {ack_response.get('status')} | {ack_response.get('message')}\n")
    except socket.gaierror:
        print("[-] [DNS Error] Đang chờ Docker phân giải tên miền 'udp-server'...\n")
    except socket.timeout:
        print("[-] [Timeout] Không nhận được ACK từ Server.\n")

    packet_id += 1
    time.sleep(2.5)