const net = require('net');
const readline = require('readline');
const JsonLineProtocol = require('../shared/lineProtocol');

const rl = readline.createInterface({
    input: process.stdin,
    output: process.stdout
});

const socket = new net.Socket();
let protocol;
let currentUser = null;
let currentRoom = null;

// Đoạn code MỚI: Xử lý linh hoạt cả IP LAN và Link Public
rl.question('Nhập địa chỉ máy chủ[Enter để chạy máy cá nhân]: ', (input) => {
    let host = '127.0.0.1';
    let port = 8000; // Mặc định cổng 8000 cho LAN
    
    const address = input.trim();
    if (address) {
        // Nếu link có chứa dấu ':'thì tách Port riêng ra
        if (address.includes(':')) {
            const parts = address.split(':');
            host = parts[0];
            port = parseInt(parts[1], 10);
        } else {
            host = address; // Nếu chỉ nhập IP LAN thì giữ nguyên
        }
    }

    // Kết nối bằng host và port vừa lấy được
    socket.connect(port, host, () => {
        console.log('=================================');
        console.log(`🚀 Đã kết nối tới Hệ Thống Chat tại ${host}:${port}!`);
        console.log('=================================');
        console.log('Các lệnh sử dụng ở bên dưới:');
        console.log('1. Đăng ký thì gõ như này:/register username password');
        console.log('2. Đăng nhập gõ tương tự:/login username password');
        console.log('3. Tham gia phòng chat gõ tương tự:/join room_name');
        console.log('4. Chat: Cứ gõ nội dung và Enter');
        console.log('=================================\n');
        
        protocol = new JsonLineProtocol(socket);
        rl.prompt();

        protocol.on('message', (msg) => {
            if (msg.service === 'auth') {
                if (msg.action === 'register') {
                    if (msg.success) console.log('\n✅ ' + msg.message);
                    else console.log('\n❌ Lỗi: ' + msg.error);
                } else if (msg.action === 'login') {
                    if (msg.success) {
                        console.log(`\n✅ Đăng nhập thành công! Chào mừng [${msg.username}]`);
                        currentUser = msg.username;
                    } else {
                        console.log('\n❌ Lỗi: ' + msg.error);
                    }
                }
            } 
            else if (msg.service === 'chat') {
                if (msg.action === 'join') {
                    if (msg.success) {
                        console.log(`\n✅ Đã vào phòng chat: [${msg.room}]`);
                        currentRoom = msg.room;
                    } else {
                        console.log('\n❌ Lỗi: ' + msg.error);
                    }
                } else if (msg.action === 'notification') {
                    console.log(`\n${msg.message}`);
                } else if (msg.action === 'message') {
                    if (msg.sender !== currentUser) {
                        console.log(`\n[${msg.sender}]: ${msg.content}`);
                    }
                }
            }
            rl.prompt();
        });
    });
});

socket.on('error', (err) => {
    console.log('\n❌ Không thể kết nối. Kiểm tra lại địa chỉ hoặc xem đường hầm đã sập chưa.');
    process.exit(1);
});

rl.on('line', (line) => {
    const input = line.trim();
    if (!input) return rl.prompt();

    if (input.startsWith('/register ')) {
        const parts = input.split(' ');
        if (parts.length === 3) protocol.send({ service: 'auth', action: 'register', payload: { username: parts[1], password: parts[2] } });
        else console.log('Cú pháp: /register <username> <password>');
    } else if (input.startsWith('/login ')) {
        const parts = input.split(' ');
        if (parts.length === 3) protocol.send({ service: 'auth', action: 'login', payload: { username: parts[1], password: parts[2] } });
        else console.log('Cú pháp: /login <username> <password>');
    } else if (input.startsWith('/join ')) {
        if (!currentUser) return console.log('Đăng nhập trước!');
        const room = input.split(' ')[1];
        if (room) protocol.send({ service: 'chat', action: 'join', payload: { username: currentUser, room: room } });
        else console.log('Cú pháp: /join <room_name>');
    } else {
        if (!currentRoom) console.log('Vào phòng chat trước!');
        else protocol.send({ service: 'chat', action: 'message', payload: { content: input } });
    }
});