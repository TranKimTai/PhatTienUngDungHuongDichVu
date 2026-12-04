const express = require("express");
const db = require("../../db");
const router = express.Router();

// GET
router.get("/api/products", async (req, res) => {
    const [rows] = await db.execute(
        "SELECT * FROM products"
    );
    res.status(200).json(rows);
});


// POST
router.post("/api/products", async (req, res) => {
    const { name, price, stock } = req.body;

    if (
        typeof name !== "string" ||
        !name.trim() ||
        !Number.isInteger(price) ||
        price < 0 ||
        !Number.isInteger(stock) ||
        stock < 0
    ) {
        return res.status(400).json({
            message: "sản phẩm không hợp lệ"
        });
    }

    const [result] = await db.execute(
        `INSERT INTO products (name, price, stock)
     VALUES (?, ?, ?)`,
        [name.trim(), price, stock]
    );

    res.status(201).json({
        id: result.insertId,
        name: name.trim(),
        price,
        stock
    });
});

// PUT
router.put("/api/products/:id", async (req, res) => {
    const { name, price, stock } = req.body;

    if (
        typeof name !== "string" ||
        !name.trim() ||
        !Number.isInteger(price) ||
        price < 0 ||
        !Number.isInteger(stock) ||
        stock < 0
    ) {
        return res.status(400).json({
            message: "sản phẩm không hợp lệ"
        });
    }

    const [result] = await db.execute(
        `UPDATE products
     SET name = ?, price = ?, stock = ?
     WHERE id = ?`,
        [name.trim(), price, stock, req.params.id]
    );

    if (result.affectedRows === 0) {
        return res.status(404).json({
            message: "không có sản phẩm"
        });
    }

    res.status(200).json({
        id: Number(req.params.id),
        name: name.trim(),
        price,
        stock
    });
});

// PATCH
// router.patch("/api/products/:id", async (req, res) => {
//     const fields = Object.keys(req.body || {});
//     const allowed = ["name", "price", "stock"];

//     if (
//         fields.length === 0 ||
//         fields.some(field => !allowed.includes(field))
//     ) {
//         return res.status(400).json({
//             message: "Invalid fields"
//         });
//     }

//     const [rows] = await db.execute(
//         "SELECT * FROM products WHERE id = ?",
//         [req.params.id]
//     );

//     if (rows.length === 0) {
//         return res.status(404).json({
//             message: "không có sản phẩm"
//         });
//     }

//     const product = { ...rows[0], ...req.body };

//     if (
//         typeof product.name !== "string" ||
//         !product.name.trim() ||
//         !Number.isInteger(product.price) ||
//         product.price < 0 ||
//         !Number.isInteger(product.stock) ||
//         product.stock < 0
//     ) {
//         return res.status(400).json({
//             message: "sản phẩm không hợp lệ"
//         });
//     }

//     await db.execute(
//         `UPDATE products
//      SET name = ?, price = ?, stock = ?
//      WHERE id = ?`,
//         [
//             product.name.trim(),
//             product.price,
//             product.stock,
//             req.params.id
//         ]
//     );

//     res.status(200).json({
//         ...product,
//         name: product.name.trim()
//     });
// });

// DELETE
router.delete("/api/products/:id", async (req, res) => {
    const [result] = await db.execute(
        "DELETE FROM products WHERE id = ?",
        [req.params.id]
    );

    if (result.affectedRows === 0) {
        return res.status(404).json({
            message: "không có sản phẩm"
        });
    }

    res.status(204).send();
});

module.exports = router;