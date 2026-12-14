<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TelekontakAPI Docs ({{ strtoupper($version) }})</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { display: flex; flex-direction: column; height: 100vh; font-family: sans-serif; }
        .top-bar {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 16px;
            background: #111827;
            color: #fff;
            border-bottom: 1px solid #1f2937;
        }
        select {
            padding: 6px 10px;
            border-radius: 6px;
            border: 1px solid #374151;
            background: #1f2937;
            color: #fff;
            font-size: 14px;
            cursor: pointer;
        }
        iframe { flex: 1; width: 100%; border: 0; }
    </style>
</head>
<body>
    <div class="top-bar">
        <strong>TelekontakAPI</strong>
        <label for="api-version">Sürüm:</label>
        <select id="api-version" onchange="window.location.href='/docs?v=' + this.value">
            <option value="v1" {{ $version === 'v1' ? 'selected' : '' }}>v1</option>
            <option value="v2" {{ $version === 'v2' ? 'selected' : '' }}>v2</option>
        </select>
    </div>
    <iframe src="/docs/api"></iframe>
</body>
</html>