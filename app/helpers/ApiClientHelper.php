<?php
// FILE: /app/helpers/ApiClientHelper.php

class ApiClientHelper {

    private $baseUrl;
    private $apiKey;
    private $headers = [];
    private $timeout = 30;

    public function __construct($baseUrl = '', $apiKey = '') {
        $this->baseUrl = rtrim($baseUrl, '/');
        $this->apiKey = $apiKey;
    }

    public function setHeader($key, $value) {
        $this->headers[$key] = $value;
        return $this;
    }

    public function setTimeout($seconds) {
        $this->timeout = $seconds;
        return $this;
    }

    public function post($endpoint, $data = []) {
        $url = $this->baseUrl . '/' . ltrim($endpoint, '/');

        $headers = $this->headers;
        $headers['Content-Type'] = 'application/json';

        if ($this->apiKey) {
            $headers['Authorization'] = 'Bearer ' . $this->apiKey;
        }

        $headerArray = [];
        foreach ($headers as $key => $value) {
            $headerArray[] = "{$key}: {$value}";
        }

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headerArray);
        curl_setopt($ch, CURLOPT_TIMEOUT, $this->timeout);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            return [
                'success' => false,
                'error' => $error,
                'http_code' => $httpCode
            ];
        }

        return [
            'success' => $httpCode >= 200 && $httpCode < 300,
            'http_code' => $httpCode,
            'body' => json_decode($response, true),
            'raw' => $response
        ];
    }

    public function get($endpoint, $params = []) {
        $url = $this->baseUrl . '/' . ltrim($endpoint, '/');

        if (!empty($params)) {
            $url .= '?' . http_build_query($params);
        }

        $headers = $this->headers;

        if ($this->apiKey) {
            $headers['Authorization'] = 'Bearer ' . $this->apiKey;
        }

        $headerArray = [];
        foreach ($headers as $key => $value) {
            $headerArray[] = "{$key}: {$value}";
        }

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headerArray);
        curl_setopt($ch, CURLOPT_TIMEOUT, $this->timeout);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            return [
                'success' => false,
                'error' => $error,
                'http_code' => $httpCode
            ];
        }

        return [
            'success' => $httpCode >= 200 && $httpCode < 300,
            'http_code' => $httpCode,
            'body' => json_decode($response, true),
            'raw' => $response
        ];
    }

    public static function callLlmProvider($provider, $model, $messages, $options = []) {
        $config = $provider['config_json'] ? json_decode($provider['config_json'], true) : [];

        $baseUrl = $config['base_url'] ?? 'https://api.openai.com/v1';
        $apiKey = $config['api_key'] ?? getenv('OPENAI_API_KEY');

        $client = new self($baseUrl, $apiKey);

        $requestData = [
            'model' => $model['model_name'],
            'messages' => $messages,
            'temperature' => $options['temperature'] ?? 0.7,
            'max_tokens' => $options['max_tokens'] ?? 1000
        ];

        if (isset($options['top_p'])) {
            $requestData['top_p'] = $options['top_p'];
        }

        $result = $client->post('/chat/completions', $requestData);

        if (!$result['success']) {
            return [
                'success' => false,
                'error' => $result['error'] ?? 'API call failed',
                'request' => $requestData,
                'response' => null
            ];
        }

        return [
            'success' => true,
            'request' => $requestData,
            'response' => $result['body'],
            'content' => $result['body']['choices'][0]['message']['content'] ?? '',
            'usage' => $result['body']['usage'] ?? null
        ];
    }

    public static function simulateLlmResponse($messages, $assistantName = 'Assistant') {
        $lastMessage = end($messages);
        $userContent = $lastMessage['content'] ?? '';

        $simulatedResponse = "Hello! I'm {$assistantName}. You said: \"{$userContent}\". This is a simulated response for testing purposes.";

        $wordCount = str_word_count($userContent);
        $inputTokens = max(10, $wordCount * 1.3);
        $outputTokens = max(20, str_word_count($simulatedResponse) * 1.3);

        return [
            'success' => true,
            'request' => [
                'messages' => $messages
            ],
            'response' => [
                'id' => 'sim_' . uniqid(),
                'object' => 'chat.completion',
                'created' => time(),
                'model' => 'simulated-model',
                'choices' => [
                    [
                        'index' => 0,
                        'message' => [
                            'role' => 'assistant',
                            'content' => $simulatedResponse
                        ],
                        'finish_reason' => 'stop'
                    ]
                ],
                'usage' => [
                    'prompt_tokens' => (int)$inputTokens,
                    'completion_tokens' => (int)$outputTokens,
                    'total_tokens' => (int)($inputTokens + $outputTokens)
                ]
            ],
            'content' => $simulatedResponse,
            'usage' => [
                'prompt_tokens' => (int)$inputTokens,
                'completion_tokens' => (int)$outputTokens,
                'total_tokens' => (int)($inputTokens + $outputTokens)
            ]
        ];
    }
}
