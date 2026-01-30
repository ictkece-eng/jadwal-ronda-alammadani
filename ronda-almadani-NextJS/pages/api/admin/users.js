import mysql from 'mysql2/promise';

export default async function handler(req, res) {
  if (req.method === 'GET') {
    const connection = await mysql.createConnection({
      host: process.env.DB_HOST,
      port: process.env.DB_PORT,
      user: process.env.DB_USER,
      password: process.env.DB_PASS,
      database: process.env.DB_NAME,
      ssl: { ca: process.env.DB_SSL_CA_PEM }
    });
    const [rows] = await connection.execute('SELECT id, name, username, role FROM users ORDER BY id ASC');
    await connection.end();
    return res.status(200).json(rows);
  }
  res.status(405).json({ error: 'Method not allowed' });
}
