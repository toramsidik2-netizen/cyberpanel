<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WebSocket Test</title>
</head>
<body>
    <h1>WebSocket Test</h1>
    <script>
const socket = new WebSocket('wss://dp1.cyberpanel.space');

socket.onopen = () => {
  console.log('Connected to WebSocket server');
};

socket.onmessage = (event) => {
  console.log('Received data: ', event.data); // Data yang diterima dari WebSocket
};

socket.onerror = (error) => {
  console.error('WebSocket Error:', error);  // Menangani error koneksi
};

socket.onclose = () => {
  console.log('WebSocket connection closed');
};

    </script>
</body>
</html>
