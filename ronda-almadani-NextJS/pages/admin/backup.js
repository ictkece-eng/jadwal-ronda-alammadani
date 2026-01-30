import { useState } from 'react';

export default function BackupAdmin() {
  const [data, setData] = useState(null);
  const [loading, setLoading] = useState(false);

  const handleBackup = async () => {
    setLoading(true);
    const res = await fetch('/api/admin/backup');
    const json = await res.json();
    setData(json);
    setLoading(false);
  };

  return (
    <div style={{ maxWidth: 900, margin: 'auto' }}>
      <h1>Backup Data</h1>
      <button onClick={handleBackup} disabled={loading}>{loading ? 'Loading...' : 'Download Backup'}</button>
      {data && (
        <pre style={{ marginTop: 24, background: '#f4f4f4', padding: 16, overflowX: 'auto' }}>
          {JSON.stringify(data, null, 2)}
        </pre>
      )}
    </div>
  );
}
