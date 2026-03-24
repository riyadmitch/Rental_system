<x-app-layout>
    <div class="page-title">Register New Tenant</div>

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
            <p style="color:#2e7d32; font-size:14px;">A password will be automatically generated and sent to the tenant's email along with a welcome message including their house and payment details.</p>
        </div>

        <form action="{{ route('tenants.store') }}" method="POST">
            @csrf

            <div class="grid-2">
                <div class="mb-4">
                    <label>Full Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g John Doe">
                </div>
                <div class="mb-4">
                    <label>Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="e.g john@email.com">
                </div>
            </div>

            <div class="grid-2">
                <div class="mb-4">
                    <label>National ID Number</label>
                    <input type="text" name="national_id" value="{{ old('national_id') }}" placeholder="e.g 12345678">
                </div>
                <div class="mb-4">
                    <label>Phone Number</label>
                    <input type="text" name="phone_number" value="{{ old('phone_number') }}" placeholder="e.g 0712345678">
                </div>
            </div>

            <div class="mb-4">
                <label>Move In Date</label>
                <input type="date" name="move_in_date" value="{{ old('move_in_date') }}">
            </div>

            <div class="mb-4">
                <label>Step 1 - Select Property</label>
                <select id="property-select" onchange="loadHouses(this)" style="width:100%;">
                    <option value="">-- Select Property --</option>
                    @foreach($properties as $property)
                        <option value="{{ $property['id'] }}">
                            {{ $property['name'] }} - {{ $property['location'] }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4" id="house-section" style="display:none;">
                <label>Step 2 - Select Vacant House</label>
                <select name="house_id" id="house-select" onchange="showHouseInfo(this)" style="width:100%;">
                    <option value="">-- Select House --</option>
                </select>
            </div>

            <div id="house-info" style="display:none; background:#fff5f0; border:1px solid #ff6b35; border-radius:10px; padding:16px; margin-bottom:20px;">
                <h3 style="color:#ff6b35; margin-bottom:12px; font-size:15px;">Selected Property & House</h3>
                <div class="grid-2">
                    <div>
                        <p style="font-size:13px; color:#555; margin-bottom:6px;"><strong>Property:</strong> <span id="info-property"></span></p>
                        <p style="font-size:13px; color:#555; margin-bottom:6px;"><strong>Location:</strong> <span id="info-location"></span></p>
                        <p style="font-size:13px; color:#555;"><strong>Pochi Number:</strong> <span id="info-pochi"></span></p>
                    </div>
                    <div>
                        <p style="font-size:13px; color:#555; margin-bottom:6px;"><strong>House Number:</strong> <span id="info-house"></span></p>
                        <p style="font-size:13px; color:#555; margin-bottom:6px;"><strong>Monthly Rent:</strong> Ksh <span id="info-rent"></span></p>
                        <p style="font-size:13px; color:#555;"><strong>Deposit:</strong> Ksh <span id="info-deposit"></span></p>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn-primary">&#128231; Register & Send Credentials</button>
            <a href="{{ route('tenants.index') }}" class="btn-secondary">Cancel</a>
        </form>
    </div>

    <script>
        const allHouses = {!! json_encode($housesJson) !!};

        function loadHouses(select) {
            const propertyId = parseInt(select.value);
            const houseSelect = document.getElementById('house-select');
            const houseSection = document.getElementById('house-section');
            const houseInfo = document.getElementById('house-info');

            houseSelect.innerHTML = '<option value="">-- Select House --</option>';
            houseInfo.style.display = 'none';

            if (!propertyId) {
                houseSection.style.display = 'none';
                return;
            }

            const filtered = allHouses.filter(h => h.property_id === propertyId);
            filtered.forEach(h => {
                const opt = document.createElement('option');
                opt.value = h.id;
                opt.text = 'House ' + h.house_number + ' - Ksh ' + h.rent + '/mo';
                opt.dataset.property = h.property_name;
                opt.dataset.location = h.location;
                opt.dataset.pochi = h.pochi;
                opt.dataset.house = h.house_number;
                opt.dataset.rent = h.rent;
                opt.dataset.deposit = h.deposit;
                houseSelect.appendChild(opt);
            });

            houseSection.style.display = 'block';
        }

        function showHouseInfo(select) {
            const option = select.options[select.selectedIndex];
            const info = document.getElementById('house-info');
            if (select.value) {
                document.getElementById('info-property').textContent = option.dataset.property;
                document.getElementById('info-location').textContent = option.dataset.location;
                document.getElementById('info-pochi').textContent = option.dataset.pochi;
                document.getElementById('info-house').textContent = option.dataset.house;
                document.getElementById('info-rent').textContent = option.dataset.rent;
                document.getElementById('info-deposit').textContent = option.dataset.deposit;
                info.style.display = 'block';
            } else {
                info.style.display = 'none';
            }
        }
    </script>
</x-app-layout>