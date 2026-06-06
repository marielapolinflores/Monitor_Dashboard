<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">

<title>🚀 Dashboard Linux</title>

<link rel="stylesheet" href="style.css">

</head>
<body>

<div class="container">

    <h1>🚀 MONITOREO SERVIDOR LINUX</h1>

    <div class="cards">

        <div class="card">
            <h2>🖥 HOSTNAME</h2>
            <pre id="hostname"></pre>
        </div>

        <div class="card">
            <h2>⏰ FECHA</h2>
            <pre id="fecha"></pre>
        </div>

        <div class="card">
            <h2>⚡ CPU</h2>
            <pre id="cpu"></pre>
        </div>

        <div class="card">
            <h2>💾 RAM</h2>
            <pre id="ram"></pre>
        </div>
        <div class="card">
            <h2>🗂 DISCO</h2>
            <pre id="disk"></pre>
        </div>
 
       <div class="card">
            <h2>📈 UPTIME</h2>
            <pre id="uptime"></pre>
        </div>

    </div>

    <div class="procesos">

        <h2>🔥 PROCESOS ACTIVOS</h2>

        <pre id="procesos"></pre>

    </div>

</div>

<script src="script.js"></script>

</body>
</html>
