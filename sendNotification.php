<?php

$ONESIGNAL_APP_ID = "ac223bfb-e464-4345-a0b4-6eae65279792";
$ONESIGNAL_REST_API_KEY = "os_v2_app_vqrdx67emrbulifun2xgkj4xskb2umnrwyoeuf4j4wymwan5jaooz7jfuom6q7ii2oi6s7jumfev6oalm3jrxkdcr6qdptmtw6zk4ia"; // REST API KEY

$title = $_POST['title'] ?? 'Match Update';
$message = $_POST['message'] ?? 'Match is live now';

$data = [
  "app_id" => $ONESIGNAL_APP_ID,
  "included_segments" => ["Subscribed Users"],
  "headings" => ["en" => $title],
  "contents" => ["en" => $message]
];

$ch = curl_init("https://onesignal.com/api/v1/notifications");
curl_setopt($ch, CURLOPT_HTTPHEADER, [
  "Content-Type: application/json",
  "Authorization: Basic $ONESIGNAL_REST_API_KEY"
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

$response = curl_exec($ch);
curl_close($ch);

echo $response;
