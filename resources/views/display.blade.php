<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Antrian Rumah Sakit</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: system-ui, sans-serif;
            background: linear-gradient(135deg, #1e3a8a, #3b82f6);
            min-height: 100vh;
            color: #fff;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 24px;
        }
        h1 { font-size: 2rem; margin-bottom: 8px; text-align: center; }
        .subtitle { opacity: .8; margin-bottom: 32px; }

        .current-card {
            background: #fff;
            color: #1e3a8a;
            border-radius: 24px;
            padding: 40px 80px;
            text-align: center;
            box-shadow: 0 20px 40px rgba(0,0,0,.3);
            margin-bottom: 32px;
        }
        .current-card p { font-size: 1rem; text-transform: uppercase; letter-spacing: 2px; }
        .current-number {
            font-size: 8rem;
            font-weight: 800;
            line-height: 1;
            animation: pulse 1.5s infinite;
        }
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50%      { transform: scale(1.05); }
        }

        .waiting-box {
            background: rgba(255,255,255,.15);
            border-radius: 16px;
            padding: 24px;
            width: 100%;
            max-width: 720px;
        }
        .waiting-box h2 { margin-bottom: 16px; font-size: 1.2rem; }
        .waiting-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(80px, 1fr));
            gap: 12px;
        }
        .waiting-item {
            background: #fff;
            color: #1e3a8a;
            border-radius: 12px;
            padding: 16px 0;
            text-align: center;
            font-size: 1.5rem;
            font-weight: 700;
        }
        .empty { opacity: .6; }

        @media (max-width: 600px) {
            .current-number { font-size: 5rem; }
            .current-card { padding: 24px 32px; }
        }
    </style>
</head>
<body>
    <h1>🏥 Antrian Rumah Sakit</h1>
    <p class="subtitle">Silakan menunggu nomor Anda dipanggil</p>

    <div class="current-card">
        <p>Nomor Dipanggil</p>
        <div class="current-number" id="current">-</div>
    </div>

    <div class="waiting-box">
        <h2>Daftar Antrian Menunggu</h2>
        <div class="waiting-list" id="waiting"></div>
    </div>

    <script>
        async function updateQueue() {
            try {
                const res = await fetch('/api/status');
                const data = await res.json();

                document.getElementById('current').textContent = data.current;

                const waitingEl = document.getElementById('waiting');
                if (data.waiting.length === 0) {
                    waitingEl.innerHTML = '<p class="empty">Tidak ada antrian.</p>';
                } else {
                    waitingEl.innerHTML = data.waiting
                        .map(n => `<div class="waiting-item">${n}</div>`)
                        .join('');
                }
            } catch (e) {
                console.error('Gagal update:', e);
            }
        }

        document.getElementById('current').textContent = data.current;  // → "A004"
// waiting items juga otomatis: "A005", "A006", ...

        updateQueue();
        setInterval(updateQueue, 3000); // polling tiap 3 detik
    </script>
</body>
</html>