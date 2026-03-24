<x-app-layout>
    <div class="page-title">Tenants</div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 10px;">
            <h3>All Tenants</h3>
            <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                <input type="text" id="tenant-search" placeholder="Search name, phone, house, property..." onkeyup="searchTenants()" style="width: 260px;">
                <form action="{{ route('tenants.remindAll') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn-warning" onclick="return confirm('Send rent reminders to all unpaid tenants?')">Send All Reminders</button>
                </form>
                <a href="{{ route('tenants.create') }}" class="btn-primary">+ Register Tenant</a>
            </div>
        </div>

        <table id="tenants-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>House</th>
                    <th>Property</th>
                    <th>Move In</th>
                    <th>Vacate Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="tenants-body">
                @forelse($tenants as $tenant)
                <tr class="tenant-row">
                    <td>
                        <strong>{{ $tenant->user->name }}</strong><br>
                        <span style="font-size: 12px; color: #aaa;">{{ $tenant->user->email }}</span>
                    </td>
                    <td>{{ $tenant->phone_number }}</td>
                    <td>{{ $tenant->house->house_number }}</td>
                    <td>{{ $tenant->house->property->name }}</td>
                    <td>{{ \Carbon\Carbon::parse($tenant->move_in_date)->format('d M Y') }}</td>
                    <td>
                        @if($tenant->vacate_date)
                            @php $daysLeft = now()->diffInDays(\Carbon\Carbon::parse($tenant->vacate_date), false); @endphp
                            <span style="color: {{ $daysLeft <= 7 ? '#c62828' : ($daysLeft <= 14 ? '#f57f17' : '#555') }}; font-size: 13px; font-weight: 600;">
                                {{ \Carbon\Carbon::parse($tenant->vacate_date)->format('d M Y') }}<br>
                                <span style="font-weight: 400; font-size: 12px;">({{ $daysLeft }} days)</span>
                            </span>
                        @else
                            <span style="color: #aaa; font-size: 13px;">Not set</span>
                        @endif
                    </td>
                    <td style="white-space: nowrap;">
                        <a href="{{ route('tenants.show', $tenant->id) }}" class="btn-warning" style="margin-right: 4px;">View</a>

                        <form action="{{ route('tenants.reminder', $tenant->id) }}" method="POST" style="display:inline; margin-right: 4px;">
                            @csrf
                            <button type="submit" class="btn-success" onclick="return confirm('Send rent reminder to {{ $tenant->user->name }}?')">Remind</button>
                        </form>

                        <button class="btn-warning" style="margin-right: 4px;" onclick="showVacateForm({{ $tenant->id }})">Vacate</button>
                        <div id="vacate-form-{{ $tenant->id }}" style="display:none; margin-top: 8px;">
                            <form action="{{ route('tenants.vacate', $tenant->id) }}" method="POST">
                                @csrf
                                <input type="date" name="vacate_date" required
                                    min="{{ now()->addDays(1)->format('Y-m-d') }}"
                                    style="width: 140px; padding: 4px 8px !important; font-size: 12px;">
                                <button type="submit" class="btn-danger" style="font-size: 12px; padding: 4px 10px;"
                                    onclick="return confirm('Send vacate notice to {{ $tenant->user->name }}?')">Send Notice</button>
                            </form>
                        </div>

                        <form action="{{ route('tenants.destroy', $tenant->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger" onclick="return confirm('Remove {{ $tenant->user->name }}? This cannot be undone.')">Remove</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align:center; color:#888; padding: 40px;">No tenants registered yet</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <p id="no-results" style="display:none; text-align:center; color:#aaa; padding: 20px;">No tenants match your search.</p>
    </div>

    <script>
        function searchTenants() {
            const search = document.getElementById('tenant-search').value.toLowerCase();
            const rows = document.querySelectorAll('.tenant-row');
            let visibleCount = 0;
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                if (text.includes(search)) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });
            document.getElementById('no-results').style.display = visibleCount === 0 ? 'block' : 'none';
        }

        function showVacateForm(tenantId) {
            const form = document.getElementById('vacate-form-' + tenantId);
            form.style.display = form.style.display === 'none' ? 'block' : 'none';
        }
    </script>
</x-app-layout>