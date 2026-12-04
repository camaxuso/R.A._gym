<?php
// includes/api_client.php

define('API_BASE_URL', 'http://localhost:8000');

function apiRequest(string $endpoint, string $method = 'GET', array $data = [], ?string $token = null) {
    $url = API_BASE_URL . $endpoint;
    
    $headers = "Content-Type: application/json\r\n";
    if ($token) {
        $headers .= "Authorization: Bearer $token\r\n";
    }

    $options = [
        'http' => [
            'method' => $method,
            'header' => $headers,
            'ignore_errors' => true,
            'timeout' => 5 // <-- LÍMITE DE 5 SEGUNDOS PARA NO COLGARSE
        ]
    ];

    if (!empty($data)) {
        $options['http']['content'] = json_encode($data);
    }

    $context = stream_context_create($options);
    $response = @file_get_contents($url, false, $context);
    
    if ($response === false) {
        return [
            'status' => 500,
            'data' => ['error' => 'No se pudo conectar con la API. Verifica que el servidor esté encendido.']
        ];
    }
    
    $httpCode = 500;
    $responseHeaders = function_exists('http_get_last_response_headers') 
        ? http_get_last_response_headers() 
        : ($http_response_header ?? []);

    if (!empty($responseHeaders) && isset($responseHeaders[0])) {
        preg_match('{HTTP\/\S*\s(\d{3})}', $responseHeaders[0], $match);
        if (isset($match[1])) {
            $httpCode = (int) $match[1];
        }
    }

    return [
        'status' => $httpCode, 
        'data' => json_decode($response, true)
    ];
}
?>