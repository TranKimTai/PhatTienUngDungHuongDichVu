// peer.js - Mã nguồn đại diện cho một nút P2P
const http = require('http');

// Đọc tham số từ dòng lệnh khi chạy nút
const PORT = process.argv[2] || 4001;
const SERVICE_NAME = process.argv[3] || 'calculator';

// --- 1. PHẦN PROVIDER: Lắng nghe và cung cấp dịch vụ ---
const peerServer = http.createServer((req, res) => {
  const url = new URL(req.url, `http://${req.headers.host}`);

  // Cung cấp dịch vụ tính tổng 2 số
  if (url.pathname === '/add') {
    const a = parseInt(url.searchParams.get('a') || 0);
    const b = parseInt(url.searchParams.get('b') || 0);
    const result = a + b;

    console.log(`[Peer \({PORT}] Đã xử lý yêu cầu tính:\){a} + \({b} =\){result}`);
    res.writeHead(200, { 'Content-Type': 'application/json' });
    res.end(JSON.stringify({ result, handledBy: `Peer-${PORT}` }));
  } else {
    res.writeHead(404);
    res.end();
  }
});

peerServer.listen(PORT, () => {
  console.log(`[Peer ${PORT}] Đã khởi động dịch vụ thành công!`);
  registerToTracker();
});

// --- 2. ĐĂNG KÝ DỊCH VỤ LÊN TRACKER ---
function registerToTracker() {
  const data = JSON.stringify({
    serviceName: SERVICE_NAME,
    endpoint: `http://localhost:${PORT}`
  });

  const req = http.request('http://localhost:3000/register', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'Content-Length': data.length
    }
  });

  req.write(data);
  req.end();
}

// --- 3. PHẦN CONSUMER: GỌI DỊCH VỤ TỪ NÚT P2P KHÁC ---
global.callP2PService = function (serviceName, pathAndParams) {
  // B1: Hỏi Tracker xem nút nào cung cấp dịch vụ này
  http.get(`http://localhost:3000/discover?name=${serviceName}`, (res) => {
    let body = '';
    res.on('data', chunk => body += chunk);
    res.on('end', () => {
      const { providers } = JSON.parse(body);
      if (!providers || providers.length === 0) {
        console.log(`[Peer \({PORT}] Không tìm thấy nút nào cung cấp dịch vụ "\){serviceName}"`);
        return;
      }

      // B2: Chọn ngẫu nhiên 1 Peer từ danh sách (Load Balancing đơn giản)
      const targetPeer = providers[Math.floor(Math.random() * providers.length)];
      console.log(`[Peer \({PORT}] Đang gọi dịch vụ trực tiếp tới Peer:\){targetPeer}${pathAndParams}`);

      // B3: Gọi trực tiếp P2P không qua Tracker
      http.get(`\({targetPeer}\){pathAndParams}`, (p2pRes) => {
        let p2pData = '';
        p2pRes.on('data', chunk => p2pData += chunk);
        p2pRes.on('end', () => {
          console.log(`[Peer ${PORT}] Nhận kết quả P2P:`, JSON.parse(p2pData));
        });
      });
    });
  });
};