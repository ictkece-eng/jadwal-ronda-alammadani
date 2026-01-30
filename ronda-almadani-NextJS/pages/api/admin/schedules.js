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

  switch (req.method) {
    case 'GET': {
      // Get all schedules
      const [rows] = await db.execute('SELECT * FROM schedules');
      await db.end();
      return res.status(200).json(rows);
    }
    case 'POST': {
      // Create schedule
      const { date, user_id, description } = req.body;
      if (!date || !user_id) return res.status(400).json({ error: 'Date and user required' });
      await db.execute('INSERT INTO schedules (date, user_id, description) VALUES (?, ?, ?)', [date, user_id, description || null]);
      await db.end();
      return res.status(201).json({ message: 'Schedule created' });
    }
    case 'PUT': {
      // Update schedule
      const { id, date, user_id, description } = req.body;
      if (!id) return res.status(400).json({ error: 'ID required' });
      await db.execute('UPDATE schedules SET date=?, user_id=?, description=? WHERE id=?', [date, user_id, description, id]);
      await db.end();
      return res.status(200).json({ message: 'Schedule updated' });
    }
    case 'DELETE': {
      // Delete schedule
      const { id } = req.body;
      if (!id) return res.status(400).json({ error: 'ID required' });
      await db.execute('DELETE FROM schedules WHERE id=?', [id]);
      await db.end();
      return res.status(200).json({ message: 'Schedule deleted' });
    }
    default:
      await db.end();
      return res.status(405).json({ error: 'Method not allowed' });
  }
}
