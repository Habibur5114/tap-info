<div class="container-fluid pt-3">
    <div class="container-fluid">

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mx-3" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row">
            @include('user.whatsappstore.parts.sidebar')

            <div class="col-md-9 col-lg-10 p-4">
                <div class="container py-5">
                    <table class="table align-middle mb-0 bg-white">
                        <thead class="bg-light">
                            <tr>
                                <th>ORDER ID</th>
                                <th>NAME</th>
                                <th>PHONE</th>
                                <th>STATUS</th>
                                <th>ORDER DATE</th>
                                <th>ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($orders as $order)
                                <tr @if ($loop->odd) class="bg-light" @endif>
                                    <td>
                                        <span class="badge bg-primary rounded-pill px-3 py-2 text-uppercase">{{ $order['order_id'] }}</span>
                                    </td>
                                    <td>{{ $order['name'] }}</td>
                                    <td>+880 {{ $order['phone'] }}</td>
                                    <td>
                                        @php
                                            $statusClass = match ($order['status']) {
                                                'Pending' => 'form-select',
                                                'Delivered' => 'text-success fw-bold',
                                                'Cancelled' => 'text-danger fw-bold',
                                                default => '',
                                            };
                                        @endphp

                                        @if ($order['status'] === 'Pending')
                                            <select class="form-select form-select-sm order-status" data-id="{{ $order['id'] }}">
                                                <option value="Pending" {{ $order['status'] == 'Pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="Delivered" {{ $order['status'] == 'Delivered' ? 'selected' : '' }}>Delivered</option>
                                                <option value="Cancelled" {{ $order['status'] == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                                            </select>
                                        @else
                                            <span class="{{ $statusClass }}">{{ $order['status'] }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-purple text-white px-3 py-2">
                                            {{ \Carbon\Carbon::parse($order['order_date'])->format('M d Y') }}
                                        </span>
                                    </td>
                                    <td>
                                        <!-- View Button -->
                                        <a href="#" class="text-primary me-2 view-order-btn" data-order='@json($order)'>
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        @if ($order['status'] !== 'Delivered')
                                            <a href="#" class="text-danger delete-order" data-id="{{ $order['id'] }}">
    <i class="fas fa-trash"></i>
</a>

                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>

    <!-- Order Details Modal -->
    <div class="modal fade" id="orderDetailsModal" tabindex="-1" aria-labelledby="orderDetailsLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Order Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p><strong>Order ID:</strong> <span id="modal-order-id"></span></p>
                    <p><strong>Name:</strong> <span id="modal-name"></span></p>
                    <p><strong>Phone:</strong> <span id="modal-phone"></span></p>
                    <p><strong>Status:</strong> <span id="modal-status"></span></p>
                    <p><strong>Order Date:</strong> <span id="modal-date"></span></p>
                    <!-- Add more fields if necessary -->
                </div>
            </div>
        </div>
    </div>

    <!-- Status Update Script -->
    <script>
        document.querySelectorAll('.order-status').forEach(select => {
            select.addEventListener('change', function () {
                const orderId = this.getAttribute('data-id');
                const newStatus = this.value;

                fetch(`/user/whatsappstore/order/${orderId}/update-status`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ status: newStatus })
                })
                .then(res => res.json())
                .then(data => {
                    alert(data.message);
                    location.reload();
                })
                .catch(err => console.error(err));
            });
        });

        // View Order Button Click Handler
        document.querySelectorAll('.view-order-btn').forEach(button => {
            button.addEventListener('click', function (e) {
                e.preventDefault();
                const order = JSON.parse(this.getAttribute('data-order'));

                document.getElementById('modal-order-id').textContent = order.order_id ?? 'N/A';
                document.getElementById('modal-name').textContent = order.name ?? 'N/A';
                document.getElementById('modal-phone').textContent = '+880 ' + order.phone ?? 'N/A';
                document.getElementById('modal-status').textContent = order.status ?? 'N/A';
                document.getElementById('modal-date').textContent = order.order_date
                    ? new Date(order.order_date).toLocaleDateString()
                    : 'N/A';

                new bootstrap.Modal(document.getElementById('orderDetailsModal')).show();
            });
        });
    </script>

    <script>
    document.querySelectorAll('.delete-order').forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault();
            const orderId = this.getAttribute('data-id');

            if (confirm("Are you sure you want to delete this order?")) {
                fetch(`/user/whatsappstore/order/${orderId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    alert(data.message);
                    location.reload();
                })
                .catch(err => console.error('Delete failed:', err));
            }
        });
    });
</script>

</div>
