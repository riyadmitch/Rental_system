<x-app-layout>
    <div class="page-title">Edit House</div>
    <div class="card">
        @if($errors->any())
            <div class="alert-error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif
        <form action="{{ route('houses.update', $house->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label>Property</label>
                <select name="property_id">
                    <option value="">-- Select Property --</option>
                    @foreach($properties as $property)
                        <option value="{{ $property->id }}" {{ $house->property_id == $property->id ? 'selected' : '' }}>
                            {{ $property->name }} - {{ $property->location }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-4">
                <label>House Number</label>
                <input type="text" name="house_number" value="{{ $house->house_number }}">
            </div>
            <div class="mb-4">
                <label>Monthly Rent Amount (Ksh)</label>
                <input type="number" name="rent_amount" value="{{ $house->rent_amount }}">
            </div>
            <div class="mb-4">
                <label>Deposit Amount (Ksh)</label>
                <input type="number" name="deposit_amount" value="{{ $house->deposit_amount }}">
                <small style="color:#888; font-size:12px;">Deposit paid once by tenant on move-in day</small>
            </div>
            <div class="mb-4">
                <label>Status</label>
                <select name="status">
                    <option value="vacant" {{ $house->status == 'vacant' ? 'selected' : '' }}>Vacant</option>
                    <option value="occupied" {{ $house->status == 'occupied' ? 'selected' : '' }}>Occupied</option>
                </select>
            </div>
            <button type="submit" class="btn-primary">Update House</button>
            <a href="{{ route('houses.index') }}" class="btn-secondary">Cancel</a>
        </form>
    </div>
</x-app-layout>