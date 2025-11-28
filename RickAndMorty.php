<?php
// ======================================================================
// consumer_rickandmorty_api.php
// Script modificado para consumir la API de personajes de Rick and Morty y
// registrar 150 entradas en la base de datos usando paginación.
// ======================================================================

//CONFIGURACIÓN DE BASE DE DATOS
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "rickandmortydb";

//Conexión 
$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

//LÓGICA DE PAGINACIÓN Y REGISTRO
$objetivo_registros = 150; 
$registros_por_pagina = 20; 
$pagina_actual = 1;
$registros_guardados = 0;
$url_api_base = "https://rickandmortyapi.com/api/character";
echo "<h2>Iniciando registro de hasta $objetivo_registros personajes de Rick and Morty...</h2>";

// Bucle que continúa hasta alcanzar el objetivo o quedarse sin páginas
while ($registros_guardados < $objetivo_registros) {
    
    $url = $url_api_base . "?page=" . $pagina_actual;
    echo "<h3>Solicitando datos de la página: $pagina_actual</h3>";

//Consumir API Rick and Morty
    $json = @file_get_contents($url);

    if ($json === FALSE || empty($json)) {
        echo "<p style='color:red;'>Error al obtener la página $pagina_actual o fin de registros.</p>";
        break;
    }
    $data = json_decode($json, true);
//La API de Rick and Morty usa 'results' para el array de personajes.
    if (!isset($data["results"])) {
        echo "<p style='color:red;'>Estructura de API inesperada. Deteniendo el proceso.</p>";
        break;
    }
//Procesar y registrar datos de la página
    foreach ($data["results"] as $u) {
        // Si ya alcanzamos el objetivo, salimos del bucle interno
        if ($registros_guardados >= $objetivo_registros) {
            break 2; // Sale de ambos bucles (foreach y while)
        }
        //Extracción de datos 
        $id_api       = (int)($u["id"] ?? 0);
        $nombre       = $conn->real_escape_string($u["name"] ?? 'N/A');
        $estado       = $conn->real_escape_string($u["status"] ?? 'N/A');
        $especie      = $conn->real_escape_string($u["species"] ?? 'N/A');
        $tipo         = $conn->real_escape_string($u["type"] ?? 'N/A');
        $genero       = $conn->real_escape_string($u["gender"] ?? 'N/A');
        // Extraemos solo el nombre del origen/localización
        $origen       = $conn->real_escape_string($u["origin"]["name"] ?? 'N/A'); 
        $localizacion = $conn->real_escape_string($u["location"]["name"] ?? 'N/A');
        $imagen_url   = $conn->real_escape_string($u["image"] ?? '');
        $url_personaje= $conn->real_escape_string($u["url"] ?? '');
        
        //Construir y ejecutar la consulta SQL
        $sql = "
            INSERT INTO personajes_rm 
            (id_api, nombre, estado, especie, tipo, genero, origen, localizacion, imagen_url, url_personaje)
            VALUES 
            ($id_api, '$nombre', '$estado', '$especie', '$tipo', '$genero', '$origen', '$localizacion', '$imagen_url', '$url_personaje')
            ON DUPLICATE KEY UPDATE 
            nombre = VALUES(nombre), estado = VALUES(estado);
        ";
        if ($conn->query($sql) === TRUE) {
            echo "Registrado ($registros_guardados): $nombre (ID: $id_api)<br>";
            $registros_guardados++;
        } else {
            // Error de SQL (puede ser un error de conexión o un problema con los datos)
            echo "Error al registrar $nombre: " . $conn->error . "<br>";
        }
    }
    // Verificamos si hay una URL para la siguiente página
    if (!isset($data["info"]["next"]) || $data["info"]["next"] === null) {
        echo "<p>Se alcanzó la última página de la API. Finalizando la búsqueda.</p>";
        break; 
    }
    // Ir a la siguiente página
    $pagina_actual++;
}
//Cerrar la conexión
$conn->close();
echo "<br><h2>Proceso completado. $registros_guardados registros insertados.</h2>";
?>