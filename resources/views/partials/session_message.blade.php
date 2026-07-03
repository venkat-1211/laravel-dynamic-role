<!-- Success Message -->
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show fade-out" role="alert" id="successAlert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif