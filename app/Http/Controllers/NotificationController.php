<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Routing\Controller as BaseController;

class NotificationController extends BaseController
{
    public function index()
    {
        $notifications = Notification::where('id_user', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $data = [
            'subtitle' => 'Notificacoes',
            'notifications' => $notifications,
        ];

        return view('notification.index', $data);
    }
}
