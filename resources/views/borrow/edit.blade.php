<div class="container mt-5">

    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0">Edit Borrow Record</h4>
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

                    <form action="{{ route('borrow.update', $borrow->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Borrower Name</label>
                            <input 
                                type="text"
                                name="borrower_name"
                                class="form-control"
                                value="{{ old('borrower_name', $borrow->borrower_name) }}"
                                placeholder="Enter borrower name"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Book Title</label>
                            <input 
                                type="text"
                                name="book_title"
                                class="form-control"
                                value="{{ old('book_title', $borrow->book_title) }}"
                                placeholder="Enter book title"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status" required>

                                <option value="borrowed" 
                                    {{ old('status', $borrow->status) == 'borrowed' ? 'selected' : '' }}>
                                    Borrowed
                                </option>

                                <option value="returned" 
                                    {{ old('status', $borrow->status) == 'returned' ? 'selected' : '' }}>
                                    Returned
                                </option>

                            </select>
                        </div>

                        <div class="d-flex justify-content-between">

                            <a href="/" class="btn btn-secondary">
                                Cancel
                            </a>

                            <button type="submit" class="btn btn-primary">
                                Update Record
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>