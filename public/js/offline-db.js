// Penyimpanan lokal IndexedDB untuk mode offline sementara Posyandu Melati IVA
const MelatiOffline = (() => {
  const DB_NAME = 'posyandu_melati_iva_offline';
  const DB_VERSION = 1;

  function openDb() {
    return new Promise((resolve, reject) => {
      const req = indexedDB.open(DB_NAME, DB_VERSION);
      req.onupgradeneeded = (e) => {
        const db = e.target.result;
        if (!db.objectStoreNames.contains('queue')) {
          db.createObjectStore('queue', { keyPath: 'sync_id' });
        }
        if (!db.objectStoreNames.contains('master')) {
          db.createObjectStore('master', { keyPath: 'key' });
        }
      };
      req.onsuccess = () => resolve(req.result);
      req.onerror = () => reject(req.error);
    });
  }

  function uuid() {
    if (crypto && crypto.randomUUID) return crypto.randomUUID();
    return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, (c) => {
      const r = (Math.random() * 16) | 0;
      const v = c === 'x' ? r : (r & 0x3) | 0x8;
      return v.toString(16);
    });
  }

  async function saveMaster(data) {
    const db = await openDb();
    return new Promise((resolve, reject) => {
      const tx = db.transaction('master', 'readwrite');
      tx.objectStore('master').put({ key: 'snapshot', data, saved_at: new Date().toISOString() });
      tx.oncomplete = () => resolve(true);
      tx.onerror = () => reject(tx.error);
    });
  }

  async function getMaster() {
    const db = await openDb();
    return new Promise((resolve, reject) => {
      const tx = db.transaction('master', 'readonly');
      const req = tx.objectStore('master').get('snapshot');
      req.onsuccess = () => resolve(req.result || null);
      req.onerror = () => reject(req.error);
    });
  }

  async function enqueue(item) {
    const db = await openDb();
    const record = {
      sync_id: item.sync_id || uuid(),
      local_id: 'loc-' + Date.now(),
      tipe: item.tipe || 'kunjungan',
      payload: item.payload,
      status: 'pending',
      message: '',
      perangkat_id: localStorage.getItem('melati_device_id') || (() => {
        const id = 'DEV-' + Math.random().toString(36).slice(2, 8).toUpperCase();
        localStorage.setItem('melati_device_id', id);
        return id;
      })(),
      created_at: new Date().toISOString(),
    };
    return new Promise((resolve, reject) => {
      const tx = db.transaction('queue', 'readwrite');
      tx.objectStore('queue').put(record);
      tx.oncomplete = () => resolve(record);
      tx.onerror = () => reject(tx.error);
    });
  }

  async function listQueue() {
    const db = await openDb();
    return new Promise((resolve, reject) => {
      const tx = db.transaction('queue', 'readonly');
      const req = tx.objectStore('queue').getAll();
      req.onsuccess = () => resolve((req.result || []).sort((a, b) => (b.created_at || '').localeCompare(a.created_at || '')));
      req.onerror = () => reject(req.error);
    });
  }

  async function updateQueueItem(record) {
    const db = await openDb();
    return new Promise((resolve, reject) => {
      const tx = db.transaction('queue', 'readwrite');
      tx.objectStore('queue').put(record);
      tx.oncomplete = () => resolve(true);
      tx.onerror = () => reject(tx.error);
    });
  }

  async function removeQueueItem(syncId) {
    const db = await openDb();
    return new Promise((resolve, reject) => {
      const tx = db.transaction('queue', 'readwrite');
      tx.objectStore('queue').delete(syncId);
      tx.oncomplete = () => resolve(true);
      tx.onerror = () => reject(tx.error);
    });
  }

  async function refreshMasterFromServer() {
    const res = await fetch('/api/sync/master', { credentials: 'same-origin' });
    if (!res.ok) throw new Error('Gagal mengunduh data peserta');
    const json = await res.json();
    await saveMaster(json);
    return json;
  }

  async function syncQueueToServer(csrfToken) {
    const items = (await listQueue()).filter((i) => i.status === 'pending' || i.status === 'failed');
    if (!items.length) return { synced: 0, failed: 0, total: 0 };

    const res = await fetch('/api/sync/push', {
      method: 'POST',
      credentials: 'same-origin',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfToken || '',
        'Accept': 'application/json',
      },
      body: JSON.stringify({ items }),
    });
    if (!res.ok) throw new Error('Gagal terhubung ke server sinkronisasi');

    const json = await res.json();
    let synced = 0;
    let failed = 0;
    for (const r of json.results || []) {
      const found = items.find((i) => i.sync_id === r.sync_id);
      if (!found) continue;
      found.status = r.status;
      found.message = r.duplicate_prevented ? 'Tersimpan (duplikasi dicegah)' : (r.message || 'Tersinkron ke server');
      found.server_id = r.server_id || null;
      await updateQueueItem(found);
      if (r.status === 'synced') synced++; else failed++;
    }
    return { synced, failed, total: items.length };
  }

  return { saveMaster, getMaster, enqueue, listQueue, removeQueueItem, refreshMasterFromServer, syncQueueToServer };
})();
