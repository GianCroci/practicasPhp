<?php
$url = "https://pokeapi.co/api/v2/pokemon/";

$response = file_get_contents($url);

$pokemon = json_decode($response, true);

foreach ($pokemon['results'] as $pokemones) {
    echo "<h2>".$pokemones['name']."</h2>";
    $url = $pokemones['url'];
    $response = file_get_contents($url);
    $individual = json_decode($response, true);
    echo "<img src='" . $individual['sprites']['front_shiny'] . "' alt=''>";

}

?>
