<?php

namespace App\Events;

use App\Models\Aduan;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;

class AduanCreated implements ShouldBroadcast
{
    use InteractsWithSockets, SerializesModels;

    public $aduan;

    public function __construct(Aduan $aduan)
    {
        // pastikan relasi user dimuat supaya tidak null saat broadcast
        $aduan->load('user');
        $this->aduan = $aduan;
    }

    /**
     * Tentukan channel tujuan broadcast.
     */
    public function broadcastOn(): array
    {

        return [
            new PrivateChannel('rt.' . $this->aduan->rt_id),
        ];
    }

    /**
     * Tentukan nama event di sisi client (React).
     */


    /**
     * Data yang dikirim ke frontend.
     */
    public function broadcastWith(): array
    {

        return [
            'id' => $this->aduan->id,
            'judul' => $this->aduan->judul,
            'pesan' => $this->aduan->pesan,
            'user' => [
                'id' => $this->aduan->user->id,
                'name' => $this->aduan->user->name,
            ],
            'created_at' => $this->aduan->created_at->toISOString(),
        ];
    }
}
