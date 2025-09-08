<div class="modal fade" id="add-user">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title">
                    <h4>Add New user</h4>
                </div>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('user-profiling.store') }}" method="POST">
                @csrf
                <div class="modal-body new-employee-field">

                    <div class="mb-3">
                        <label class="form-label">First Name<span class="text-danger ms-1">*</span></label>
                        <input type="text" class="form-control" placeholder="First Name" required
                            name="fname">
                    </div>
                     <div class="mb-3">
                        <label class="form-label">Last Name<span class="text-danger ms-1">*</span></label>
                        <input type="text" class="form-control" placeholder="Last Name" required
                            name="lname">
                    </div>
                     <div class="mb-3">
                        <label class="form-label">Email Address<span class="text-danger ms-1">*</span></label>
                        <input type="text" class="form-control" placeholder="Email Address" required
                            name="email">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contact Number<span class="text-danger ms-1">*</span></label>
                        <input type="number" class="form-control" placeholder="Contact Number" required
                            name="cNumber">
                    </div>

                     <div class="mb-3">
                        <label class="form-label">Role<span class="text-danger ms-1">*</span></label>

                        <select name="role" required class="form-control">
                            <option value="">--select role--</option>
                            <option value="Admin">Admin</option>
                            <option value="Agent">Agent</option>
                            <option value="Branch">Branch</option>
                            <option value="Clinic">Clinic</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Clinic <span class="text-danger ms-1">*</span></label>

                        <select name="clinic_id" required class="form-control">
                            <option value="">--select clinic--</option>
                            @foreach ($clinics as $clinic)
                                <option value="{{ $clinic->id }}">{{ $clinic->name }}</option>
                            @endforeach
                        </select>
                    </div>
                     <div class="mb-3">
                        <label class="form-label">Branch<span class="text-danger ms-1">*</span></label>

                        <select name="branch_id" required class="form-control">
                            <option value="">--select branch--</option>
                            @foreach ($branches as $branch)
                                <option value="{{ $branch->id }}">{{ $branch->branch_name }}</option>
                            @endforeach
                        </select>
                    </div>

                      <div class="mb-3">
                        <label class="form-label">Password<span class="text-danger ms-1">*</span></label>
                        <input type="password" class="form-control" placeholder="Password" required
                            name="password">
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add User</button>
                </div>
            </form>
        </div>
    </div>
</div>
