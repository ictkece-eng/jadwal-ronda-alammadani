import mysql from 'mysql2/promise';
import bcrypt from 'bcryptjs';

export default async function handler(req, res) {
  if (req.method === 'POST' && req.body && req.body.action === 'register') {
    // Register user
    const { username, password, name, role } = req.body;
    if (!username || !password) return res.status(400).json({ error: 'Username dan password wajib diisi' });
    const connection = await mysql.createConnection({
      host: process.env.DB_HOST,
      port: process.env.DB_PORT,
      user: process.env.DB_USER,
      password: process.env.DB_PASS,
      database: process.env.DB_NAME,
      ssl: process.env.DB_SSL === 'true' ? { ca: Buffer.from(process.env.DB_CA, 'base64').toString('utf-8') } : undefined
    });
    const [exist] = await connection.execute('SELECT id FROM users WHERE username=?', [username]);
    if (exist.length > 0) return res.status(400).json({ error: 'Username sudah terdaftar' });
    const hash = await bcrypt.hash(password, 10);
    await connection.execute('INSERT INTO users (username, password, name, role) VALUES (?, ?, ?, ?)', [username, hash, name || '', role || 'user']);
    await connection.end();
    return res.json({ success: true });
  }
  if (req.method === 'POST' && req.body && req.body.username && req.body.password) {
    // Login user
    const { username, password } = req.body;
    const connection = await mysql.createConnection({
      host: process.env.DB_HOST,
      port: process.env.DB_PORT,
      user: process.env.DB_USER,
      password: process.env.DB_PASS,
      database: process.env.DB_NAME,
      ssl: process.env.DB_SSL === 'true' ? { ca: Buffer.from(process.env.DB_CA, 'base64').toString('utf-8') } : undefined
    });
    const [rows] = await connection.execute('SELECT * FROM users WHERE username=?', [username]);
    await connection.end();
    if (rows.length === 0) return res.json({ success: false, error: 'User tidak ditemukan' });
    const user = rows[0];
    const valid = await bcrypt.compare(password, user.password);
    if (!valid) return res.json({ success: false, error: 'Password salah' });
    // Untuk demo: return data user (di production pakai JWT/session)
    return res.json({ success: true, user: { id: user.id, name: user.name, role: user.role } });
  }
  res.status(405).json({ error: 'Method not allowed' });
}
