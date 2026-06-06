<?php

header('Content-Type: application/json');

function obtenerCPU(){

    $cpu = shell_exec("top -bn1 | grep 'Cpu(s)'");

    return trim($cpu);
}

function obtenerRAM(){

    $ram = shell_exec("free -m");

    return trim($ram);
}

function obtenerDisco(){

    $disk = shell_exec("df -h /");

    return trim($disk);
}

function obtenerProcesos(){

    $procesos = shell_exec("ps aux --sort=-%mem | head");

    return trim($procesos);
}

$data = [

    "fecha" => date("Y-m-d H:i:s"),
    "cpu" => obtenerCPU(),
    "ram" => obtenerRAM(),
    "disk" => obtenerDisco(),
    "procesos" => obtenerProcesos(),
    "hostname" => gethostname(),
    "uptime" => shell_exec("uptime")

];
echo json_encode($data, JSON_PRETTY_PRINT);
