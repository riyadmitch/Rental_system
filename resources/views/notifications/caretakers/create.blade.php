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

        <form action="{{ route('caretakers.store') }}" method="POST">
            @csrf

            <div class="grid-2">
                <div class="mb-4">
                    <label>Full Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g John Doe">
                </div>
                <div class="mb-4">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="e.g john@gmail.com">
                </div>
            </div>

            <div class="grid-2">
                <div class="mb-4">
                    <label>Phone Number</label>
                    <input type="text" name="phone_number" value="{{ old('phone_number') }}" placeholder="e.g 0712345678">
                </div>
                <div class="mb-4">
                    <label>National ID Number</label>
                    <input type="text" name="national_id" value="{{ old('national_id') }}" placeholder="e.g 12345678">
                </div>
            </div>

            <div class="grid-2">
                <div class="mb-4">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Min 6 characters">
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
            </div>

            <button type="submit" class="btn-primary">Save Caretaker</button>
            <a href="{{ route('caretakers.index') }}" class="btn-secondary">Cancel</a>
        </form>
    </div>
</x-app-layout>