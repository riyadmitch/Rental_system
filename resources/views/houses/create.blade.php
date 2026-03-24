<x-app-layout>
    <div class="page-title">Add New House</div>

    <div class="card">
        @if($errors->any())
            <div class="alert-error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('houses.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label>Property</label>
                <select name="property_id">
                    <option value="">-- Select Property --</option>
                    @foreach($properties as $property)
                        <option value="{{ $property->id }}" {{ old('property_id') == $property->id ? 'selected' : '' }}>
                            {{ $property->name }} - {{ $property->location }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label>House Number</label>
                <input type="text" name="house_number" value="{{ old('house_number') }}" placeholder="e.g A1, B2, 101">
            </div>

            <div class="mb-4">
                <label>Monthly Rent Amount (Ksh)</label>
                <input type="number" name="rent_amount" value="{{ old('rent_amount') }}" placeholder="e.g 10000">
            </div>

            <div class="mb-4">
                <label>Deposit Amount (Ksh)</label>
                <input type="number" name="deposit_amount" value="{{ old('deposit_amount') }}" placeholder="e.g 10000">
                <small style="color:#888; font-size:12px;">Deposit is paid once by tenant on move-in day together with first month rent</small>
            </div>

            <button type="submit" class="btn-primary">Save House</button>
            <a href="{{ route('houses.index') }}" class="btn-secondary">Cancel</a>
        </form>
    </div>
</x-app-layout>