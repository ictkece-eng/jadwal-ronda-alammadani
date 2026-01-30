import mysql from 'mysql2/promise';

export default async function handler(req, res) {
  try {
    const connection = await mysql.createConnection({
      host: process.env.DB_HOST,
      port: process.env.DB_PORT,
      user: process.env.DB_USER,
      password: process.env.DB_PASS,
      database: process.env.DB_NAME,
      ssl: process.env.DB_SSL === 'true' ? { ca: Buffer.from(process.env.DB_CA, 'base64').toString('utf-8') } : undefined
    });
    // Contoh query, sesuaikan dengan struktur tabel kamu
    const [rows] = await connection.execute(`
      SELECT s.schedule_date, u.name, u.role
      FROM schedules s
      JOIN users u ON s.user_id = u.id
      ORDER BY s.schedule_date ASC
      LIMIT 30
    `);
    await connection.end();
    res.status(200).json(rows);
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
}
