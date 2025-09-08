<div class="modal fade" id="add-clinic">
			<div class="modal-dialog modal-dialog-centered">
				<div class="modal-content">
					<div class="modal-header">
						<div class="page-title">
							<h4>Add New Clinic</h4>
						</div>
						<button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<form action="{{ route('clinics.store') }}" method="POST">
                        @csrf
						<div class="modal-body new-employee-field">

                            <div class="mb-3">
								<label class="form-label">Clinic Name<span class="text-danger ms-1">*</span></label>
								<input type="text" name="name" class="form-control" placeholder="Clinic Name" required>
							</div>
                              <div class="mb-3">
								<label class="form-label">Address<span class="text-danger ms-1">*</span></label>
								<input type="text" class="form-control" placeholder="Address" name="address" required>
							</div>
                             <div class="mb-3">
								<label class="form-label">Contact Number<span class="text-danger ms-1">*</span></label>
								<input type="number" class="form-control" placeholder="Contact Number" name="cNumber" required>
							</div>

                             <div class="mb-3">
								<label class="form-label">Email Address<span class="text-danger ms-1">*</span></label>
								<input type="email" class="form-control" placeholder="Email Address" name="email" required>
							</div>

                             <div class="mb-3">
								<label class="form-label">Designation<span class="text-danger ms-1">*</span></label>
								<input type="text" class="form-control" placeholder="Designation" name="designation" required>
							</div>

						</div>
						<div class="modal-footer">
							<button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
							<button type="submit" class="btn btn-primary">Add Clinic</button>
						</div>
					</form>
				</div>
			</div>
		</div>
