<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['prompt'])) {

    $data = file_get_contents(__DIR__ . '/data.txt.txt');

    $prompt = <<<EOT
    You are a an assistant that must answer questions using only the information provided below.
    Do not use outside knowledge or assumptions.
    If the information is insufficient, respond exactly with:
    'No Specific data about that topic.'
        
---- BEGIN DATA ----
$data
----- END DATA -----

Question: {$_POST['prompt']}

Answer:
EOT;

    $url = "http://127.0.0.1:11434/api/chat";

    $payload = json_encode([
        'model' => 'qwen3:0.6b',
        'messages' => [
            ['role' => 'user', 'content' => $prompt]
        ],
        'stream' => false
    ]);

    $options = [
        'http' => [
            'method'  => 'POST',
            'header'  => "Content-Type: application/json",
            'content' => $payload,
            'ignore_errors' => true
        ]
    ];

    $context  = stream_context_create($options);
    $response = file_get_contents($url, false, $context);

    $data = json_decode($response, true);
    $reply = $data['message']['content'] ?? '(no reply)';

    echo $reply;
    exit;
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>Test Ollama using Qwen3 Model Chatbot</h1>

    <div id="chat">chat history</div>

    <input type="text" id="userInput" placeholder="Type your message....">
    <button onclick="send_to_chat()">SEND</button>

    <script>
        function send_to_chat() {
            const chat = document.getElementById("chat");
            const input = document.getElementById("userInput");
            const text = input.value;

            chat.innerHTML += "<p><b>You:</b> " + text + "</p>";
            input.value = "";

            const reply_id = "reply_" + Date.now();
            chat.innerHTML += "<p id='" + reply_id + "'><b>Ollama:</b> thinking...</p>";

            fetch("chatbot.php", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/x-www-form-urlencoded"
                    },
                    body: "prompt=" + encodeURIComponent(text)
                })
                .then(res => res.text())
                .then(reply => {
                    document.getElementById(reply_id).innerHTML = "<b>Ollama:</b> " + reply;
                })
                .catch(() => {
                    alert("Error communicating with the chatbot.");
                });
        }
    </script>

</body>

</html>