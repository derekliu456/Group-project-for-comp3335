<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Insert Results</h1>
        <?= form_open('LabStaffController/insert_data', 'class="mb-4"'); ?>
        <div class="mb-3">
            <label for="order_id" class="form-label"><strong>Order ID:</strong> <?= $order_id ?></label>
        </div>
        <input type="hidden" name="order_id" id="order_id" value="<?= $order_id ?>" required>
    

        <div class="form-group">
            <label for="report_url">report_url:</label>
            <input type="text" name="report_url" id="report_url" required class="form-control" >
        </div>

        <div class="form-group">
            <label for="interpretation">interpretation:</label>
            <input type="text" name="interpretation" id="interpretation" required class="form-control">
        </div>

        <div class="form-group">
            <label for="reporting_pathologist">reporting_pathologist:</label>
            <input type="text" name="reporting_pathologist" id="reporting_pathologist" required class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Create Test Catalog</button>
        
        <a href="<?= base_url('LabStaffController/index') ?>" class="btn btn-secondary">Back to Test Catalog</a>
        
        <?= form_close(); ?>

        <?= form_close(); ?>
        <?php if ($this->session->flashdata('fail_message')): ?>
            <div class="alert alert-danger">
                <?= $this->session->flashdata('fail_message') ?>
            </div>
        <?php endif; ?>

        
