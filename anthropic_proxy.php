<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

$apiKey = "rahul12356763763"; 
$input = json_decode(file_get_contents("php://input"), true);

if (!$input || empty($input["query"])) {
    http_response_code(400);
    echo json_encode(["error" => "Missing query"]);
    exit;
}


if (!preg_match('/^[\x00-\x7F]+$/', $input["query"])) {
    http_response_code(400);
    echo json_encode(["error" => "Please enter your query in English only."]);
    exit;
}

$payload = [
    "model" => "claude-3-5-sonnet-latest",
    "max_tokens" => 1000,
    "messages" => [
        [
            "role" => "user",
            "content" => 'Extract property search parameters from this query.

Query: "' . $input["query"] . '"

Extract and return ONLY a JSON object with these fields (use null if not mentioned):
{
  "propertyType": "apartment|house|villa|commercial|plot",
  "location": "city or area name",
  "minPrice": number,
  "maxPrice": number,
  "bedrooms": number,
  "bathrooms": number,
  "minArea": number (in sqft),
  "maxArea": number (in sqft),
  "furnished": "furnished|semi-furnished|unfurnished",
  "purpose": "buy|rent",
  "amenities": ["parking", "gym", "pool", etc]
}

Return ONLY the JSON object, no explanation or markdown.'
        ]
    ]
];

$ch = curl_init("https://api.anthropic.com/v1/messages");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
        "Content-Type: application/json",
        "x-api-key: $apiKey"
    ],
    CURLOPT_POSTFIELDS => json_encode($payload)
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if (curl_errno($ch)) {
    echo json_encode(["error" => "Curl error: " . curl_error($ch)]);
} else {
    http_response_code($httpCode);
    echo $response;
}
curl_close($ch);
?>
