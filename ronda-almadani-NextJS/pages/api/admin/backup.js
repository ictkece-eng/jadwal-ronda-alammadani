import mysql from 'mysql2/promise';

export default async function handler(req, res) {
  const db = await mysql.createConnection({
    host: process.env.DB_HOST,
    user: process.env.DB_USER,
    password: process.env.DB_PASSWORD,
    database: process.env.DB_NAME,
    port: process.env.DB_PORT ? parseInt(process.env.DB_PORT) : 4000,
    ssl: process.env.DB_SSL === 'true' ? { ca: process.env.DB_CA ? Buffer.from(process.env.DB_CA, 'base64').toString('utf-8') : undefined } : undefined,
  });

  if (req.method === 'GET') {
    // Export all users, coordinators, schedules, requests, replacements as backup
    const [users] = await db.execute('SELECT * FROM users');
    const [coordinators] = await db.execute('SELECT * FROM coordinators');
    const [schedules] = await db.execute('SELECT * FROM schedules');
    const [requests] = await db.execute('SELECT * FROM requests');
    const [replacements] = await db.execute('SELECT * FROM replacements');
    await db.end();
    return res.status(200).json({ users, coordinators, schedules, requests, replacements });
  }
  return res.status(405).json({ error: 'Method not allowed' });
}
