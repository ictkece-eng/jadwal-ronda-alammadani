import { useEffect, useState } from 'react';

export default function CoordinatorsAdmin() {
  const [coordinators, setCoordinators] = useState([]);
  const [form, setForm] = useState({ id: '', name: '', email: '', phone: '' });
  const [editing, setEditing] = useState(false);
  const [loading, setLoading] = useState(false);

  const fetchCoordinators = async () => {
    setLoading(true);
    const res = await fetch('/api/admin/coordinators');
    const data = await res.json();
    setCoordinators(data);
    setLoading(false);
  };

  useEffect(() => {
    fetchCoordinators();
  }, []);

  const handleChange = e => {
    setForm({ ...form, [e.target.name]: e.target.value });
  };

  const handleSubmit = async e => {
    e.preventDefault();
    setLoading(true);
    if (editing) {
      await fetch('/api/admin/coordinators', {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(form),
      });
    } else {
      await fetch('/api/admin/coordinators', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(form),
      });
    }
    setForm({ id: '', name: '', email: '', phone: '' });
    setEditing(false);
    fetchCoordinators();
  };

  const handleEdit = c => {
    setForm(c);
    setEditing(true);
  };

  const handleDelete = async id => {
    setLoading(true);
    await fetch('/api/admin/coordinators', {
      method: 'DELETE',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ id }),
    });
    fetchCoordinators();
  };

  return (
    <div style={{ maxWidth: 600, margin: 'auto' }}>
      <h1>Manajemen Koordinator</h1>
      <form onSubmit={handleSubmit} style={{ marginBottom: 24 }}>
        <input name="name" placeholder="Nama" value={form.name} onChange={handleChange} required />{' '}
        <input name="email" placeholder="Email" value={form.email} onChange={handleChange} required />{' '}
        <input name="phone" placeholder="Telepon" value={form.phone} onChange={handleChange} />{' '}
        <button type="submit" disabled={loading}>{editing ? 'Update' : 'Tambah'}</button>
        {editing && <button type="button" onClick={() => { setForm({ id: '', name: '', email: '', phone: '' }); setEditing(false); }}>Batal</button>}
      </form>
      {loading ? <p>Loading...</p> : (
        <table border="1" cellPadding="8" style={{ width: '100%' }}>
          <thead>
            <tr>
              <th>Nama</th>
              <th>Email</th>
              <th>Telepon</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            {coordinators.map(c => (
              <tr key={c.id}>
                <td>{c.name}</td>
                <td>{c.email}</td>
                <td>{c.phone}</td>
                <td>
                  <button onClick={() => handleEdit(c)}>Edit</button>{' '}
                  <button onClick={() => handleDelete(c.id)}>Hapus</button>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      )}
    </div>
  );
}
