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
      // Get all coordinators
      const [rows] = await db.execute('SELECT * FROM coordinators');
      await db.end();
      return res.status(200).json(rows);
    }
    case 'POST': {
      // Create coordinator
      const { name, email, phone } = req.body;
      if (!name || !email) return res.status(400).json({ error: 'Name and email required' });
      await db.execute('INSERT INTO coordinators (name, email, phone) VALUES (?, ?, ?)', [name, email, phone || null]);
      await db.end();
      return res.status(201).json({ message: 'Coordinator created' });
    }
    case 'PUT': {
      // Update coordinator
      const { id, name, email, phone } = req.body;
      if (!id) return res.status(400).json({ error: 'ID required' });
      await db.execute('UPDATE coordinators SET name=?, email=?, phone=? WHERE id=?', [name, email, phone, id]);
      await db.end();
      return res.status(200).json({ message: 'Coordinator updated' });
    }
    case 'DELETE': {
      // Delete coordinator
      const { id } = req.body;
      if (!id) return res.status(400).json({ error: 'ID required' });
      await db.execute('DELETE FROM coordinators WHERE id=?', [id]);
      await db.end();
      return res.status(200).json({ message: 'Coordinator deleted' });
    }
    default:
      await db.end();
      return res.status(405).json({ error: 'Method not allowed' });
  }
}
