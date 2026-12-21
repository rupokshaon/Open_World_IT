@extends('layouts.admin')

@section('title', 'Contact Messages - Future Digital IT')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4">📩 Contact Messages</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($contacts->count())
        <div class="table-responsive shadow rounded bg-white p-3">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Country</th>
                        <th>Phone</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($contacts as $contact)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $contact->name }}</td>
                            <td>{{ $contact->email }}</td>
                            <td>{{ $contact->country }}</td>
                            <td>{{ $contact->phone }}</td>
                            <td>{{ $contact->created_at->format('d M, Y h:i A') }}</td>
                            <td>
                                <button class="btn btn-sm btn-info viewBtn" data-id="{{ $contact->id }}">
                                    View
                                </button>
                                <form action="{{ route('admin.contacts.destroy', $contact->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure to delete this message?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $contacts->links() }}
        </div>
    @else
        <div class="alert alert-info">No contact messages found yet.</div>
    @endif
</div>

<!-- 🔹 Modal -->
<div class="modal fade" id="viewModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Message Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p><b>Name:</b> <span id="modalName"></span></p>
        <p><b>Email:</b> <span id="modalEmail"></span></p>
        <p><b>Country:</b> <span id="modalCountry"></span></p>
        <p><b>Phone:</b> <span id="modalPhone"></span></p>
        <p><b>Message:</b> <span id="modalMessage"></span></p>
        <p><b>Date:</b> <span id="modalDate"></span></p>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".viewBtn").forEach(btn => {
        btn.addEventListener("click", function () {
            let id = this.getAttribute("data-id");
            fetch(`/admin/contacts/${id}`)
                .then(res => res.json())
                .then(data => {
                    document.getElementById("modalName").innerText = data.name;
                    document.getElementById("modalEmail").innerText = data.email;
                    document.getElementById("modalCountry").innerText = data.country;
                    document.getElementById("modalPhone").innerText = data.phone;
                    document.getElementById("modalMessage").innerText = data.message;
                    document.getElementById("modalDate").innerText = new Date(data.created_at).toLocaleString();
                    new bootstrap.Modal(document.getElementById("viewModal")).show();
                });
        });
    });
});
</script>
@endpush

<style>
.table td, .table th {
    vertical-align: middle;
}
</style>
