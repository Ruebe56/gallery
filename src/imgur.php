<?php
require_once __DIR__ . '/config.php';

class Imgur {
    private string $client_id;
    private string $api = 'https://api.imgur.com/3/image';

    public function __construct() {
        $this->client_id = IMGUR_CLIENT_ID;
    }

    // Upload from file path or base64 string. Returns ['url'=>..., 'delete_hash'=>...] or false.
    public function upload(string $file_path): array|false {
        if (!file_exists($file_path)) return false;

        $image_data = base64_encode(file_get_contents($file_path));

        $ch = curl_init($this->api);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_HTTPHEADER     => ['Authorization: Client-ID ' . $this->client_id],
            CURLOPT_POSTFIELDS     => ['image' => $image_data, 'type' => 'base64'],
        ]);
        $response = curl_exec($ch);
        $err      = curl_error($ch);
        curl_close($ch);

        if ($err || !$response) return false;

        $data = json_decode($response, true);
        if (empty($data['success']) || empty($data['data']['link'])) return false;

        return [
            'url'         => $data['data']['link'],
            'delete_hash' => $data['data']['deletehash'],
        ];
    }

    // Delete image from Imgur by delete hash.
    public function delete(string $delete_hash): bool {
        $ch = curl_init('https://api.imgur.com/3/image/' . $delete_hash);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST  => 'DELETE',
            CURLOPT_HTTPHEADER     => ['Authorization: Client-ID ' . $this->client_id],
        ]);
        $response = curl_exec($ch);
        curl_close($ch);

        $data = json_decode($response, true);
        return !empty($data['success']);
    }
}
