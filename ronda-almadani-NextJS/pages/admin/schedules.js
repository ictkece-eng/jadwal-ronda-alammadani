import { useEffect, useState } from 'react';

export default function SchedulesAdmin() {
  const [schedules, setSchedules] = useState([]);
  const [form, setForm] = useState({ id: '', date: '', user_id: '', description: '' });
  const [editing, setEditing] = useState(false);
  const [loading, setLoading] = useState(false);

  const fetchSchedules = async () => {
    setLoading(true);
    const res = await fetch('/api/admin/schedules');
    const data = await res.json();
    setSchedules(data);
    setLoading(false);
  };

  useEffect(() => {
    fetchSchedules();
  }, []);

  const handleChange = e => {
    setForm({ ...form, [e.target.name]: e.target.value });
  };

  const handleSubmit = async e => {
    e.preventDefault();
    setLoading(true);
    if (editing) {
      await fetch('/api/admin/schedules', {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(form),
      });
    } else {
      await fetch('/api/admin/schedules', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(form),
      });
    }
    setForm({ id: '', date: '', user_id: '', description: '' });
    setEditing(false);
    fetchSchedules();
  };

  const handleEdit = s => {
    setForm(s);
    setEditing(true);
  };

  const handleDelete = async id => {
    setLoading(true);
    await fetch('/api/admin/schedules', {
      method: 'DELETE',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ id }),
    });
    fetchSchedules();
  };

  return (
    <div style={{ maxWidth: 700, margin: 'auto' }}>
      <h1>Manajemen Jadwal</h1>
      <form onSubmit={handleSubmit} style={{ marginBottom: 24 }}>
        <input name="date" type="date" value={form.date} onChange={handleChange} required />{' '}
        <input name="user_id" placeholder="User ID" value={form.user_id} onChange={handleChange} required />{' '}
        <input name="description" placeholder="Deskripsi" value={form.description} onChange={handleChange} />{' '}
        <button type="submit" disabled={loading}>{editing ? 'Update' : 'Tambah'}</button>
        {editing && <button type="button" onClick={() => { setForm({ id: '', date: '', user_id: '', description: '' }); setEditing(false); }}>Batal</button>}
      </form>
      {loading ? <p>Loading...</p> : (
        <table border="1" cellPadding="8" style={{ width: '100%' }}>
          <thead>
            <tr>
              <th>Tanggal</th>
              <th>User ID</th>
              <th>Deskripsi</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            {schedules.map(s => (
              <tr key={s.id}>
                <td>{s.date}</td>
                <td>{s.user_id}</td>
                <td>{s.description}</td>
                <td>
                  <button onClick={() => handleEdit(s)}>Edit</button>{' '}
                  <button onClick={() => handleDelete(s.id)}>Hapus</button>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      )}
    </div>
  );
}
