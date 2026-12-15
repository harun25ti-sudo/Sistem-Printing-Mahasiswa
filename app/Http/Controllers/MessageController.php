<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $filter = $request->input('filter', 'all');

        $query = Message::with(['sender', 'recipient', 'order'])
            ->where(function ($q) use ($user) {
                $q->where('sender_id', $user->id)
                  ->orWhere('recipient_id', $user->id);
                if ($user->role === 'admin') {
                    $q->orWhereNull('recipient_id');
                }
            });

        if (in_array($filter, ['chat', 'complaint', 'system'], true)) {
            $query->where('type', $filter);
        }

        $messages = $query->latest()->get();

        Message::where('recipient_id', $user->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $recipients = User::where('id', '!=', $user->id)
            ->orderBy('role')
            ->orderBy('name')
            ->get();

        $orders = Order::latest()->take(30)->get();

        return view('lembar.messages.index', compact('messages', 'recipients', 'orders', 'filter', 'user'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'recipient_id' => 'nullable|exists:users,id',
            'order_id' => 'nullable|exists:orders,id',
            'type' => 'nullable|in:chat,complaint,system',
            'subject' => 'required|string|max:150',
            'body' => 'required|string|max:5000',
            'attachment' => 'nullable|file|max:10240',
        ]);

        $attachmentPath = null;
        $attachmentName = null;
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $attachmentPath = $file->store('messages/attachments', 'public');
            $attachmentName = $file->getClientOriginalName();
        }

        Message::create([
            'sender_id' => Auth::id(),
            'recipient_id' => $data['recipient_id'] ?? null,
            'order_id' => $data['order_id'] ?? null,
            'type' => $data['type'] ?? 'chat',
            'subject' => $data['subject'],
            'body' => $data['body'],
            'attachment_path' => $attachmentPath,
            'attachment_name' => $attachmentName,
        ]);

        $redirectTo = $request->input('redirect_to') === 'complaints'
            ? route('lembar.complaints.index')
            : route('lembar.messages.index');

        return redirect($redirectTo)->with('success', 'Pesan berhasil dikirim.');
    }

    public function complaints()
    {
        $user = Auth::user();
        $complaints = Message::with(['sender', 'recipient', 'order'])
            ->where('type', 'complaint')
            ->where(function ($q) use ($user) {
                $q->where('sender_id', $user->id)
                  ->orWhere('recipient_id', $user->id);
            })
            ->latest()
            ->get();

        $orders = Order::latest()->take(30)->get();

        return view('lembar.complaints.index', compact('complaints', 'orders', 'user'));
    }
}
