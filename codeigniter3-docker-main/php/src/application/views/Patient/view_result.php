<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Order Results</h1>

        <div class="mb-4">
            <p><strong>Result ID:</strong> <?= $results->result_id ?></p>
            <p><strong>Order ID:</strong> <?= $results->order_id ?></p>
            <p><strong>Report URL:</strong> <?= $results->report_url ?></p>
            <p><strong>Interpretation:</strong> <?php if(isset($results->interpretation)) { echo $results->interpretation; } ?></p>
            <p><strong>Reporting Pathologist:</strong> <?= $results->reporting_pathologist ?></p>
        </div>

    <a href="<?= base_url('PatientController/order_management') ?>" class="btn btn-secondary">Back to Order Management</a>
