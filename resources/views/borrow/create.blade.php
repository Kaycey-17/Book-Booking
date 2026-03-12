<div class="container mt-5">

    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Add Borrow Record</h4>
                </div>

                <div class="card-body">

                    @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>Please fix the following errors:</strong>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <form action="{{ route('borrow.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Borrower Name</label>
                            <input 
                                type="text" 
                                name="borrower_name" 
                                class="form-control" 
                                placeholder="Enter borrower name"
                                value="{{ old('borrower_name') }}"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Book Title</label>
                            <input 
                                type="text" 
                                name="book_title" 
                                class="form-control" 
                                placeholder="Enter book title"
                                value="{{ old('book_title') }}"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status" required>
                                <option value="">Select Status</option>
                                <option value="borrowed" {{ old('status') == 'borrowed' ? 'selected' : '' }}>Borrowed</option>
                                <option value="returned" {{ old('status') == 'returned' ? 'selected' : '' }}>Returned</option>
                            </select>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="/" class="btn btn-secondary">
                                Cancel
                            </a>

                            <button type="submit" class="btn btn-success">
                                Save Record
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>