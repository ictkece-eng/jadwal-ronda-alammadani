import React from 'react';

export default function JadwalTable({ jadwal }) {
  return (
    <table border="1" cellPadding="8" style={{width:'100%',marginTop:20}}>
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
  );
}
