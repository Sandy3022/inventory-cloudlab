<div class="modal fade" id="edit-modal-{{ $item->id }}">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title">
                    <h4>Edit Billing</h4>
                </div>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('billing.update', $item->id) }}" method="POST">
                @csrf @method('PATCH')
                <div class="modal-body new-employee-field">

                    <div class="mb-3">
                        <label class="form-label">Billing From<span class="text-danger ms-1">*</span></label>
                        <input type="date" class="form-control" placeholder="Billing From" value="{{ $item->billing_from }}" required
                            name="billing_from">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Billing To<span class="text-danger ms-1">*</span></label>
                        <input type="date" class="form-control" placeholder="Billing To" value="{{ $item->billing_to }}" required name="billing_to">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Bank<span class="text-danger ms-1">*</span></label>

                        <select name="bank" required class="form-control">
                            <option value="">--select bank--</option>
                            @foreach ($banks as $bank)
                                <option value="{{ $bank->id }}" {{ $bank->id == $item->bank ? 'selected' : ''}}>{{ $bank->bank_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Remarks<span class="text-danger ms-1">*</span></label>
                        <textarea name="remarks" id="" cols="30" rows="3" class="form-control" placeholder="Remarks">{{ $item->remarks }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Clinic Name<span class="text-danger ms-1">*</span></label>

                        <select name="clinic" required class="form-control">
                            <option value="">--select clinic--</option>
                            @foreach ($clinics as $clinic)
                                <option value="{{ $clinic->id }}" {{ $clinic->id == $item->clinic ? 'selected' : ''}}>{{ $clinic->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Branch Name<span class="text-danger ms-1">*</span></label>

                        <select name="branch" required class="form-control">
                            <option value="">--select branch--</option>
                            @foreach ($branches as $branch)
                                <option value="{{ $branch->id }}" {{ $branch->id == $item->branch ? 'selected' : ''}}>{{ $branch->branch_name }}</option>
                            @endforeach
                        </select>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Edit Billing</button>
                </div>
            </form>
        </div>
    </div>
</div>
