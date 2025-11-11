<h5 class="section-title">Delete Account</h5>
<p class="section-subtitle">
    Once your account is deleted, all its data will be permanently removed.
</p>

<button class="btn-sm neon-pill np-7" data-bs-toggle="modal" data-bs-target="#deleteAccountModal">
    Delete Account
</button>

{{-- Bootstrap Modal --}}
<div class="modal fade" id="deleteAccountModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form method="POST" action="{{ route('profile.destroy') }}">
                @csrf
                @method('DELETE')

                <div class="modal-header">
                    <h5 class="modal-title text-danger fw-bold">Confirm Account Deletion</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <p class="mb-3">
                        This action is permanent. Please enter your password to continue.
                    </p>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Password</label>
                        <input type="password" name="password" class="form-control">
                        <div class="text-danger small mt-1">
                            {{ $errors->userDeletion->first('password') }}
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn-sm neon-pill np-7 ">Delete Account</button>
                </div>

            </form>
        </div>
    </div>
</div>
