// tracker.js - Máy chủ quản lý danh sách các nút và dịch vụ
const http = require('http');

// Lưu danh sách các dịch vụ: { serviceName: [ "http://ip:port", ... ] }
const registry = {};

const server = http.createServer((req, res) => {
  const url = new URL(req.url, `http://${req.headers.host}`);

  // 1. Đăng ký dịch vụ mới từ các Peer
  if (req.method === 'POST' && url.pathname === '/register') {
    let body = '';
    req.on('data', chunk => body += chunk);
    req.on('end', () => {
      const { serviceName, endpoint } = JSON.parse(body);
      if (!registry[serviceName]) registry[serviceName] = [];
      if (!registry[serviceName].includes(endpoint)) {
        registry[serviceName].push(endpoint);
      }
      console.log(`[Tracker] Đã đăng ký dịch vụ "\({serviceName}" tại\){endpoint}`);
      res.writeHead(200, { 'Content-Type': 'application/json' });
      res.end(JSON.stringify({ status: 'Success' }));
    });
  }
  // 2. Tra cứu địa chỉ dịch vụ
  else if (req.method === 'GET' && url.pathname === '/discover') {
    const serviceName = url.searchParams.get('name');
    const providers = registry[serviceName] || [];
    res.writeHead(200, { 'Content-Type': 'application/json' });
    res.end(JSON.stringify({ serviceName, providers }));
  } 
  else {
    res.writeHead(404);
    res.end();
  }
});

server.listen(3000, () => {
  console.log('=== Tracker Server đang chạy tại port 3000 ===');
});