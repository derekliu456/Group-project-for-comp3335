<div class="container-xl px-4 mt-n10">
    <h1 class="h3 mb-2 text-gray-800">Edit Insurance Plan</h1>
    <div class="card mb-4">
        <div class="card-body">
        <?php echo validation_errors(); ?>

        <?php echo form_open('SecretaryController/update_insurance_plan/' . $insurance_plan->insurance_plan_id, 'class="needs-validation"'); ?>

        <div class="mb-3">
            <label for="insurance_number" class="form-label">Insurance Number:</label>
            <input type="text" name="insurance_number" value="<?= $insurance_plan->insurance_number ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="insurance_company_id" class="form-label">Insurance Company:</label>
            <select name="insurance_company_id" class="form-control" required>
                <?php foreach ($insurance_companies as $company): ?>
                    <option value="<?= $company->insurance_company_id ?>" <?= ($company->insurance_company_id == $insurance_plan->insurance_company_id) ? 'selected' : '' ?>>
                        <?= $company->company_name ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="patient_id" class="form-label">Patient ID:</label>
            <input type="text" name="patient_id" value="<?= $insurance_plan->patient_id ?>" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="<?= base_url('SecretaryController/insurance_management') ?>" class="btn btn-secondary">Back</a>

        <?php echo form_close(); ?>
        </html>
        </div>
    </div>
