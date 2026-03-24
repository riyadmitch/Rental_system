<x-app-layout>
    <div class="page-title">Name Your Houses - {{ $property->name }}</div>

    <div class="card">
        <p style="color: #666; margin-bottom: 20px;">You are adding <strong>{{ $numHouses }}</strong> houses to <strong>{{ $property->name }}</strong>. Give each house a number/name and set its rent amount.</p>

        <form action="{{ route('properties.storeHouses') }}" method="POST">
            @csrf

            @for($i = 0; $i < $numHouses; $i++)
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px; padding: 15px; background: #fff5f0; border-radius: 8px;">
                <div>
                    <label>House {{ $i + 1 }} Number/Name</label>
                    <input type="text" name="house_numbers[]" placeholder="e.g A{{ $i + 1 }}, Room {{ $i + 1 }}" required>
                </div>
                <div>
                    <label>Rent Amount (Ksh)</label>
                    <input type="number" name="rent_amounts[]" value="{{ $rentAmount }}" required>
                </div>
            </div>
            @endfor

            <button type="submit" class="btn-primary">Save All Houses</button>
            <a href="{{ route('properties.index') }}" class="btn-secondary">Cancel</a>
        </form>
    </div>
</x-app-layout>