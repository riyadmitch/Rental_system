<x-app-layout>
    <div class="page-title">Add New Caretaker</div>
    <div class="card">
        @if($errors->any())
            <div class="alert-error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div style="background:#e8f5e9; border:1px solid #a5d6a7; border-radius:8px; padding:12px; margin-bottom:20px; display:flex; align-items:center; gap:10px;">
            <span style="font-size:20px;">&#128231;</span>
            <p style="color:#2e7d32; font-size:14px;">A password will be automatically generated and sent to the caretaker's email along with a welcome message.</p>
        </div>

        <form action="{{ route('caretakers.store') }}" method="POST">
            @csrf
            <div class="grid-2">
                <div class="mb-4">
                    <label>Full Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g Jane Doe">
                </div>
                <div class="mb-4">
                    <label>Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="e.g jane@email.com">
                </div>
            </div>
            <div class="grid-2">
                <div class="mb-4">
                    <label>Phone Number</label>
                    <input type="text" name="phone_number" value="{{ old('phone_number') }}" placeholder="e.g 0712345678">
                </div>
                <div class="mb-4">
                    <label>National ID</label>
                    <input type="text" name="national_id" value="{{ old('national_id') }}" placeholder="e.g 12345678">
                </div>
            </div>
            <div class="mb-4">
                <label>Assign Property</label>
                <select name="property_name">
                    <option value="">-- Select Property --</option>
                    @foreach($properties as $property)
                        <option value="{{ $property->name }}" {{ old('property_name') == $property->name ? 'selected' : '' }}>
                            {{ $property->name }} - {{ $property->location }}
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn-primary">&#128231; Save & Send Credentials</button>
            <a href="{{ route('caretakers.index') }}" class="btn-secondary">Cancel</a>
        </form>
    </div>
</x-app-layout>