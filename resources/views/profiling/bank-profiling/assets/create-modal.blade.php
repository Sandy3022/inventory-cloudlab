<div class="modal fade" id="add-bank">
			<div class="modal-dialog modal-dialog-centered">
				<div class="modal-content">
					<div class="modal-header">
						<div class="page-title">
							<h4>Add Bank</h4>
						</div>
						<button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<form action="{{ route('bank-profiling.store') }}" method="POST">
                        @csrf
						<div class="modal-body new-employee-field">

                            <div class="mb-3">
								<label class="form-label">Bank Name<span class="text-danger ms-1">*</span></label>
								<input type="text" name="bank_name" class="form-control" placeholder="Bank Name" required>
							</div>
                              <div class="mb-3">
								<label class="form-label">Account Name<span class="text-danger ms-1">*</span></label>
								<input type="text" class="form-control" placeholder="Account Name" name="account_name" required>
							</div>
                             <div class="mb-3">
								<label class="form-label">Account Number<span class="text-danger ms-1">*</span></label>
								<input type="number" class="form-control" placeholder="Account Number" name="account_number" required>
							</div>



						</div>
						<div class="modal-footer">
							<button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
							<button type="submit" class="btn btn-primary">Add Bank</button>
						</div>
					</form>
				</div>
			</div>
		</div>
