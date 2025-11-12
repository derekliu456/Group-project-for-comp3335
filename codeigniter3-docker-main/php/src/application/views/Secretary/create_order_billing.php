<div class="container-xl px-4 mt-n10">
    <h1 class="h3 mb-2 text-gray-800">Create Order and Billing</h1>
    <div class="card mb-4">
        <div class="card-body">
            <form action="<?= base_url('SecretaryController/save_order_billing') ?>" method="post">
                <!-- Order Information -->
                <div class="mb-3">
                    <label for="patient_id" class="form-label">Patient ID:</label>
                    <input type="text" class="form-control" name="patient_id" required>
                </div>
                <div class="mb-3">
                    <label for="test_name" class="form-label">Test Name:</label>
                    <select class="form-control" name="test_name" required>
                        <!-- Loop through available tests in TestsCatalog -->
                        <?php foreach ($testsCatalog as $test): ?>
                            <option value="<?= $test->test_code ?>"><?= $test->name ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="ordering_physician" class="form-label">Ordering Physician:</label>
                    <input type="text" class="form-control" name="ordering_physician" required>
                </div>
                <div class="mb-3">
                    <label for="order_date" class="form-label">Order Date:</label>
                    <input type="date" class="form-control" name="order_date" required>
                </div>

                <!-- Billing Information -->
                <div class="mb-3">
                    <label for="billed_amount" class="form-label">Billed Amount:</label>
                    <input type="text" class="form-control" name="billed_amount" required>
                </div>

                <!-- Add more details as needed -->
                <button type="submit" class="btn btn-primary">Create</button>
                <a href="<?= base_url('SecretaryController/order_management') ?>" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>