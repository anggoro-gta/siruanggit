<?php

namespace App\Libraries;

use CodeIgniter\HTTP\ResponseInterface;

class PingmojiWhatsApp
{
    private const ENDPOINT = 'https://api.pingmoji.com/v1/send_message';

    public function sendMessage(string $recipient, string $message): array
    {
        $apiKey = trim((string) env('PINGMOJI_API_KEY'));
        // Provider dapat memakai nomor WhatsApp atau number key. Jangan normalisasi nilai ini.
        $sender = trim((string) env('PINGMOJI_NUMBER'));
        $phoneNo = self::normalizePhone($recipient);

        if ($apiKey === '') {
            return [
                'success' => false,
                'message' => 'PINGMOJI_API_KEY belum dikonfigurasi.',
            ];
        }

        if ($sender === '') {
            return [
                'success' => false,
                'message' => 'PINGMOJI_NUMBER belum dikonfigurasi.',
            ];
        }

        if ($phoneNo === null) {
            return [
                'success' => false,
                'message' => 'Nomor tujuan kosong atau formatnya tidak valid.',
            ];
        }

        try {
            $response = service('curlrequest')->post(self::ENDPOINT, [
                'headers' => [
                    'Accept'       => 'application/json',
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'api_key'    => $apiKey,
                    'number_key' => $sender,
                    'phone_no'   => $phoneNo,
                    'message'    => $message,
                ],
                'http_errors'     => false,
                'connect_timeout' => 10,
                'timeout'         => 20,
            ]);

            $statusCode = $response->getStatusCode();
            $body = $this->decodeResponse($response);
            $apiReportedFailure = isset($body['success']) && $body['success'] === false;

            if (isset($body['status'])) {
                $apiStatus = strtolower((string) $body['status']);
                $apiReportedFailure = $apiReportedFailure
                    || in_array($apiStatus, ['0', 'false', 'failed', 'error'], true);
            }

            if ($statusCode < 200 || $statusCode >= 300 || $apiReportedFailure) {
                $responseMessage = $this->responseMessage($body, 'API Pingmoji menolak pengiriman.');

                return [
                    'success' => false,
                    'message' => 'HTTP ' . $statusCode . ': ' . $responseMessage,
                    'status'  => $statusCode,
                ];
            }

            return [
                'success'  => true,
                'message'  => 'Pesan berhasil dikirim.',
                'status'   => $statusCode,
                'phone_no' => $phoneNo,
            ];
        } catch (\Throwable $exception) {
            log_message('error', 'Pingmoji WhatsApp request failed: {message}', [
                'message' => $exception->getMessage(),
            ]);

            return [
                'success' => false,
                'message' => 'Tidak dapat terhubung ke API Pingmoji.',
            ];
        }
    }

    public static function normalizePhone(?string $phone): ?string
    {
        $digits = preg_replace('/\D+/', '', trim((string) $phone));

        if ($digits === '') {
            return null;
        }

        if (str_starts_with($digits, '00')) {
            $digits = substr($digits, 2);
        }

        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '62' . $digits;
        }

        return preg_match('/^628\d{7,11}$/', $digits) === 1 ? $digits : null;
    }

    private function decodeResponse(ResponseInterface $response): array
    {
        $decoded = json_decode((string) $response->getBody(), true);

        return is_array($decoded) ? $decoded : [];
    }

    private function responseMessage(array $body, string $fallback): string
    {
        foreach (['message', 'error', 'detail'] as $key) {
            if (!empty($body[$key]) && is_scalar($body[$key])) {
                return (string) $body[$key];
            }
        }

        return $fallback;
    }
}
