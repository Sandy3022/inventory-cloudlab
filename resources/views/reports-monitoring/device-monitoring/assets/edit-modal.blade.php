<div class="modal fade" id="edit-modal-{{ $item->id }}">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title">
                    <h4>Edit Branch</h4>
                </div>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('branches.update', $item->id) }}" method="POST">
                @csrf @method('PATCH')
                <div class="modal-body new-employee-field">

                    <div class="mb-3">
                        <label class="form-label">Clinic Name<span class="text-danger ms-1">*</span></label>

                        <select name="clinic_id" required class="form-control">
                            <option value="">--select clinic--</option>
                            @foreach ($clinics as $clinic)
                                <option value="{{ $clinic->id }}" {{ $clinic->id == $item->clinic_id ? 'selected' : ''}}>{{ $clinic->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Branch Name<span class="text-danger ms-1">*</span></label>
                        <input type="text" class="form-control" placeholder="Branch Name" required
                            name="branch_name" value="{{ $item->branch_name }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address<span class="text-danger ms-1">*</span></label>
                        <input type="text" class="form-control" placeholder="Address" name="address" value="{{ $item->address }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Share<span class="text-danger ms-1">*</span></label>
                        <input type="number" class="form-control" placeholder="Share" name="share" value="{{ $item->share }}">
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Edit Branch</button>
                </div>
            </form>
        </div>
    </div>
</div>
