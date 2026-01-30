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
      // Get all replacements
      const [rows] = await db.execute('SELECT * FROM replacements');
      await db.end();
      return res.status(200).json(rows);
    }
    case 'POST': {
      // Create replacement
      const { user_id, date, reason, status } = req.body;
      if (!user_id || !date || !reason) return res.status(400).json({ error: 'All fields required' });
      await db.execute('INSERT INTO replacements (user_id, date, reason, status) VALUES (?, ?, ?, ?)', [user_id, date, reason, status || 'pending']);
      await db.end();
      return res.status(201).json({ message: 'Replacement created' });
    }
    case 'PUT': {
      // Update replacement (including approval)
      const { id, user_id, date, reason, status } = req.body;
      if (!id) return res.status(400).json({ error: 'ID required' });
      await db.execute('UPDATE replacements SET user_id=?, date=?, reason=?, status=? WHERE id=?', [user_id, date, reason, status, id]);
      await db.end();
      return res.status(200).json({ message: 'Replacement updated' });
    }
    case 'DELETE': {
      // Delete replacement
      const { id } = req.body;
      if (!id) return res.status(400).json({ error: 'ID required' });
      await db.execute('DELETE FROM replacements WHERE id=?', [id]);
      await db.end();
      return res.status(200).json({ message: 'Replacement deleted' });
    }
    default:
      await db.end();
      return res.status(405).json({ error: 'Method not allowed' });
  }
}
