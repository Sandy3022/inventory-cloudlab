<div class="modal fade" id="view-modal-{{ $item->id }}">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title">
                    <h4>View User Information</h4>
                </div>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="#">
                   <div class="modal-body new-employee-field">

                    <div class="mb-3">
                        <label class="form-label">First Name<span class="text-danger ms-1">*</span></label>
                        <input type="text" class="form-control" placeholder="First Name" disabled
                            name="fname" value="{{ $item->fname }}">
                    </div>
                     <div class="mb-3">
                        <label class="form-label">Last Name<span class="text-danger ms-1">*</span></label>
                        <input type="text" class="form-control" placeholder="Last Name" disabled
                            name="lname" value="{{ $item->lname }}">
                    </div>
                     <div class="mb-3">
                        <label class="form-label">Email Address<span class="text-danger ms-1">*</span></label>
                        <input type="text" class="form-control" placeholder="Email Address" disabled
                            name="email" value="{{ $item->email }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contact Number<span class="text-danger ms-1">*</span></label>
                        <input type="number" class="form-control" placeholder="Contact Number" disabled
                            name="cNumber" value="{{ $item->cNumber }}">
                    </div>

                     <div class="mb-3">
                        <label class="form-label">Role<span class="text-danger ms-1">*</span></label>

                        <select name="role" disabled class="form-control">
                            <option value="">--select role--</option>
                            <option value="Admin" {{ "Admin" == $item->role ? 'selected' : ''}}>Admin</option>
                            <option value="Agent" {{ "Agent" == $item->role ? 'selected' : ''}}>Agent</option>
                            <option value="Branch" {{ "Branch" == $item->role ? 'selected' : ''}}>Branch</option>
                            <option value="Clinic" {{ "Clinic" == $item->role ? 'selected' : ''}}>Clinic</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Clinic <span class="text-danger ms-1">*</span></label>

                        <select name="clinic_id" disabled class="form-control">
                            <option value="">--select clinic--</option>
                            @foreach ($clinics as $clinic)
                                <option value="{{ $clinic->id }}" {{ $clinic->id == $item->clinic_id ? 'selected' : ''}}>{{ $clinic->name }}</option>
                            @endforeach
                        </select>
                    </div>
                     <div class="mb-3">
                        <label class="form-label">Branch<span class="text-danger ms-1">*</span></label>

                        <select name="branch_id" disabled class="form-control">
                            <option value="">--select branch--</option>
                            @foreach ($branches as $branch)
                                <option value="{{ $branch->id }}" {{ $branch->id == $item->branch_id ? 'selected' : ''}}>{{ $branch->branch_name }}</option>
                            @endforeach
                        </select>
                    </div>


                </div>
            </form>
        </div>
    </div>
</div>
