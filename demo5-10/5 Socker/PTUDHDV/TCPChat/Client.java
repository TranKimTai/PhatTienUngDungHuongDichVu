import java.io.*;
import java.net.*;

public class Client {
    public static void main(String[] args) {

        try {
            // Kết nối đến Server
            Socket socket = new Socket("72.246.2.180", 5000);

            System.out.println("================================");
            System.out.println("         TCP CHAT CLIENT");
            System.out.println("================================");
            System.out.println("Đã kết nối đến Server!");

            // Nhận dữ liệu từ Server
            BufferedReader in = new BufferedReader(
                    new InputStreamReader(socket.getInputStream()));

            // Gửi dữ liệu đến Server
            PrintWriter out = new PrintWriter(
                    socket.getOutputStream(), true);

            // Bàn phím của Client
            BufferedReader keyboard = new BufferedReader(
                    new InputStreamReader(System.in));

            String message;

            // Chat liên tục
            while (true) {

                // Client nhập tin nhắn
                System.out.print("Bạn: ");
                message = keyboard.readLine();

                // Gửi tin nhắn đến Server
                out.println(message);

                if (message.equalsIgnoreCase("bye")) {
                    break;
                }

                // Nhận phản hồi từ Server
                message = in.readLine();

                if (message == null) {
                    break;
                }

                System.out.println("Server: " + message);

                if (message.equalsIgnoreCase("bye")) {
                    break;
                }
            }

            // Đóng kết nối
            socket.close();

            System.out.println("Đã ngắt kết nối.");

        } catch (IOException e) {
            System.out.println("Lỗi: " + e.getMessage());
        }
    }
}