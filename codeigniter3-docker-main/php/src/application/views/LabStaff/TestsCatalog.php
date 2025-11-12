<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Edit Tests Catalog</h1>
        <?= form_open('LabStaffController/update_testsCatalog/' . $TestsCatalog->test_code, 'class="mb-4"'); ?>
        <div class="form-group">
            <label for="name" class="form-label">Tests Catalog Name:</label>
            <input type="text" name="name" value="<?= $TestsCatalog->name  ?>" class="form-control" />
        </div>

        <div class="form-group">
            <label for="description" class="form-label">Tests Catalog description:</label>
            <input type="text" name="description" value="<?= $TestsCatalog->description  ?>" class="form-control" />
        </div>

        <div class="form-group">
            <label for="cost" class="form-label">Cost:</label>
            <input type="number" min="1" name="cost" value="<?= $TestsCatalog->cost  ?>" class="form-control" />
        </div>

        <button type="submit" class="btn btn-primary">Update Test Catalog</button>
        
        <a href="<?= base_url('LabStaffController/index') ?>" class="btn btn-secondary">Back to Test Catalog</a>
        
        <?= form_close(); ?>
        <?php if ($this->session->flashdata('fail_message')): ?>
            <div class="alert alert-danger">
                <?= $this->session->flashdata('fail_message') ?>
            </div>
        <?php endif; ?>

        
