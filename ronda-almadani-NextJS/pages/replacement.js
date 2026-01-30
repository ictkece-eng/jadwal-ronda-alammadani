import { useEffect, useState } from 'react';

export default function Replacement() {
  const [data, setData] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');

  useEffect(() => {
    fetch('/api/replacement')
      .then(res => res.json())
      .then(data => {
        setData(data);
        setLoading(false);
      })
      .catch(() => {
        setError('Gagal mengambil data request pengganti');
        setLoading(false);
      });
  }, []);

  return (
    <div style={{maxWidth:700,margin:'40px auto'}}>
      <h2>Request Pengganti Ronda</h2>
      {loading && <p>Loading...</p>}
      {error && <p style={{color:'red'}}>{error}</p>}
      <table border="1" cellPadding="8" style={{width:'100%'}}>
        <thead>
          <tr>
            <th>ID</th>
            <th>User</th>
            <th>Schedule</th>
            <th>Reason</th>
            <th>Status</th>
            <th>Tanggal Request</th>
          </tr>
        </thead>
        <tbody>
          {data.map((r, idx) => (
            <tr key={idx}>
              <td>{r.id}</td>
              <td>{r.user_id}</td>
              <td>{r.schedule_id}</td>
              <td>{r.reason}</td>
              <td>{r.status}</td>
              <td>{r.request_date}</td>
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  );
}
