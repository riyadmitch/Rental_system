<x-app-layout>
    <div class="page-title">My Properties</div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 10px;">
        <form method="GET" action="{{ route('properties.index') }}" style="display: flex; gap: 10px;">
            <input type="text" name="search" value="{{ $search }}" placeholder="Search by name or location..." style="width: 280px;">
            <button type="submit" class="btn-primary" style="padding: 8px 20px;">Search</button>
            @if($search)
                <a href="{{ route('properties.index') }}" class="btn-secondary" style="padding: 8px 20px;">Clear</a>
            @endif
        </form>
        <a href="{{ route('properties.create') }}" class="btn-primary">+ Add Property</a>
    </div>

    @forelse($properties as $property)
    <div class="card" style="margin-bottom: 30px;">

        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px; flex-wrap: wrap; gap: 10px;">
            <div>
                <h2 style="font-size: 20px; font-weight: 700; color: #ff6b35;">{{ $property->name }}</h2>
                <p style="color: #666; font-size: 14px; margin-top: 4px;">
                    &#128205; {{ $property->location }} &nbsp;&nbsp;
                    &#128241; Pochi: {{ $property->pochi_number }}
                </p>
                <p style="color: #888; font-size: 13px; margin-top: 4px;">
                    {{ $property->houses->count() }} Houses &nbsp;|&nbsp;
                    <span style="color: #2e7d32;">{{ $property->houses->where('status', 'occupied')->count() }} Occupied</span> &nbsp;|&nbsp;
                    <span style="color: #f57f17;">{{ $property->houses->where('status', 'vacant')->count() }} Vacant</span>
                </p>
                @php
                    $caretaker = $caretakers->where('property_name', $property->name)->first();
                @endphp
                @if($caretaker)
                <p style="font-size: 13px; margin-top: 6px; color: #555;">
                    &#128100; Caretaker: <strong>{{ $caretaker->name }}</strong>
                    &nbsp; &#128241; {{ $caretaker->phone_number ?? 'N/A' }}
                    &nbsp; &#9993; {{ $caretaker->email }}
                </p>
                @else
                <p style="font-size: 13px; margin-top: 6px; color: #aaa;">No caretaker assigned</p>
                @endif
            </div>
            <div style="display: flex; gap: 8px;">
                <a href="{{ route('properties.edit', $property->id) }}" class="btn-warning">Edit</a>
                <form action="{{ route('properties.destroy', $property->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-danger" onclick="return confirm('Delete {{ $property->name }}?')">Delete</button>
                </form>
            </div>
        </div>

        @if($property->houses->isEmpty())
            <p style="color: #aaa; text-align: center; padding: 20px;">No houses added yet. <a href="{{ route('houses.create') }}" style="color: #ff6b35;">Add House</a></p>
        @else
            <h3 style="font-size: 15px; font-weight: 600; margin-bottom: 12px; color: #555; border-bottom: 1px solid #f0f0f0; padding-bottom: 8px;">Houses</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 12px;">
                @foreach($property->houses as $house)
                <div style="border: 1px solid #f0f0f0; border-radius: 10px; padding: 14px; background: {{ $house->status == 'occupied' ? '#f0fff4' : '#fffbf0' }}; border-left: 3px solid {{ $house->status == 'occupied' ? '#2e7d32' : '#f57f17' }};">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                        <strong style="font-size: 15px;">{{ $house->house_number }}</strong>
                        @if($house->status == 'occupied')
                            <span class="badge-paid">Occupied</span>
                        @else
                            <span class="badge-pending">Vacant</span>
                        @endif
                    </div>
                    <p style="font-size: 13px; color: #555; margin-bottom: 4px;">Ksh {{ number_format($house->rent_amount) }}/mo</p>
                    @if($house->tenant)
                        <p style="font-size: 12px; color: #2e7d32;">&#128100; {{ $house->tenant->user->name ?? 'N/A' }}</p>
                    @else
                        <p style="font-size: 12px; color: #aaa;">No tenant</p>
                    @endif
                    <div style="margin-top: 8px;">
                        <a href="{{ route('houses.edit', $house->id) }}" class="btn-warning" style="font-size: 12px; padding: 4px 10px;">Edit</a>
                    </div>
                </div>
                @endforeach
            </div>
        @endif

        <div style="margin-top: 15px;">
            <a href="{{ route('houses.create') }}" style="color: #ff6b35; font-size: 13px;">+ Add House to this property</a>
        </div>
    </div>
    @empty
        <div class="card" style="text-align: center; padding: 60px;">
            <p style="color: #aaa; font-size: 16px;">No properties found.</p>
            <a href="{{ route('properties.create') }}" class="btn-primary" style="margin-top: 15px; display: inline-block;">+ Add Your First Property</a>
        </div>
    @endforelse
</x-app-layout>