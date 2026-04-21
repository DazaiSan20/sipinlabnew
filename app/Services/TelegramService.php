<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramService
{
    protected string $token;
    protected string $apiUrl;

    public function __construct()
    {
        $this->token = config('telegram.bot_token', '');
        $this->apiUrl = "https://api.telegram.org/bot{$this->token}";
    }

    public function sendMessage(string $chatId, string $message): bool
    {
        if (empty($this->token) || empty($chatId)) {
            return false;
        }

        try {
            $response = Http::post("{$this->apiUrl}/sendMessage", [
                'chat_id'    => $chatId,
                'text'       => $message,
                'parse_mode' => 'HTML',
            ]);

            if (!$response->successful()) {
                Log::warning('Telegram send failed', [
                    'chat_id' => $chatId,
                    'status'  => $response->status(),
                    'body'    => $response->body(),
                ]);
                return false;
            }

            Log::info('Telegram message sent', ['chat_id' => $chatId]);
            return true;
        } catch (\Exception $e) {
            Log::error('Telegram error: ' . $e->getMessage());
            return false;
        }
    }

    public function sendReminderStart(string $chatId, $booking): bool
    {
        $message = "<b>⏰ REMINDER - Lab Akan Dimulai</b>\n\n"
            . "Lab: <b>{$booking->lab_name}</b>\n"
            . "Tanggal: {$booking->booking_date}\n"
            . "Waktu Mulai: <b>{$booking->start_time}</b>\n"
            . "Aktivitas: {$booking->activity}\n\n"
            . "Lab akan digunakan <b>15 menit lagi</b>. Silakan bersiap!";

        return $this->sendMessage($chatId, $message);
    }

    public function sendReminderEnd(string $chatId, $booking): bool
    {
        $message = "<b>⏰ REMINDER - Lab Akan Selesai</b>\n\n"
            . "Lab: <b>{$booking->lab_name}</b>\n"
            . "Tanggal: {$booking->booking_date}\n"
            . "Waktu Selesai: <b>{$booking->end_time}</b>\n"
            . "Aktivitas: {$booking->activity}\n\n"
            . "Sesi lab akan berakhir <b>15 menit lagi</b>. Segera selesaikan kegiatan Anda.";

        return $this->sendMessage($chatId, $message);
    }
}
