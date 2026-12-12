<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    /**
     * 通知一覧
     */
    public function index(Request $request): View
    {
        $notifications = $request->user()
            ->notifications()
            ->latest()
            ->paginate(20);

        return view(
            'notifications.index',
            compact('notifications')
        );
    }

    /**
     * 個別既読
     */
    public function markAsRead(
        Request $request,
        string $notification
    ): RedirectResponse {

        // ログインユーザー自身の通知だけを取得
        $notification = $request->user()
            ->notifications()
            ->whereKey($notification)
            ->firstOrFail();

        // 未読の場合のみ既読にする
        if (is_null($notification->read_at)) {
            $notification->markAsRead();
        }

        return redirect()
            ->route('notifications.index')
            ->with(
                'success',
                '通知を既読にしました。'
            );
    }

    /**
     * 未読通知を取得（ブラウザ通知用）
     */
    public function unread(Request $request): JsonResponse
    {
        $notifications = $request->user()
            ->unreadNotifications()
            ->latest()
            ->limit(50)
            ->get()
            ->map(function ($notification) {

                return [
                    'id' => $notification->id,

                    'title' => $notification->data['title']
                        ?? 'BookShelf',

                    'body' => $notification->data['body']
                        ?? '',

                    'created_at' => $notification->created_at
                        ->toIso8601String(),
                ];
            });

        return response()->json($notifications);
    }
}
