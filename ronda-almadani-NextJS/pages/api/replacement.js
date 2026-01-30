import mysql from 'mysql2/promise';

export default async function handler(req, res) {
  if (req.method === 'GET') {
    const connection = await mysql.createConnection({
      host: process.env.DB_HOST,
      port: process.env.DB_PORT,
      user: process.env.DB_USER,
      password: process.env.DB_PASS,
      database: process.env.DB_NAME,
      ssl: process.env.DB_SSL === 'true' ? { ca: Buffer.from(process.env.DB_CA, 'base64').toString('utf-8') } : undefined
    });
    const [rows] = await connection.execute('SELECT * FROM replacement_requests ORDER BY request_date DESC LIMIT 30');
    await connection.end();
    return res.status(200).json(rows);
  }
  if (req.method === 'POST') {
    const { user_id, schedule_id, reason } = req.body;
    if (!user_id || !schedule_id || !reason) return res.status(400).json({ error: 'Data tidak lengkap' });
    const connection = await mysql.createConnection({
      host: process.env.DB_HOST,
      port: process.env.DB_PORT,
      user: process.env.DB_USER,
      password: process.env.DB_PASS,
      database: process.env.DB_NAME,
      ssl: { ca: process.env.DB_SSL_CA_PEM }
    });
    await connection.execute('INSERT INTO replacement_requests (user_id, schedule_id, reason, status, request_date) VALUES (?, ?, ?, ?, NOW())', [user_id, schedule_id, reason, 'pending']);
    await connection.end();
    return res.json({ success: true });
  }
  res.status(405).json({ error: 'Method not allowed' });
}
