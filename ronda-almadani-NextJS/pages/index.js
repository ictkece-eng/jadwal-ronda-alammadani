import Head from 'next/head';
import { useEffect, useState } from 'react';

export default function Home() {
  const [jadwal, setJadwal] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');

  useEffect(() => {
    fetch('/api/jadwal')
      .then(res => res.json())
      .then(data => {
        setJadwal(data);
        setLoading(false);
      })
      .catch(err => {
        setError('Gagal mengambil data jadwal.');
        setLoading(false);
      });
  }, []);

  return (
    <div>
      <Head>
        <title>Jadwal Ronda</title>
      </Head>
      <h1>Jadwal Ronda</h1>
      {loading && <p>Loading...</p>}
      {error && <p style={{color:'red'}}>{error}</p>}
      <table border="1" cellPadding="8">
        <thead>
          <tr>
            <th>Tanggal</th>
            <th>Nama</th>
            <th>Role</th>
          </tr>
        </thead>
        <tbody>
          {jadwal.map((row, idx) => (
            <tr key={idx}>
              <td>{row.schedule_date}</td>
              <td>{row.name}</td>
              <td>{row.role}</td>
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  );
}
