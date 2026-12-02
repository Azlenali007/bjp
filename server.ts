import express from 'express';
import { createProxyMiddleware } from 'http-proxy-middleware';
import { spawn } from 'child_process';
import path from 'path';
import fs from 'fs';

const app = express();
const PORT = 3000;
const PHP_PORT = 8001;

// Ensure storage directories exist
const storageDirs = [
  path.join(__dirname, 'storage/uploads'),
  path.join(__dirname, 'storage/generated'),
  path.join(__dirname, 'storage/logs')
];
storageDirs.forEach(dir => {
  if (!fs.existsSync(dir)) {
    fs.mkdirSync(dir, { recursive: true });
  }
});

// Start PHP built-in server
console.log(`Starting PHP built-in server on port ${PHP_PORT}...`);
const phpServer = spawn('/usr/bin/php8.2', ['-S', `127.0.0.1:${PHP_PORT}`, '-t', __dirname]);

phpServer.stdout.on('data', (data) => {
  console.log(`[PHP Server] ${data}`);
});

phpServer.stderr.on('data', (data) => {
  console.error(`[PHP Server Error] ${data}`);
});

phpServer.on('close', (code) => {
  console.log(`PHP server process exited with code ${code}`);
});

// Proxy all requests to PHP built-in server
app.use('/', createProxyMiddleware({
  target: `http://127.0.0.1:${PHP_PORT}`,
  changeOrigin: true,
  ws: true
}));

app.listen(PORT, '0.0.0.0', () => {
  console.log(`Node Express wrapper running on http://0.0.0.0:${PORT}, proxying to PHP server on port ${PHP_PORT}`);
});
