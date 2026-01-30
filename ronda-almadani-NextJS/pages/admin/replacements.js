import { useEffect, useState } from 'react';

export default function ReplacementsAdmin() {
  const [replacements, setReplacements] = useState([]);
  const [form, setForm] = useState({ id: '', user_id: '', date: '', reason: '', status: 'pending' });
  const [editing, setEditing] = useState(false);
  const [loading, setLoading] = useState(false);

  const fetchReplacements = async () => {
    setLoading(true);
    const res = await fetch('/api/admin/replacements');
    const data = await res.json();
    setReplacements(data);
    setLoading(false);
  };

  useEffect(() => {
    fetchReplacements();
  }, []);

  const handleChange = e => {
    setForm({ ...form, [e.target.name]: e.target.value });
  };

  const handleSubmit = async e => {
    e.preventDefault();
    setLoading(true);
    if (editing) {
      await fetch('/api/admin/replacements', {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(form),
      });
    } else {
      await fetch('/api/admin/replacements', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(form),
      });
    }
    setForm({ id: '', user_id: '', date: '', reason: '', status: 'pending' });
    setEditing(false);
    fetchReplacements();
  };

  const handleEdit = r => {
    setForm(r);
    setEditing(true);
  };

  const handleDelete = async id => {
    setLoading(true);
    await fetch('/api/admin/replacements', {
      method: 'DELETE',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ id }),
    });
    fetchReplacements();
  };

  return (
    <div style={{ maxWidth: 800, margin: 'auto' }}>
      <h1>Manajemen Replacement</h1>
      <form onSubmit={handleSubmit} style={{ marginBottom: 24 }}>
        <input name="user_id" placeholder="User ID" value={form.user_id} onChange={handleChange} required />{' '}
        <input name="date" type="date" value={form.date} onChange={handleChange} required />{' '}
        <input name="reason" placeholder="Alasan" value={form.reason} onChange={handleChange} required />{' '}
        <select name="status" value={form.status} onChange={handleChange}>
          <option value="pending">Pending</option>
          <option value="approved">Approved</option>
          <option value="rejected">Rejected</option>
        </select>{' '}
        <button type="submit" disabled={loading}>{editing ? 'Update' : 'Tambah'}</button>
        {editing && <button type="button" onClick={() => { setForm({ id: '', user_id: '', date: '', reason: '', status: 'pending' }); setEditing(false); }}>Batal</button>}
      </form>
      {loading ? <p>Loading...</p> : (
        <table border="1" cellPadding="8" style={{ width: '100%' }}>
          <thead>
            <tr>
              <th>User ID</th>
              <th>Tanggal</th>
              <th>Alasan</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            {replacements.map(r => (
              <tr key={r.id}>
                <td>{r.user_id}</td>
                <td>{r.date}</td>
                <td>{r.reason}</td>
                <td>{r.status}</td>
                <td>
                  <button onClick={() => handleEdit(r)}>Edit</button>{' '}
                  <button onClick={() => handleDelete(r.id)}>Hapus</button>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      )}
    </div>
  );
}
