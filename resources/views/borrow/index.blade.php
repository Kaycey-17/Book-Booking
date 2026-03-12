<!DOCTYPE html>
<html>
<head>
<title>Book Borrow Log</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

</head>

<body>

<div class="container mt-4">

<h2>Book Borrow Log</h2>

@if(session('success'))
<div class="alert alert-success">
{{ session('success') }}
</div>
@endif

<a href="{{ route('borrow.create') }}" class="btn btn-primary mb-3">
Add Borrow Record
</a>

<table class="table table-bordered">

<thead>
<tr>
<th>Borrower Name</th>
<th>Book Title</th>
<th>Status</th>
<th>Actions</th>
</tr>
</thead>

<tbody>

@foreach($records as $record)

<tr>
<td>{{ $record->borrower_name }}</td>
<td>{{ $record->book_title }}</td>
<td>{{ $record->status }}</td>

<td>

<a href="{{ route('borrow.edit',$record->id) }}" class="btn btn-warning btn-sm">
Edit
</a>

<form action="{{ route('borrow.destroy',$record->id) }}" method="POST" style="display:inline">

@csrf
@method('DELETE')

<button class="btn btn-danger btn-sm">
Delete
</button>

</form>

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

</body>
</html>