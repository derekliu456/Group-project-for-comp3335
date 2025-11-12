<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Update Results</h1>
        <?= form_open('LabStaffController/update_data', 'class="mb-4"'); ?>
        <div class="mb-3">
            <label for="order_id" class="form-label"><strong>Order ID:</strong> <?= $results->order_id ?></label>
        </div>
        <div class="mb-3">
            <label for="result_id" class="form-label"><strong>Result ID:</strong> <?= $results->result_id ?></label>
        </div>
        <input type="hidden" name="order_id" id="order_id" value="<?= $results->order_id ?>" required>
        <input type="hidden" name="result_id" id="result_id" value="<?= $results->result_id ?>" required>

        <div class="form-group">
            <label for="report_url">report_url:</label>
            <input type="text" name="report_url" id="report_url" value="<?= $results->report_url ?>"required class="form-control" >
        </div>

        <div class="form-group">
            <label for="interpretation">interpretation:</label>
            <input type="text" name="interpretation" id="interpretation" value="<?= $results->interpretation ?>" required class="form-control">
        </div>

        <div class="form-group">
            <label for="reporting_pathologist">reporting_pathologist:</label>
            <input type="text" name="reporting_pathologist" id="reporting_pathologist" value="<?= $results->reporting_pathologist ?>" required class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Update Result</button>
        
        <a href="<?= base_url('LabStaffController/result_management') ?>" class="btn btn-secondary">Back to Result Management</a>
        
        <?= form_close(); ?>

        <?php if ($this->session->flashdata('fail_message')): ?>
            <div class="alert alert-danger">
                <?= $this->session->flashdata('fail_message') ?>
            </div>
        <?php endif; ?>

        
