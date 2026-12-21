@extends('admin.layouts.app')
@section('title', 'Messages')
@section('page-title', 'Client Inquiries')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
    <div>
        <div class="font-mono text-[11px] text-outline tracking-widest uppercase mb-1">CRM</div>
        <h1 class="font-display font-bold text-xl sm:text-2xl text-primary">Client Inquiries</h1>
    </div>
    @if($unreadCount > 0)
    <span class="badge-unread text-xs font-mono px-3 py-1.5 rounded-full self-start sm:self-auto">
        {{ $unreadCount }} unread {{ $unreadCount === 1 ? 'message' : 'messages' }}
    </span>
    @endif
</div>

<div class="admin-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="admin-table w-full min-w-[700px]">
            <thead>
                <tr>
                    <th>Status</th>
                    <th>Sender</th>
                    <th>Contact</th>
                    <th>Message</th>
                    <th>Received</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($messages as $message)
                <tr class="{{ !$message->is_read ? 'bg-metallic-start/[0.04]' : '' }}">
                    <td>
                        <span class="{{ $message->is_read ? 'badge-read' : 'badge-unread' }} text-[10px] font-mono px-2.5 py-0.5 rounded-full">
                            {{ $message->is_read ? 'Read' : 'New' }}
                        </span>
                    </td>
                    <td class="font-medium text-primary whitespace-nowrap">{{ $message->name }}</td>
                    <td>
                        <div class="text-xs">{{ $message->email }}</div>
                        @if($message->phone)
                        <div class="font-mono text-[11px] text-outline">{{ $message->phone }}</div>
                        @endif
                    </td>
                    <td class="max-w-[220px] truncate text-on-surface-var">{{ Str::limit($message->message, 50) }}</td>
                    <td class="whitespace-nowrap"><span class="font-mono text-xs text-outline">{{ $message->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</span></td>
                    <td class="text-right">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('admin.messages.show', $message) }}" class="btn-edit">Open</a>
                            <button
                                type="button"
                                class="btn-danger"
                                data-url="{{ route('admin.messages.destroy', $message) }}"
                                data-message='Delete message from "{{ $message->name }}"? This action cannot be undone.'
                                onclick="confirmDelete(this.dataset.url, this.dataset.message)">
                                Delete
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-10 text-outline text-sm">
                        No client inquiries received yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($messages->hasPages())
<div class="mt-5 pagination">
    {{ $messages->links() }}
</div>
@endif
@endsection
