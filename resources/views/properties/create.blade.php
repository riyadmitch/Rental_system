<x-app-layout>
    <div class="page-title">Add New Property</div>

    <div class="card">
        @if($errors->any())
            <div class="alert-error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('properties.store') }}" method="POST">
            @csrf

            <div class="grid-2">
                <div class="mb-4">
                    <label>Property Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g Sunshine Apartments">
                </div>

                <div class="mb-4">
                    <label>Location</label>
                    <input type="text" name="location" value="{{ old('location') }}" placeholder="e.g Nairobi, Westlands">
                </div>
            </div>

            <div class="grid-2">
                <div class="mb-4">
                    <label>Pochi la Biashara Number</label>
                    <input type="text" name="pochi_number" value="{{ old('pochi_number') }}" placeholder="e.g 0712345678">
                    <small style="color: #888; font-size: 12px;">M-Pesa number tenants send rent to</small>
                </div>

                <div class="mb-4">
                    <label>Number of Houses</label>
                    <input type="number" name="num_houses" value="{{ old('num_houses') }}" placeholder="e.g 10" min="1" max="100">
                    <small style="color: #888; font-size: 12px;">You will name each house in the next step</small>
                </div>
            </div>

            <div class="mb-4">
                <label>Monthly Rent Amount per House (Ksh)</label>
                <input type="number" name="rent_amount" value="{{ old('rent_amount') }}" placeholder="e.g 10000">
                <small style="color: #888; font-size: 12px;">You can change individual house rent amounts later</small>
            </div>

            <button type="submit" class="btn-primary">Next: Name the Houses &rarr;</button>
            <a href="{{ route('properties.index') }}" class="btn-secondary">Cancel</a>
        </form>
    </div>
</x-app-layout>