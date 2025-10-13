// Jalankan dengan: node ws-server.js
import { WebSocketServer } from "ws";

// Jalankan server di port 3030 (harus sama dengan yang di Vue)
const wss = new WebSocketServer({ port: 3030 });

wss.on("connection", (ws) => {
  console.log("Client terhubung ke WebSocket NFC");

  // Contoh kirim data NFC simulasi
  ws.send("NFC123456ABC");

  ws.on("message", (message) => {
    console.log("Pesan dari client:", message);
  });

  ws.on("close", () => {
    console.log("Client terputus");
  });
});

console.log("✅ WebSocket NFC Server berjalan di ws://localhost:3030");
