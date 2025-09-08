<div class="modal fade" id="edit-modal-{{ $item->id }}">
			<div class="modal-dialog modal-dialog-centered">
				<div class="modal-content">
					<div class="modal-header">
						<div class="page-title">
							<h4>Edit Clinic</h4>
						</div>
						<button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
					 <form action="{{ route('clinics.update', $item->id) }}" method="POST">
                        @csrf @method('PATCH')
						<div class="modal-body new-employee-field">

						    <div class="mb-3">
								<label class="form-label">Clinic Name<span class="text-danger ms-1">*</span></label>
								<input type="text" name="name" value="{{ $item->name }}" class="form-control" placeholder="Clinic Name">
							</div>
                              <div class="mb-3">
								<label class="form-label">Address<span class="text-danger ms-1">*</span></label>
								<input type="text" value="{{ $item->address }}" class="form-control" placeholder="Address" name="address">
							</div>
                             <div class="mb-3">
								<label class="form-label">Contact Number<span class="text-danger ms-1">*</span></label>
								<input type="number" value="{{ $item->cNumber }}" class="form-control" placeholder="Contact Number" name="cNumber">
							</div>

                             <div class="mb-3">
								<label class="form-label">Email Address<span class="text-danger ms-1">*</span></label>
								<input type="email" value="{{ $item->email }}" class="form-control" placeholder="Email Address" name="email">
							</div>

                             <div class="mb-3">
								<label class="form-label">Designation<span class="text-danger ms-1">*</span></label>
								<input type="text" value="{{ $item->designation }}" class="form-control" placeholder="Designation" name="designation">
							</div>

						</div>
						<div class="modal-footer">
							<button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
							<button type="submit" class="btn btn-primary">Edit Clinic</button>
						</div>
					</form>
				</div>
			</div>
		</div>
