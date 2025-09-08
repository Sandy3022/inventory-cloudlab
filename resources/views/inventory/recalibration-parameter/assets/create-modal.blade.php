<div class="modal fade" id="add-device">
			<div class="modal-dialog modal-dialog-centered">
				<div class="modal-content">
					<div class="modal-header">
						<div class="page-title">
							<h4>Add New Device</h4>
						</div>
						<button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<form action="#">
						<div class="modal-body new-employee-field">

							<div class="mb-3">
								<label class="form-label">Device Type<span class="text-danger ms-1">*</span></label>
								<select name="" id="" class="form-control">
                                    <option value="">Holter</option>
                                    <option value="">ABPM</option>
                                    <option value="">Spirometer</option>
                                    <option value="">Ankle Brachial Index</option>
                                </select>
							</div>
                            <div class="mb-3">
								<label class="form-label">Number of Months<span class="text-danger ms-1">*</span></label>
								<input type="number" class="form-control" placeholder="Serial Number">
							</div>
                              <div class="mb-3">
								<label class="form-label">Number of Cases<span class="text-danger ms-1">*</span></label>
								<input type="number" class="form-control" placeholder="Number of Cases
">
							</div>
                             <div class="mb-3">
								<label class="form-label">Effectivity Date<span class="text-danger ms-1">*</span></label>
								<input type="date" class="form-control" placeholder="Effectivity Date
">
							</div>
							<div class="mb-0">
								<div class="status-toggle modal-status d-flex justify-content-between align-items-center">
									<span class="status-label">Status</span>
									<input type="checkbox" id="user2" class="check" checked="">
									<label for="user2" class="checktoggle"></label>
								</div>
							</div>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
							<button type="submit" class="btn btn-primary">Add Parameter</button>
						</div>
					</form>
				</div>
			</div>
		</div>
