import { useEffect, useState } from 'react';

export default function UsersAdmin() {
  const [users, setUsers] = useState([]);
  const [form, setForm] = useState({ id: '', name: '', email: '', password: '', role: 'user' });
  const [editing, setEditing] = useState(false);
  const [loading, setLoading] = useState(false);

  const fetchUsers = async () => {
    setLoading(true);
    const res = await fetch('/api/admin/users');
    const data = await res.json();
    setUsers(data);
    setLoading(false);
  };

  useEffect(() => {
    fetchUsers();
  }, []);

  const handleChange = e => {
    setForm({ ...form, [e.target.name]: e.target.value });
  };

  const handleSubmit = async e => {
    e.preventDefault();
    setLoading(true);
    if (editing) {
      await fetch('/api/admin/users', {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(form),
      });
    } else {
      await fetch('/api/admin/users', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(form),
      });
    }
    setForm({ id: '', name: '', email: '', password: '', role: 'user' });
    setEditing(false);
    fetchUsers();
  };

  const handleEdit = u => {
    setForm({ ...u, password: '' });
    setEditing(true);
  };

  const handleDelete = async id => {
    setLoading(true);
    await fetch('/api/admin/users', {
      method: 'DELETE',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ id }),
    });
    fetchUsers();
  };

  return (
    <div style={{ maxWidth: 700, margin: 'auto' }}>
      <h1>Manajemen User</h1>
      <form onSubmit={handleSubmit} style={{ marginBottom: 24 }}>
        <input name="name" placeholder="Nama" value={form.name} onChange={handleChange} required />{' '}
        <input name="email" placeholder="Email" value={form.email} onChange={handleChange} required />{' '}
        <input name="password" placeholder="Password" value={form.password} onChange={handleChange} type="password" />{' '}
        <select name="role" value={form.role} onChange={handleChange}>
          <option value="user">User</option>
          <option value="admin">Admin</option>
          <option value="coordinator">Koordinator</option>
        </select>{' '}
        <button type="submit" disabled={loading}>{editing ? 'Update' : 'Tambah'}</button>
        {editing && <button type="button" onClick={() => { setForm({ id: '', name: '', email: '', password: '', role: 'user' }); setEditing(false); }}>Batal</button>}
      </form>
      {loading ? <p>Loading...</p> : (
        <table border="1" cellPadding="8" style={{ width: '100%' }}>
          <thead>
            <tr>
              <th>Nama</th>
              <th>Email</th>
              <th>Role</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            {users.map(u => (
              <tr key={u.id}>
                <td>{u.name}</td>
                <td>{u.email}</td>
                <td>{u.role}</td>
                <td>
                  <button onClick={() => handleEdit(u)}>Edit</button>{' '}
                  <button onClick={() => handleDelete(u.id)}>Hapus</button>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      )}
    </div>
  );
}
