@extends('dashboard.layout.main')

@section('body')
<div class="row">
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">User Messages</h4>
                <p class="card-description">
                    View and manage messages received from the contact form.
                </p>
                
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th style="font-weight: bold; color: #333;"> # </th>
                                <th style="font-weight: bold; color: #333;"> Customer </th>
                                <th style="font-weight: bold; color: #333;"> Email </th>
                                <th style="font-weight: bold; color: #333;"> Phone </th>
                                <th style="font-weight: bold; color: #333;"> Status </th>
                                <th style="font-weight: bold; color: #333;"> Actions </th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($massages as $key => $value)
                            <tr>
                                <td> #{{ $key + 1 }} </td>
                                <td style="font-weight: 500;"> {{ $value->name }} </td>
                                <td> <a href="mailto:{{ $value->email }}" style="color: #666; text-decoration: none;">{{ $value->email }}</a> </td>
                                <td> {{ $value->phone }} </td>
                                <td>
                                    @if ($value->view === 'unread')
                                        <span class="badge status-badge" id="status-{{ $value->id }}" style="background-color: #fff3cd; color: #856404; border: 1px solid #ffeeba; font-size: 0.85rem; padding: 5px 10px; border-radius: 4px; font-weight: 500;">unread</span>
                                    @else
                                        <span class="badge status-badge" id="status-{{ $value->id }}" style="background-color: #e6f0ff; color: #0d6efd; border: 1px solid #cce5ff; font-size: 0.85rem; padding: 5px 10px; border-radius: 4px; font-weight: 500;">read</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <button class="btn btn-outline-secondary btn-sm btn-view-message" 
                                                data-id="{{ $value->id }}" 
                                                data-name="{{ $value->name }}" 
                                                data-message="{{ $value->message }}"
                                                style="padding: 5px 15px; border: 1px solid #ccc; background-color: #fff; color: #333; border-radius: 4px; font-size: 0.85rem;">
                                            View
                                        </button>
                                        
                                        <form action="{{ route('massage.destroy', $value->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this message?');" style="margin: 0;">
                                            @csrf
                                            @method('delete')
                                            <button class="btn btn-danger btn-sm" style="padding: 5px 10px; border-radius: 4px; font-size: 0.85rem;">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">No messages found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Message Details Modal -->
<div class="modal fade" id="messageModal" tabindex="-1" aria-labelledby="messageModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="messageModalLabel" style="font-size: 1.25rem;">Message from : <span id="modalSender" class="font-weight-bold"></span></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" style="min-height: 100px; font-size: 1.1rem; padding: 25px; color: #333;">
        <p id="modalMessageContent" style="white-space: pre-wrap; line-height: 1.6;"></p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="background-color: #6c757d; border-color: #6c757d; color: #fff; padding: 8px 20px; border-radius: 4px;">Close</button>
        <button type="button" class="btn btn-primary" data-bs-dismiss="modal" style="background-color: #0d6efd; border-color: #0d6efd; color: #fff; padding: 8px 20px; border-radius: 4px;">Save changes</button>
      </div>
    </div>
  </div>
</div>

<!-- JavaScript to Handle View Modal & Mark as Read -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.btn-view-message').forEach(function(button) {
        button.addEventListener('click', function() {
            var id = this.getAttribute('data-id');
            var name = this.getAttribute('data-name');
            var message = this.getAttribute('data-message');
            
            // Populate modal data
            document.getElementById('modalSender').textContent = name;
            document.getElementById('modalMessageContent').textContent = message;
            
            // Show the Bootstrap modal
            var modalEl = document.getElementById('messageModal');
            var modal = bootstrap.Modal.getInstance(modalEl);
            if (!modal) {
                modal = new bootstrap.Modal(modalEl);
            }
            modal.show();
            
            // Send AJAX request to mark the message as read if it is currently 'unread'
            var statusBadge = document.getElementById('status-' + id);
            if (statusBadge && statusBadge.textContent.trim() === 'unread') {
                var xhr = new XMLHttpRequest();
                xhr.open('POST', '{{ url("dashboard/massage") }}/' + id + '/mark-read', true);
                xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                xhr.setRequestHeader('X-CSRF-TOKEN', '{{ csrf_token() }}');
                
                xhr.onreadystatechange = function() {
                    if (xhr.readyState === XMLHttpRequest.DONE && xhr.status === 200) {
                        var response = JSON.parse(xhr.responseText);
                        if (response.success) {
                            // Update status badge design to match 'read' state
                            statusBadge.textContent = 'read';
                            statusBadge.style.backgroundColor = '#e6f0ff';
                            statusBadge.style.color = '#0d6efd';
                            statusBadge.style.borderColor = '#cce5ff';
                        }
                    }
                };
                xhr.send('_token={{ csrf_token() }}');
            }
        });
    });
});
</script>
@endsection
