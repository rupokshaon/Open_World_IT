@extends('layouts.admin')

@section('title', 'Appointments - Future Digital IT')

@section('content')
<div class="container">
    <h2 class="mb-4">Appointments</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Date & Time</th>
                <th>Name</th>
                <th>Email</th>
                <th>Notes</th>
                <th>Created At</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        @forelse($appointments as $appointment)
            <tr>
                <td>{{ $appointment->id }}</td>
                <td>{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('d M Y, h:i A') }}</td>
                <td>{{ $appointment->name }}</td>
                <td>{{ $appointment->email }}</td>
                <td>{{ $appointment->notes }}</td>
                <td>{{ $appointment->created_at->format('d M Y h:i A') }}</td>
                <td>
                    <!-- View Button -->
                    <button class="btn btn-info btn-sm viewBtn" data-id="{{ $appointment->id }}">
                        View
                    </button>

                    <!-- Delete Form -->
                    <form action="{{ route('admin.appointments.destroy', $appointment->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this appointment?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="text-center">No appointments found.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    {{ $appointments->links() }}
</div>

<!-- Appointment Details Modal -->
<div class="modal fade" id="appointmentModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Appointment Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p><strong>Date & Time:</strong> <span id="modalDate"></span></p>
        <p><strong>Name:</strong> <span id="modalName"></span></p>
        <p><strong>Email:</strong> <span id="modalEmail"></span></p>
        <p><strong>Notes:</strong> <span id="modalNotes"></span></p>
        <p><strong>Created At:</strong> <span id="modalCreated"></span></p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
    const viewBtns = document.querySelectorAll(".viewBtn");
    const modal = new bootstrap.Modal(document.getElementById("appointmentModal"));

    viewBtns.forEach(btn => {
        btn.addEventListener("click", function () {
            let id = this.getAttribute("data-id");

            fetch(`/admin/appointments/${id}`)
                .then(res => res.json())
                .then(data => {
                    document.getElementById("modalDate").innerText = new Date(data.appointment_time).toLocaleString();
                    document.getElementById("modalName").innerText = data.name;
                    document.getElementById("modalEmail").innerText = data.email;
                    document.getElementById("modalNotes").innerText = data.notes ?? 'N/A';
                    document.getElementById("modalCreated").innerText = new Date(data.created_at).toLocaleString();
                    modal.show();
                });
        });
    });
});
</script>
@endpush
