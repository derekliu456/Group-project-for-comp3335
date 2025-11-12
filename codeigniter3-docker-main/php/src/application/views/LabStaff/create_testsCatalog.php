<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Create Tests Catalog</h1>
        <?= form_open('LabStaffController/save_testsCatalog/', 'class="mb-4"'); ?>
        <div class="form-group">
            <label for="name" class="form-label">Tests Catalog Name:</label>
            <input type="text" name="name" value="" class="form-control" />
        </div>

        <div class="form-group">
            <label for="description" class="form-label">Tests Catalog description:</label>
            <input type="text" name="description" value="" class="form-control" />
        </div>

        <div class="form-group">
            <label for="cost" class="form-label">Cost:</label>
            <input type="number" min="1" name="cost" value="" class="form-control" />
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

        
