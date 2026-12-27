<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $search = trim((string) $request->query('search', ''));
        $status = trim((string) $request->query('status', ''));

        $messages = ContactMessage::when($search !== '', function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('subject', 'like', "%{$search}%");
        })->when($status !== '', fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $unreadCount = ContactMessage::where('status', 'new')->count();

        if ($request->ajax() || $request->boolean('partial')) {
            return response()->json([
                'html' => view('dashboard.messages', compact('messages', 'search', 'status', 'unreadCount'))->render(),
                'unread_count' => $unreadCount,
            ]);
        }

        return view('dashboard.messages', compact('messages', 'search', 'status', 'unreadCount'));
    }

    public function show(ContactMessage $message): JsonResponse
    {
        if ($message->status === 'new') {
            $message->update([
                'status' => 'read',
                'read_at' => now(),
            ]);
        }

        return response()->json([
            'data' => $message->fresh(),
            'unread_count' => ContactMessage::where('status', 'new')->count(),
        ]);
    }

    public function update(Request $request, ContactMessage $message): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:new,read,in_progress,replied,archived'],
        ]);

        $message->update([
            'status' => $validated['status'],
            'read_at' => $validated['status'] !== 'new' ? ($message->read_at ?? now()) : null,
        ]);

        $unreadCount = ContactMessage::where('status', 'new')->count();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => 'تم تحديث حالة الرسالة.',
                'unread_count' => $unreadCount,
            ]);
        }

        return back()->with('success', 'تم تحديث حالة الرسالة.');
    }

    public function destroy(Request $request, ContactMessage $message): JsonResponse|RedirectResponse
    {
        $message->delete();
        $unreadCount = ContactMessage::where('status', 'new')->count();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => 'تم حذف الرسالة بنجاح.',
                'unread_count' => $unreadCount,
            ]);
        }

        return back()->with('success', 'تم حذف الرسالة بنجاح.');
    }
}