<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Order Results</h1>

    <div class="mb-4">
        <p><strong>Result ID:</strong> <?= $result->result_id ?></p>
        <p><strong>Order ID:</strong> <?= $result->order_id ?></p>
        <p><strong>Report URL:</strong> <?= $result->report_url ?></p>
        <p><strong>Interpretation:</strong> <?= $result->interpretation ? $result->interpretation : "Not available" ?></p>
        <p><strong>Reporting Pathologist:</strong> <?= $result->reporting_pathologist ?></p>
    </div>

    <button class="btn btn-primary" onclick="printPage()">Print</button>
    <a href="<?= base_url('SecretaryController/order_management') ?>" class="btn btn-secondary">Back</a>

    <script>
        function printPage() {
            // Use JavaScript to trigger the print dialog
            window.print();
        }
    </script>
