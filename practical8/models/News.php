<?php
class News {
public function getNewsData() { $apiKey ="pub_7b14d9dad6ea44c997e1e0e735aefa15"; // Replace with your own API Key
$apiUrl = "https://newsdata.io/api/1/latest?apikey=pub_7b14d9dad6ea44c997e1e0e735aefa15&country=my&language=en&category=business";
$response = file_get_contents($apiUrl);
if ($response === FALSE) {
return ["error" => "Failed to retrieve news. Try again later."];
}
$data = json_decode($response, true);
if (!isset($data['results']) || empty($data['results'])) {
return ["error" => "No business news articles found. Try again later."];
}
return $data['results']; // Return only the articles
}
}
?>