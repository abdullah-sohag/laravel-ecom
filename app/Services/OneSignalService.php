<?php

namespace App\Services;  // ← নামস্পেস ঠিক রাখতে হবে

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

class OneSignalService
{
    /**
     * @var Client
     */
    protected $client;

    /**
     * @var string
     */
    protected $appId;

    /**
     * @var string
     */
    protected $apiKey;

    /**
     * @var string
     */
    protected $pushUrl;

    /**
     * কনস্ট্রাক্টর - ডিপেন্ডেন্সি ইনজেক্ট করা হচ্ছে
     */
    public function __construct()
    {
        $this->client = new Client();
        $this->appId = env('ONESIGNAL_APP_ID');
        $this->apiKey = env('ONESIGNAL_REST_API_KEY');
        $this->pushUrl = 'https://onesignal.com/api/v1/notifications';
    }

    /**
     * একক ইউজারকে নোটিফিকেশন পাঠান
     *
     * @param string $title
     * @param string $message
     * @param int|string $externalUserId
     * @return array
     */
    public function sendToUser(string $title, string $message, $externalUserId): array
    {
        

        $headers = [
            'Authorization' => 'Key ' . $this->apiKey,
            'Content-Type'  => 'application/json',
        ];

        $payload = [
            'app_id' => $this->appId,
            'headings' => ['en' => $title],
            'contents' => ['en' => $message],
            'target_channel' => 'push',
            'include_aliases' => [
                'external_id' => [$externalUserId]
            ]
        ];

        try {
            $response = $this->client->post($this->pushUrl, [
                'headers' => $headers,
                'json' => $payload,
            ]);

            return json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * সবার জন্য নোটিফিকেশন পাঠান (Broadcast)
     *
     * @param string $title
     * @param string $message
     * @return array
     */
    public function sendToAll(string $title, string $message): array
    {
        

        $headers = [
            'Authorization' => 'Key ' . $this->apiKey,
            'Content-Type'  => 'application/json',
        ];

        $payload = [
            'app_id' => $this->appId,
            'headings' => ['en' => $title],
            'contents' => ['en' => $message],
            'target_channel' => 'push',
            'included_segments' => ['All']  // সবার জন্য
        ];

        try {
            $response = $this->client->post($this->pushUrl, [
                'headers' => $headers,
                'json' => $payload,
            ]);

            return json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * ইমেজ সহ নোটিফিকেশন পাঠান
     *
     * @param string $title
     * @param string $message
     * @param int|string $externalUserId
     * @param string $imageUrl
     * @return array
     */
    public function sendWithImage(string $title, string $message, $externalUserId, string $imageUrl): array
    {
        

        $headers = [
            'Authorization' => 'Key ' . $this->apiKey,
            'Content-Type'  => 'application/json',
        ];

        $payload = [
            'app_id' => $this->appId,
            'headings' => ['en' => $title],
            'contents' => ['en' => $message],
            'target_channel' => 'push',
            'include_aliases' => [
                'external_id' => [$externalUserId]
            ],
            'chrome_web_image' => $imageUrl,  // Web Push-এর জন্য
            'big_picture' => $imageUrl,        // Android-এর জন্য
        ];

        try {
            $response = $this->client->post($this->pushUrl, [
                'headers' => $headers,
                'json' => $payload,
            ]);

            return json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }
}