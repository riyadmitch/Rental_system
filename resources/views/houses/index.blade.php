<x-app-layout>
    <div class="page-title">Houses</div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2 style="font-size: 18px; font-weight: 600;">All Houses</h2>
            <a href="{{ route('houses.create') }}" class="btn-primary">+ Add House</a>
        </div>

        @if($houses->isEmpty())
            <p style="color: #888; text-align: center; padding: 40px;">No houses found. Add your first house.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>House No.</th>
                        <th>Property</th>
                        <th>Rent (Ksh)</th>
                        <th>Status</th>
                        <th>Tenant</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($houses as $house)
                        <tr>
                            <td>{{ $house->house_number }}</td>
                            <td>{{ $house->property->name }} - {{ $house->property->location }}</td>
                            <td>{{ number_format($house->rent_amount) }}</td>
                            <td>
                                @if($house->status == 'occupied')
                                    <span class="badge-paid">Occupied</span>
                                @else
                                    <span class="badge-pending">Vacant</span>
                                @endif
                            </td>
                            <td>
                                @if($house->tenant)
                                    {{ $house->tenant->user->name ?? 'N/A' }}
                                @else
                                    <span style="color: #aaa;">No tenant</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('houses.edit', $house->id) }}" class="btn-warning">Edit</a>
                                <form action="{{ route('houses.destroy', $house->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger" onclick="return confirm('Delete this house?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</x-app-layout>