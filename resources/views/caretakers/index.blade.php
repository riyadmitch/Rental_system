<x-app-layout>
    <div class="page-title">Caretakers</div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 10px;">
            <h2 style="font-size: 18px; font-weight: 600;">All Caretakers</h2>
            <a href="{{ route('caretakers.create') }}" class="btn-primary">+ Add Caretaker</a>
        </div>

        @if($caretakers->isEmpty())
            <p style="text-align: center; color: #aaa; padding: 40px;">No caretakers added yet.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>National ID</th>
                        <th>Assigned Property</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($caretakers as $caretaker)
                    <tr>
                        <td><strong>{{ $caretaker->name }}</strong></td>
                        <td>{{ $caretaker->email }}</td>
                        <td>{{ $caretaker->phone_number ?? 'N/A' }}</td>
                        <td>{{ $caretaker->national_id ?? 'N/A' }}</td>
                        <td>
                            @if($caretaker->property_name)
                                <span style="background: #fff5f0; color: #ff6b35; padding: 4px 10px; border-radius: 50px; font-size: 12px; font-weight: 600;">
                                    {{ $caretaker->property_name }}
                                </span>
                            @else
                                <span style="color: #aaa;">Not assigned</span>
                            @endif
                        </td>
                        <td>
                            @if($caretaker->is_active)
                                <span class="badge-paid">Active</span>
                            @else
                                <span class="badge-rejected">Suspended</span>
                            @endif
                        </td>
                        <td>{{ $caretaker->created_at->format('d M Y') }}</td>
                        <td>
                            @if($caretaker->is_active)
                                <form action="{{ route('caretakers.suspend', $caretaker->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn-warning" onclick="return confirm('Suspend {{ $caretaker->name }}?')">Suspend</button>
                                </form>
                            @else
                                <form action="{{ route('caretakers.activate', $caretaker->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn-success">Reactivate</button>
                                </form>
                            @endif
                            <form action="{{ route('caretakers.destroy', $caretaker->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger" onclick="return confirm('Remove {{ $caretaker->name }} permanently?')">Remove</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</x-app-layout>