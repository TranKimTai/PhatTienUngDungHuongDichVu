import javax.swing.*;
import java.awt.*;
import java.io.*;
import java.net.*;
import java.util.*;
import java.util.concurrent.atomic.AtomicInteger;

public class ServerGUI extends JFrame {

    // ==============================
    // GIAO DIỆN
    // ==============================

    private JTextArea chatArea;
    private JTextField messageField;
    private JButton sendButton;

    // ==============================
    // TCP SERVER
    // ==============================

    private ServerSocket serverSocket;

    // Danh sách Client đang kết nối
    private final Set<ClientHandler> clients =
            Collections.synchronizedSet(new HashSet<>());

    // Đánh số Client
    private final AtomicInteger clientCounter =
            new AtomicInteger(0);

    // Port Server
    private static final int PORT = 5000;


    // ==============================
    // CONSTRUCTOR
    // ==============================

    public ServerGUI() {

        setTitle("TCP Chat - Server");
        setSize(750, 600);

        setDefaultCloseOperation(
                JFrame.EXIT_ON_CLOSE
        );

        setLocationRelativeTo(null);


        // ==============================
        // KHUNG CHAT
        // ==============================

        chatArea = new JTextArea();

        chatArea.setEditable(false);

        chatArea.setFont(
                new Font(
                        "Consolas",
                        Font.PLAIN,
                        16
                )
        );

        JScrollPane scrollPane =
                new JScrollPane(chatArea);


        // ==============================
        // Ô NHẬP TIN NHẮN
        // ==============================

        messageField = new JTextField();

        messageField.setFont(
                new Font(
                        "Arial",
                        Font.PLAIN,
                        16
                )
        );


        // ==============================
        // NÚT GỬI
        // ==============================

        sendButton = new JButton("Gửi");

        sendButton.setFont(
                new Font(
                        "Arial",
                        Font.BOLD,
                        14
                )
        );


        JPanel bottomPanel =
                new JPanel(new BorderLayout());

        bottomPanel.add(
                messageField,
                BorderLayout.CENTER
        );

        bottomPanel.add(
                sendButton,
                BorderLayout.EAST
        );


        add(
                scrollPane,
                BorderLayout.CENTER
        );

        add(
                bottomPanel,
                BorderLayout.SOUTH
        );


        setVisible(true);


        // ==============================
        // CHẠY SERVER
        // ==============================

        new Thread(() -> startServer()).start();


        // ==============================
        // SỰ KIỆN NÚT GỬI
        // ==============================

        sendButton.addActionListener(
                e -> sendMessageToAll()
        );


        // Nhấn Enter để gửi
        messageField.addActionListener(
                e -> sendMessageToAll()
        );
    }


    // =========================================================
    // KHỞI ĐỘNG SERVER
    // =========================================================

    private void startServer() {

        try {

            serverSocket =
                    new ServerSocket(PORT);


            // Lấy IP của Server
            String serverIP =
                    InetAddress
                            .getLocalHost()
                            .getHostAddress();


            // ==============================
            // THÔNG TIN SERVER
            // ==============================

            addMessage(
                    "=============================================="
            );

            addMessage(
                    "              TCP CHAT SERVER"
            );

            addMessage(
                    "=============================================="
            );

            addMessage(
                    "Server đang chạy..."
            );

            addMessage(
                    "IP   : " + serverIP
            );

            addMessage(
                    "Port : " + PORT
            );

            addMessage(
                    "Đang chờ Client kết nối..."
            );

            addMessage(
                    "=============================================="
            );


            // =================================================
            // CHỜ NHIỀU CLIENT
            // =================================================

            while (true) {

                Socket socket =
                        serverSocket.accept();


                // Tạo Thread riêng cho Client
                ClientHandler client =
                        new ClientHandler(socket);


                // Thêm Client vào danh sách
                clients.add(client);


                // Chạy Thread
                client.start();
            }


        } catch (IOException e) {

            addMessage(
                    "Lỗi Server: "
                            + e.getMessage()
            );
        }
    }


    // =========================================================
    // CLASS XỬ LÝ CLIENT
    // =========================================================

    private class ClientHandler extends Thread {

        private Socket socket;

        private BufferedReader in;

        private PrintWriter out;

        private int clientID;

        private String clientIP;

        private int clientPort;


        // ==============================
        // CONSTRUCTOR
        // ==============================

        public ClientHandler(Socket socket) {

            this.socket = socket;


            // Tạo số thứ tự Client
            clientID =
                    clientCounter.incrementAndGet();


            // Lấy IP Client
            clientIP =
                    socket
                            .getInetAddress()
                            .getHostAddress();


            // Lấy Port Client
            clientPort =
                    socket.getPort();
        }


        // ==============================
        // THREAD CHẠY
        // ==============================

        @Override
        public void run() {

            try {

                // ==============================
                // INPUT
                // ==============================

                in =
                        new BufferedReader(
                                new InputStreamReader(
                                        socket.getInputStream()
                                )
                        );


                // ==============================
                // OUTPUT
                // ==============================

                out =
                        new PrintWriter(
                                socket.getOutputStream(),
                                true
                        );


                // ==============================
                // HIỂN THỊ CLIENT KẾT NỐI
                // ==============================

                addMessage("");

                addMessage(
                        "----------------------------------------------"
                );

                addMessage(
                        "CLIENT #" + clientID
                                + " ĐÃ KẾT NỐI"
                );

                addMessage(
                        "IP   : " + clientIP
                );

                addMessage(
                        "Port : " + clientPort
                );

                addMessage(
                        "Số Client đang kết nối: "
                                + clients.size()
                );

                addMessage(
                        "----------------------------------------------"
                );


                // ==============================
                // GỬI LỜI CHÀO
                // ==============================

                out.println(
                        "Chào Client #" + clientID + "!"
                );


                // ==============================
                // NHẬN DỮ LIỆU
                // ==============================

                String message;


                while (
                        (message = in.readLine())
                                != null
                ) {

                    // Nếu Client gửi bye
                    if (
                            message.equalsIgnoreCase(
                                    "bye"
                            )
                    ) {

                        addMessage(
                                "Client #" + clientID
                                        + " gửi: bye"
                        );

                        break;
                    }


                    // ==============================
                    // HIỂN THỊ THÔNG TIN
                    // ==============================

                    addMessage(
                            "Client #" + clientID
                                    + " | IP: "
                                    + clientIP
                                    + " | Port: "
                                    + clientPort
                    );

                    addMessage(
                            "Tin nhắn: "
                                    + message
                    );


                    // ==============================
                    // GỬI CHO CÁC CLIENT KHÁC
                    // ==============================

                    broadcast(
                            "Client #"
                                    + clientID
                                    + ": "
                                    + message,
                            this
                    );
                }


            } catch (IOException e) {

                addMessage(
                        "Client #"
                                + clientID
                                + " bị mất kết nối."
                );


            } finally {

                // ==============================
                // XÓA CLIENT
                // ==============================

                clients.remove(this);


                addMessage("");

                addMessage(
                        "----------------------------------------------"
                );

                addMessage(
                        "CLIENT #" + clientID
                                + " ĐÃ NGẮT KẾT NỐI"
                );

                addMessage(
                        "IP   : " + clientIP
                );

                addMessage(
                        "Port : " + clientPort
                );

                addMessage(
                        "Số Client đang kết nối: "
                                + clients.size()
                );

                addMessage(
                        "----------------------------------------------"
                );


                // ==============================
                // ĐÓNG SOCKET
                // ==============================

                try {

                    socket.close();

                } catch (IOException e) {

                    e.printStackTrace();
                }
            }
        }
    }


    // =========================================================
    // GỬI TIN NHẮN CHO CÁC CLIENT
    // =========================================================

    private void broadcast(
            String message,
            ClientHandler sender
    ) {

        synchronized (clients) {

            for (
                    ClientHandler client
                    : clients
            ) {

                // Không gửi lại cho người gửi
                if (client != sender) {

                    if (client.out != null) {

                        client.out.println(
                                message
                        );
                    }
                }
            }
        }
    }


    // =========================================================
    // SERVER GỬI TIN NHẮN
    // =========================================================

    private void sendMessageToAll() {

        String message =
                messageField
                        .getText()
                        .trim();


        if (message.isEmpty()) {

            return;
        }


        // Hiển thị trên Server
        addMessage(
                "Server: "
                        + message
        );


        // Gửi đến tất cả Client
        synchronized (clients) {

            for (
                    ClientHandler client
                    : clients
            ) {

                if (client.out != null) {

                    client.out.println(
                            "Server: "
                                    + message
                    );
                }
            }
        }


        // Xóa ô nhập
        messageField.setText("");
    }


    // =========================================================
    // HIỂN THỊ MESSAGE
    // =========================================================

    private void addMessage(
            String message
    ) {

        SwingUtilities.invokeLater(() -> {

            chatArea.append(
                    message + "\n"
            );


            // Tự động cuộn xuống cuối
            chatArea.setCaretPosition(
                    chatArea
                            .getDocument()
                            .getLength()
            );
        });
    }


    // =========================================================
    // MAIN
    // =========================================================

    public static void main(
            String[] args
    ) {

        SwingUtilities.invokeLater(() -> {

            new ServerGUI();

        });
    }
}