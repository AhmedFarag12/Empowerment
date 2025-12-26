<?php

namespace App\Jobs;

use App\Http\Traits\FireBaseTrait;
use App\Models\Client;
use App\Models\Notification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class SendNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, FireBaseTrait;


    protected  $clients;
    protected  $data;
    public function __construct($clients, $data)
    {
        $this->clients = $clients;
        $this->data = $data;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            foreach ($this->clients as $client) {
                $notification = [];
                foreach (LaravelLocalization::getSupportedLanguagesKeys() as $locale) {
                    $notification[$locale] = [
                        'title' => $this->data[$locale]['title'],
                        'body'  => $this->data[$locale]['body'],
                    ];
                }
                $notification['client_id']      = $client;
                $notification['notifiable_type'] = 'App\\Models\\Client';
                $notification['notifiable_id'] = $client;
                $notification['admin_notification_id'] = $this->data['id'];
                $notification = Notification::create($notification);
                $client = client::find($client);
                if ($client && $client->fcm_token) {
                    $this->send((array)$client->fcm_token, $notification);
                }
            }
        } catch (\Exception $e) {
            Log::error($e->getMessage());
        }
    }
}
