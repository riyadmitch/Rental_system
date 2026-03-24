<x-app-layout>
    <div class="page-title">Notifications</div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
            <h3>All Notifications</h3>
            <form action="{{ route('notifications.readAll') }}" method="POST">
                @csrf
                <button type="submit" class="btn-secondary">Mark All as Read</button>
            </form>
        </div>

        @forelse($notifications as $notification)
        <div style="padding: 15px; border-bottom: 1px solid #f0f0f0; background: {{ $notification->is_read ? 'white' : '#fff5f0' }}; border-left: 4px solid {{ $notification->is_read ? '#ddd' : '#ff6b35' }}; margin-bottom: 8px; border-radius: 8px;">
            <div style="display: flex; justify-content: space-between; align-items: start;">
                <div>
                    <p style="font-size: 15px; font-weight: 600; color: #333;">
                        @if(!$notification->is_read)
                            <span style="background: #ff6b35; color: white; font-size: 11px; padding: 2px 8px; border-radius: 50px; margin-right: 8px;">NEW</span>
                        @endif
                        {{ $notification->title }}
                    </p>
                    <p style="font-size: 13px; color: #666; margin-top: 5px;">{{ $notification->message }}</p>
                    <p style="font-size: 12px; color: #aaa; margin-top: 5px;">{{ $notification->created_at->diffForHumans() }}</p>
                </div>
                <div style="display: flex; gap: 8px;">
                    @if(!$notification->is_read)
                        <form action="{{ route('notifications.read', $notification->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-success">Mark Read</button>
                        </form>
                    @endif
                    <form action="{{ route('notifications.destroy', $notification->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-danger" onclick="return confirm('Delete this notification?')">Delete</button>
                    </form>
                </div>
            </div>
        </div>
        @empty
            <p style="text-align: center; color: #888; padding: 40px;">No notifications yet</p>
        @endforelse
    </div>
</x-app-layout>