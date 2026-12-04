const EventEmitter = require('events');

class JsonLineProtocol extends EventEmitter {
    constructor(socket) {
        super();
        this.socket = socket;
        this.buffer = '';

        // Lắng nghe dữ liệu thô từ TCP socket
        this.socket.on('data', (data) => {
            this.buffer += data.toString();
            this.processBuffer();
        });

        // Chuyển tiếp các event cơ bản của socket
        this.socket.on('close', () => this.emit('close'));
        this.socket.on('error', (err) => this.emit('error', err));
    }

    // Xử lý bộ đệm, tách từng dòng tin nhắn
    processBuffer() {
        let newlineIndex;
        // Lặp chừng nào còn tìm thấy ký tự '\n' trong chuỗi
        while ((newlineIndex = this.buffer.indexOf('\n')) !== -1) {
            // Lấy ra phần thông điệp trước dấu '\n'
            const line = this.buffer.slice(0, newlineIndex);
            // Giữ lại phần còn lại trong buffer
            this.buffer = this.buffer.slice(newlineIndex + 1);
            
            if (line.trim()) {
                try {
                    const message = JSON.parse(line);
                    this.emit('message', message); // Phát event 'message' kèm data đã parse
                } catch (err) {
                    console.error('Lỗi parse JSON:', err.message, 'Dữ liệu gốc:', line);
                }
            }
        }
    }

    // Hàm tiện ích để đóng gói JSON và gửi đi, tự động thêm '\n'
    send(messageObj) {
        if (!this.socket.destroyed) {
            const data = JSON.stringify(messageObj) + '\n';
            this.socket.write(data);
        }
    }
}

module.exports = JsonLineProtocol;