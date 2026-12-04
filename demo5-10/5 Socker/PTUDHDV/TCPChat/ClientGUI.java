import javax.swing.*;
import java.awt.*;
import java.io.*;
import java.net.*;

public class ClientGUI extends JFrame {

    private JTextArea chatArea;
    private JTextField messageField;
    private JButton sendButton;
    private JButton disconnectButton;

    private Socket socket;
    private BufferedReader in;
    private PrintWriter out;

    private final String SERVER_IP = "172.246.2.180";
    private final int SERVER_PORT = 5000;

    public ClientGUI() {

        setTitle("TCP Chat - Client");
        setSize(600, 500);
        setDefaultCloseOperation(JFrame.EXIT_ON_CLOSE);
        setLocationRelativeTo(null);

        // Khung chat
        chatArea = new JTextArea();
        chatArea.setEditable(false);
        chatArea.setFont(new Font("Arial", Font.PLAIN, 16));

        JScrollPane scrollPane = new JScrollPane(chatArea);

        // Ô nhập
        messageField = new JTextField();
        messageField.setFont(
                new Font("Arial", Font.PLAIN, 16));

        // Nút gửi
        sendButton = new JButton("Gửi");

        // Nút ngắt kết nối
        disconnectButton = new JButton("Ngắt kết nối");

        JPanel bottomPanel =
                new JPanel(new BorderLayout());

        bottomPanel.add(
                messageField,
                BorderLayout.CENTER);

        JPanel buttonPanel = new JPanel();

        buttonPanel.add(sendButton);
        buttonPanel.add(disconnectButton);

        bottomPanel.add(
                buttonPanel,
                BorderLayout.EAST);

        add(scrollPane, BorderLayout.CENTER);
        add(bottomPanel, BorderLayout.SOUTH);

        setVisible(true);

        // Kết nối Server
        new Thread(() -> connectToServer()).start();

        // Nút gửi
        sendButton.addActionListener(
                e -> sendMessage());

        // Enter để gửi
        messageField.addActionListener(
                e -> sendMessage());

        // Ngắt kết nối
        disconnectButton.addActionListener(
                e -> disconnect());
    }

    // =========================
    // KẾT NỐI SERVER
    // =========================
    private void connectToServer() {

        try {

            addMessage("Đang kết nối Server...");

            socket = new Socket(
                    SERVER_IP,
                    SERVER_PORT);

            in = new BufferedReader(
                    new InputStreamReader(
                            socket.getInputStream()));

            out = new PrintWriter(
                    socket.getOutputStream(),
                    true);

            addMessage(
                    "Đã kết nối đến Server!");

            addMessage(
                    "Server IP: " + SERVER_IP);

            addMessage(
                    "Server Port: " + SERVER_PORT);

            // Thread nhận dữ liệu
            Thread receiveThread =
                    new Thread(() -> receiveMessages());

            receiveThread.start();

            // Gửi lời chào
            sendMessageAutomatically(
                    "Xin chào Server!");

        } catch (IOException e) {

            addMessage(
                    "Không thể kết nối Server.");

            addMessage(
                    "Lỗi: " + e.getMessage());
        }
    }

    // =========================
    // NHẬN TIN NHẮN
    // =========================
    private void receiveMessages() {

        try {

            String message;

            while ((message = in.readLine()) != null) {

                addMessage(
                        "Server: " + message);
            }

        } catch (IOException e) {

            addMessage(
                    "Kết nối với Server đã đóng.");
        }
    }

    // =========================
    // GỬI TIN NHẮN
    // =========================
    private void sendMessage() {

        String message =
                messageField.getText().trim();

        if (message.isEmpty()) {
            return;
        }

        if (out == null) {

            addMessage(
                    "Chưa kết nối Server.");

            return;
        }

        out.println(message);

        addMessage(
                "Bạn: " + message);

        messageField.setText("");
    }

    // Gửi tự động
    private void sendMessageAutomatically(
            String message) {

        if (out != null) {

            out.println(message);
        }
    }

    // =========================
    // NGẮT KẾT NỐI
    // =========================
    private void disconnect() {

        try {

            if (socket != null &&
                    !socket.isClosed()) {

                socket.close();
            }

            addMessage(
                    "Đã ngắt kết nối với Server.");

        } catch (IOException e) {

            addMessage(
                    "Lỗi khi ngắt kết nối.");
        }
    }

    // =========================
    // HIỂN THỊ
    // =========================
    private void addMessage(
            String message) {

        SwingUtilities.invokeLater(() -> {

            chatArea.append(
                    message + "\n");
        });
    }

    // =========================
    // MAIN
    // =========================
    public static void main(String[] args) {

        SwingUtilities.invokeLater(() -> {

            new ClientGUI();
        });
    }
}