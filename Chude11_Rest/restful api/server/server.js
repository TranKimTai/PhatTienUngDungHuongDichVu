
const express = require("express");
const cors = require("cors");
const db = require("./db");
const productsRouter = require("./src/controller/products");
const app = express();
const path = require("path");

app.use(cors());
app.use(express.json());
app.use("/", productsRouter);
app.use(
    express.static(
        path.join(__dirname, "../client/dist")
    )
);

// Khởi động server
async function start() {
    try {
        await db.query("SELECT 1");
        console.log("Database connected");

        app.listen(1202, () => {
            console.log(`Đang chạy`);
        });
    } catch (error) {
        console.error("Database connection failed:", error.message);
    }
}
start();
