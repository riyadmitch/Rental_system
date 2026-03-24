<x-app-layout>
    <div class="page-title">Edit Property</div>

    <div class="card">
        @if($errors->any())
            <div class="alert-error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('properties.update', $property->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label>Property Name</label>
                <input type="text" name="name" value="{{ $property->name }}">
            </div>

            <div class="mb-4">
                <label>Location</label>
                <input type="text" name="location" value="{{ $property->location }}">
            </div>

            <div class="mb-4">
                <label>Pochi la Biashara Number</label>
                <input type="text" name="pochi_number" value="{{ $property->pochi_number }}">
            </div>

            <button type="submit" class="btn-primary">Update Property</button>
            <a href="{{ route('properties.index') }}" class="btn-secondary">Cancel</a>
        </form>
    </div>
</x-app-layout>