<?php
// includes/document_upload_form.php
?>

<div class="document-upload-form">
    <?php if(isset($upload_success)): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i><?php echo $upload_success; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <?php if(isset($upload_error)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i><?php echo $upload_error; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <form method="POST" enctype="multipart/form-data" id="documentForm">
        <input type="hidden" name="application_id" value="<?php echo $application_id ?? 0; ?>">
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Document Type *</label>
                <select name="document_type" class="form-select" required>
                    <option value="">Select Document Type</option>
                    <option value="photo">Passport Size Photo</option>
                    <option value="marksheet_10th">10th Marksheet</option>
                    <option value="certificate_10th">10th Certificate</option>
                    <option value="marksheet_12th">12th Marksheet</option>
                    <option value="certificate_12th">12th Certificate</option>
                    <option value="transfer_certificate">Transfer Certificate</option>
                    <option value="aadhar">Aadhar Card</option>
                    <option value="birth_certificate">Birth Certificate</option>
                    <option value="caste_certificate">Caste Certificate</option>
                    <option value="income_certificate">Income Certificate</option>
                    <option value="migration_certificate">Migration Certificate</option>
                    <option value="character_certificate">Character Certificate</option>
                    <option value="other">Other Document</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Document File *</label>
                <div class="input-group">
                    <input type="file" name="document_file" class="form-control" 
                           accept=".jpg,.jpeg,.png,.pdf" required 
                           onchange="updateFileName(this)">
                    <button type="button" class="btn btn-outline-secondary" onclick="triggerFileInput()">
                        <i class="fas fa-folder-open"></i>
                    </button>
                </div>
                <small class="text-muted" id="fileName">Max 2MB, JPG/PNG/PDF only</small>
            </div>
            <div class="col-md-2 mb-3 d-flex align-items-end">
                <button type="submit" name="upload_document" class="btn btn-primary w-100">
                    <i class="fas fa-upload me-2"></i>Upload
                </button>
            </div>
        </div>
    </form>
</div>

<script>
function triggerFileInput() {
    $('input[name="document_file"]').click();
}

function updateFileName(input) {
    const fileName = input.files[0] ? input.files[0].name : 'No file chosen';
    $('#fileName').text(fileName);
}
</script>