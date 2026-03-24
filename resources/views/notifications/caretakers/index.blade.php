<x-app-layout>
    <div class="page-title">Caretakers</div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
            <h3>All Caretakers</h3>
            <a href="{{ route('caretakers.create') }}" class="btn-primary">+ Add Caretaker</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Registered On</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($caretakers as $caretaker)
                <tr>
                    <td>{{ $caretaker->name }}</td>
                    <td>{{ $caretaker->email }}</td>
                    <td>{{ $caretaker->created_at->format('d M Y') }}</td>
                    <td>
                        <form action="{{ route('caretakers.destroy', $caretaker->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger" onclick="return confirm('Remove this caretaker?')">Remove</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align:center; color:#888;">No caretakers yet</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>