async function cargarDatos(){

    const response = await fetch('api.php');

    const data = await response.json();

    document.getElementById('hostname').innerText = data.hostname;

    document.getElementById('fecha').innerText = data.fecha;

    document.getElementById('cpu').innerText = data.cpu;

    document.getElementById('ram').innerText = data.ram;

    document.getElementById('disk').innerText = data.disk;

    document.getElementById('uptime').innerText = data.uptime;

    document.getElementById('procesos').innerText = data.procesos;
}

cargarDatos();

setInterval(cargarDatos,5000);
