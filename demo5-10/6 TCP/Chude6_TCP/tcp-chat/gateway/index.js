const net = require('net');
const JsonLineProtocol = require('../shared/lineProtocol');

// Lưu trữ danh sách client đang kết nối: Map(clientId => clientProtocol)
const clients = new Map();
let clientIdCounter = 1;

// Socket kết nối đến các Service nội bộ
const authSocket = new net.Socket();
const chatSocket = new net.Socket();
let authProtocol, chatProtocol;

// Hàm kết nối Gateway tới các Service (Auth và Chat)
function connectToServices() {
    // Kết nối tới Auth Service
    authSocket.connect(8001, 'auth-service', () => {
        console.log('✅ Gateway đã kết nối với Auth Service');
        authProtocol = new JsonLineProtocol(authSocket);
        
        // Lắng nghe kết quả từ Auth trả về
        authProtocol.on('message', (msg) => handleServiceResponse(msg));
    });
    authSocket.on('error', () => console.log('⏳ Đang đợi Auth Service...'));

    // Kết nối tới Chat Service
    chatSocket.connect(8002, 'chat-service', () => {
        console.log('✅ Gateway đã kết nối với Chat Service');
        chatProtocol = new JsonLineProtocol(chatSocket);
        
        // Lắng nghe kết quả từ Chat trả về
        chatProtocol.on('message', (msg) => handleServiceResponse(msg));
    });
    chatSocket.on('error', () => console.log('⏳ Đang đợi Chat Service...'));
}

// Xử lý tin nhắn từ Service trả về -> Chuyển lại cho Client
function handleServiceResponse(msg) {
    const { _clientId, ...dataToClient } = msg; // Tách _clientId ra
    const clientProto = clients.get(_clientId);
    
    if (clientProto) {
        clientProto.send(dataToClient); // Gửi kết quả về đúng client đó
    }
}

// Tạo Server lắng nghe Client
const server = net.createServer((socket) => {
    const clientId = clientIdCounter++;
    const clientProto = new JsonLineProtocol(socket);
    clients.set(clientId, clientProto);

    console.log(`[+] Client ${clientId} đã kết nối`);

    // Khi client gửi tin nhắn tới Gateway
    clientProto.on('message', (msg) => {
        // Nhúng clientId vào tin nhắn để Service biết là của ai
        const payload = { ...msg, _clientId: clientId };
        
        // Định tuyến (Routing)
        if (msg.service === 'auth' && authProtocol) {
            authProtocol.send(payload);
        } else if (msg.service === 'chat' && chatProtocol) {
            chatProtocol.send(payload);
        } else {
            clientProto.send({ error: 'Service không tồn tại hoặc chưa sẵn sàng' });
        }
    });

    clientProto.on('close', () => {
        console.log(`[-] Client ${clientId} đã ngắt kết nối`);
        clients.delete(clientId);
        // Báo cho Chat Service biết client này đã out để cập nhật phòng chat
        if (chatProtocol) {
             chatProtocol.send({ service: 'chat', action: 'disconnect', _clientId: clientId });
        }
    });

    clientProto.on('error', (err) => console.error(`Lỗi Client ${clientId}:`, err.message));
});

// Bật server Gateway ở cổng 8000
server.listen(8000, () => {
    console.log('🚀 Gateway đang chạy ở cổng 8000');
    // Đợi 2 giây để đảm bảo Auth và Chat container đã kịp khởi động xong thì mới connect
    setTimeout(connectToServices, 2000);
});