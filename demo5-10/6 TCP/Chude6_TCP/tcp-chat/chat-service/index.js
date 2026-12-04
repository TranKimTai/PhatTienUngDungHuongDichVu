const net = require('net');
const JsonLineProtocol = require('../shared/lineProtocol');

// Lưu trạng thái hệ thống chat trên RAM
const rooms = {}; // VD: { "Phong1": Set([1, 2]), "Phong2": Set([3]) } -> Chứa clientId
const clientSessions = {}; // VD: { 1: { username: "Alice", room: "Phong1" } }

const server = net.createServer((socket) => {
    console.log('[+] Gateway đã kết nối tới Chat Service');
    const protocol = new JsonLineProtocol(socket);

    // Hàm tiện ích: Gửi tin nhắn cho tất cả mọi người trong một phòng
    function broadcastToRoom(roomName, messagePayload) {
        if (!rooms[roomName]) return;
        
        // Duyệt qua tất cả clientId đang có trong phòng
        for (let targetClientId of rooms[roomName]) {
            // Đóng gói gửi lại cho Gateway, Gateway sẽ dựa vào _clientId để trả về đúng người
            protocol.send({
                ...messagePayload,
                _clientId: targetClientId
            });
        }
    }

    protocol.on('message', (msg) => {
        const { action, payload, _clientId } = msg;

        // 1. XỬ LÝ JOIN PHÒNG CHAT
        if (action === 'join') {
            const { username, room } = payload || {};
            if (!username || !room) {
                return protocol.send({ service: 'chat', action: 'join', error: 'Thiếu thông tin join', _clientId });
            }

            // Nếu user đang ở phòng khác thì xóa khỏi phòng cũ trước
            if (clientSessions[_clientId] && clientSessions[_clientId].room) {
                const oldRoom = clientSessions[_clientId].room;
                rooms[oldRoom].delete(_clientId);
            }

            // Đưa user vào phòng mới
            if (!rooms[room]) rooms[room] = new Set();
            rooms[room].add(_clientId);
            clientSessions[_clientId] = { username, room };

            console.log(`[+] ${username} đã join phòng ${room}`);

            // Phản hồi thành công cho người vừa join
            protocol.send({ service: 'chat', action: 'join', success: true, room: room, _clientId });

            // Thông báo (broadcast) cho những người khác trong phòng biết có người mới vào
            broadcastToRoom(room, {
                service: 'chat',
                action: 'notification',
                message: `📢 ${username} đã tham gia phòng chat.`,
                system: true
            });
        } 
        
        // 2. XỬ LÝ GỬI TIN NHẮN
        else if (action === 'message') {
            const session = clientSessions[_clientId];
            if (!session || !session.room) {
                return protocol.send({ service: 'chat', action: 'message', error: 'Bạn chưa vào phòng', _clientId });
            }

            const { content } = payload || {};
            console.log(`[Message] ${session.room} | ${session.username}: ${content}`);

            // Broadcast tin nhắn cho cả phòng
            broadcastToRoom(session.room, {
                service: 'chat',
                action: 'message',
                sender: session.username,
                content: content
            });
        }
        
        // 3. XỬ LÝ NGẮT KẾT NỐI (Gateway báo sang khi Client tắt ứng dụng)
        else if (action === 'disconnect') {
            const session = clientSessions[_clientId];
            if (session) {
                const { username, room } = session;
                if (rooms[room]) {
                    rooms[room].delete(_clientId);
                    // Thông báo cho cả phòng biết có người thoát
                    broadcastToRoom(room, {
                        service: 'chat',
                        action: 'notification',
                        message: `📢 ${username} đã rời phòng.`,
                        system: true
                    });
                }
                delete clientSessions[_clientId];
                console.log(`[-] ${username} đã ngắt kết nối và rời phòng ${room}`);
            }
        }
    });

    protocol.on('close', () => console.log('[-] Gateway đã ngắt kết nối khỏi Chat Service'));
    protocol.on('error', (err) => console.error('Lỗi Chat Service:', err.message));
});

server.listen(8002, () => {
    console.log('🚀 Chat Service đang chạy ở cổng 8002');
});