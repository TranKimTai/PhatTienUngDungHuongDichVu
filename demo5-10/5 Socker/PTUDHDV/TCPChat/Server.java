import java.io.*;
import java.net.*;

public class Server {
    public static void main(String[] args) {

        try {
            // Tạo ServerSocket tại port 5000
            ServerSocket serverSocket = new ServerSocket(5000);

            System.out.println("================================");
            System.out.println("         TCP CHAT SERVER");
            System.out.println("================================");
            System.out.println("Server đang chạy...");
            System.out.println("Đang chờ Client kết nối...");

            // Chờ Client kết nối
            while (true) {
            Socket socket = serverSocket.accept();

            new Thread(() -> {
        // xử lý Client
            }).start();
        }

            System.out.println("Client đã kết nối!");

            // Nhận dữ liệu từ Client
            BufferedReader in = new BufferedReader(
                    new InputStreamReader(socket.getInputStream()));

            // Gửi dữ liệu đến Client
            PrintWriter out = new PrintWriter(
                    socket.getOutputStream(), true);

            // Tạo bàn phím để Server nhập tin nhắn
            BufferedReader keyboard = new BufferedReader(
                    new InputStreamReader(System.in));

            String message;

            // Chat liên tục
            while (true) {

                // Nhận tin nhắn từ Client
                message = in.readLine();

                if (message == null || message.equalsIgnoreCase("bye")) {
                    System.out.println("Client đã ngắt kết nối.");
                    break;
                }

                System.out.println("Client: " + message);

                // Server nhập tin nhắn trả lời
                System.out.print("Server: ");
                message = keyboard.readLine();

                // Gửi tin nhắn cho Client
                out.println(message);

                if (message.equalsIgnoreCase("bye")) {
                    break;
                }
            }

            // Đóng kết nối
            socket.close();
            serverSocket.close();

            System.out.println("Đã đóng kết nối.");

        } catch (IOException e) {
            System.out.println("Lỗi: " + e.getMessage());
        }
    }
}