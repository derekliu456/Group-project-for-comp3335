<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Billing Details</h1>

    <form method="">
            <div class="mb-3">
                <label for="order_id" class="form-label"><strong>Order ID:</strong> <?= $billing_data->order_id ?></label>
            </div>

            <div class="mb-3">
                <label for="billed_amount" class="form-label"><strong>Billed Amount: <?= $billing_data->billed_amount ?></strong></label>
            </div>
            <div class="mb-3">
                <label for="payment_status" class="form-label"><strong>Payment Status: <?= $billing_data->payment_status ?></strong></label>
            </div>
            <div class="mb-3">
                <label for="insurance_claim_status" class="form-label"><strong>Insurance Claim Status: <?= $billing_data->insurance_claim_status ?></strong></label>
            </div>

            <!-- Add more details as needed -->
            <a href="<?= base_url('PatientController/order_management') ?>" class="btn btn-secondary">Back to Order Management</a>
    </form>
