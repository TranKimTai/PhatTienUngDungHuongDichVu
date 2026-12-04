const net = require('net');
const JsonLineProtocol = require('../shared/lineProtocol');

// Mock Database: Lưu dữ liệu tài khoản trên RAM
const users = {}; // Định dạng: { "username": "password" }

// Hàm tạo token giả lập
function generateToken(username) {
    // Chuyển chuỗi thành base64 để nhìn cho giống một token thật
    return Buffer.from(`${username}-${Date.now()}`).toString('base64');
}

// Tạo server TCP lắng nghe các kết nối từ Gateway
const server = net.createServer((socket) => {
    console.log('[+] Gateway đã kết nối tới Auth Service');
    const protocol = new JsonLineProtocol(socket);

    protocol.on('message', (msg) => {
        // Lấy thông tin Gateway gửi sang (bao gồm _clientId để sau này Gateway biết trả về cho ai)
        const { action, payload, _clientId } = msg;
        
        // Tạo khung gói tin phản hồi mặc định
        let response = { service: 'auth', action, _clientId };

        if (action === 'register') {
            const { username, password } = payload || {};
            if (!username || !password) {
                response.error = 'Thiếu username hoặc password';
            } else if (users[username]) {
                response.error = 'Tài khoản đã tồn tại';
            } else {
                // Lưu vào "Database"
                users[username] = password;
                response.success = true;
                response.message = 'Đăng ký thành công';
                console.log(`Đã đăng ký tài khoản mới: ${username}`);
            }
        } 
        else if (action === 'login') {
            const { username, password } = payload || {};
            if (users[username] && users[username] === password) {
                // Đăng nhập đúng -> Cấp token
                const token = generateToken(username);
                response.success = true;
                response.token = token;
                response.username = username;
                console.log(`Tài khoản đăng nhập thành công: ${username}`);
            } else {
                response.error = 'Sai username hoặc password';
            }
        } 
        else {
            response.error = 'Action không hợp lệ cho Auth Service';
        }

        // Gửi kết quả xử lý quay ngược lại Gateway
        protocol.send(response);
    });

    protocol.on('close', () => console.log('[-] Gateway đã ngắt kết nối khỏi Auth Service'));
    protocol.on('error', (err) => console.error('Lỗi Auth Service:', err.message));
});

server.listen(8001, () => {
    console.log('🚀 Auth Service đang chạy ở cổng 8001');
});