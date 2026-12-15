<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Mitra;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    private function userOrders(User $user)
    {
        return match ($user->role) {
            'admin' => Order::latest()->take(30)->get(),
            'pelanggan' => Order::where(function ($q) use ($user) {
                $q->where('user_id', $user->id)->orWhere('buyer_name', $user->name);
            })->latest()->get(),
            'mitra' => ($mitra = Mitra::where('email', $user->email)->first())
                ? Order::where('partner_name', $mitra->nama_toko)->latest()->get()
                : collect(),
            'kurir' => Order::where('courier_id', $user->id)->latest()->get(),
            default => collect(),
        };
    }

    private function canAccessThread(User $user, Message $thread): bool
    {
        if ($user->role === 'admin') {
            return true;
        }
        return $thread->is_broadcast
            || $thread->sender_id === $user->id
            || $thread->recipient_id === $user->id;
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $filter = $request->input('filter', 'all');

        $query = Message::with(['sender', 'recipient', 'order', 'replies'])
            ->whereNull('parent_id')
            ->where(function ($q) use ($user) {
                $q->where('sender_id', $user->id)
                  ->orWhere('recipient_id', $user->id)
                  ->orWhere('is_broadcast', true);
                if ($user->role === 'admin') {
                    $q->orWhereNull('recipient_id');
                }
            });

        if (in_array($filter, ['chat', 'complaint', 'system'], true)) {
            $query->where('type', $filter);
        }
        if ($request->filled('from')) {
            $query->where('created_at', '>=', $request->input('from'));
        }
        if ($request->filled('to')) {
            $query->where('created_at', '<=', $request->input('to'));
        }

        $messages = $query->latest()->get();

        $recipients = $user->role === 'admin'
            ? User::where('id', '!=', $user->id)->orderBy('role')->orderBy('name')->get()
            : collect();

        $orders = $user->role === 'admin' ? $this->userOrders($user) : collect();

        return view('lembar.messages.index', compact('messages', 'recipients', 'orders', 'filter', 'user'));
    }

    public function show($id)
    {
        $user = Auth::user();
        $thread = Message::with(['sender', 'recipient', 'order', 'replies.sender'])
            ->whereNull('parent_id')
            ->findOrFail($id);

        abort_unless($this->canAccessThread($user, $thread), 403);

        Message::where(function ($q) use ($thread) {
            $q->where('id', $thread->id)->orWhere('parent_id', $thread->id);
        })->where('recipient_id', $user->id)->where('is_read', false)->update(['is_read' => true]);

        return view('lembar.messages.show', compact('thread', 'user'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $isReply = $request->filled('parent_id');

        $data = $request->validate([
            'parent_id' => 'nullable|exists:messages,id',
            'recipient_id' => 'nullable|string',
            'order_id' => 'nullable|exists:orders,id',
            'type' => 'nullable|in:chat,complaint,system',
            'subject' => $isReply ? 'nullable|string|max:150' : 'required|string|max:150',
            'body' => 'required|string|max:5000',
            'attachment' => 'nullable|file|max:10240',
        ]);

        // Non-admin hanya boleh membuat pesan baru lewat menu komplain (ditujukan ke Admin)
        if (!$isReply && $user->role !== 'admin' && ($data['type'] ?? 'chat') !== 'complaint') {
            abort(403, 'Hanya Admin yang dapat membuat pesan baru.');
        }

        // Validasi kepemilikan order untuk non-admin
        if (!empty($data['order_id']) && $user->role !== 'admin') {
            $allowedOrderIds = $this->userOrders($user)->pluck('id')->all();
            if (!in_array((int) $data['order_id'], $allowedOrderIds, true)) {
                abort(403, 'Pesanan bukan milik Anda.');
            }
        }

        $attachmentPath = null;
        $attachmentName = null;
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $attachmentPath = $file->store('messages/attachments', 'public');
            $attachmentName = $file->getClientOriginalName();
        }

        if ($isReply) {
            $parent = Message::whereNull('parent_id')->findOrFail($data['parent_id']);
            abort_unless($this->canAccessThread($user, $parent), 403);

            $recipientId = $user->role === 'admin'
                ? ($parent->sender_id === $user->id ? $parent->recipient_id : $parent->sender_id)
                : null;

            Message::create([
                'parent_id' => $parent->id,
                'sender_id' => $user->id,
                'recipient_id' => $recipientId,
                'order_id' => $parent->order_id,
                'type' => $parent->type,
                'subject' => 'Re: ' . $parent->subject,
                'body' => $data['body'],
                'attachment_path' => $attachmentPath,
                'attachment_name' => $attachmentName,
            ]);

            return redirect()->route('lembar.messages.show', $parent->id)->with('success', 'Balasan terkirim.');
        }

        $isBroadcast = $user->role === 'admin' && ($data['recipient_id'] ?? '') === 'all';
        $recipientId = ($user->role === 'admin' && !$isBroadcast && !empty($data['recipient_id']))
            ? (int) $data['recipient_id']
            : null;

        $msg = Message::create([
            'sender_id' => $user->id,
            'recipient_id' => $recipientId,
            'order_id' => $data['order_id'] ?? null,
            'type' => $user->role === 'admin' ? ($data['type'] ?? 'chat') : 'complaint',
            'is_broadcast' => $isBroadcast,
            'subject' => $data['subject'],
            'body' => $data['body'],
            'attachment_path' => $attachmentPath,
            'attachment_name' => $attachmentName,
        ]);

        if ($request->input('redirect_to') === 'complaints') {
            return redirect()->route('lembar.complaints.index')->with('success', 'Komplain berhasil dikirim ke Admin.');
        }

        return redirect()->route('lembar.messages.show', $msg->id)->with('success', 'Pesan berhasil dikirim.');
    }

    public function complaints()
    {
        $user = Auth::user();
        $orders = $this->userOrders($user);
        $complaints = Message::with(['order', 'replies'])
            ->whereNull('parent_id')
            ->where('type', 'complaint')
            ->where('sender_id', $user->id)
            ->latest()
            ->get();

        return view('lembar.complaints.index', compact('complaints', 'orders', 'user'));
    }
}
