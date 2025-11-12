<div class="container-xl px-4 mt-n10">
    <h1 class="h3 mb-2 text-gray-800">Billing Details</h1>
    <div class="card mb-4">
        <div class="card-body">
            <form action="<?= base_url('SecretaryController/update_billing/' . $billing_data->order_id) ?>" method="post">
                    <div class="mb-3">
                        <label for="order_id" class="form-label"><strong>Order ID:</strong> <?= $billing_data->order_id ?></label>
                    </div>
                    <div class="mb-3">
                        <label for="billed_amount" class="form-label"><strong>Billed Amount:</strong></label>
                        <input type="text" class="form-control" name="billed_amount" value="<?= $billing_data->billed_amount ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="payment_status" class="form-label"><strong>Payment Status:</strong></label>
                        <select class="form-control" name="payment_status" id="payment_status">
                            <option value="Pending" <?= ($billing_data->payment_status == 'Pending') ? 'selected' : '' ?>>Pending</option>
                            <option value="Paid" <?= ($billing_data->payment_status == 'Paid') ? 'selected' : '' ?>>Paid</option>
                            <option value="Failed" <?= ($billing_data->payment_status == 'Failed') ? 'selected' : '' ?>>Failed</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="insurance_claim_status" class="form-label"><strong>Insurance Claim Status:</strong></label>
                        <select class="form-control" name="insurance_claim_status" id="insurance_claim_status">
                            <option value="Pending" <?= ($billing_data->insurance_claim_status == 'Pending') ? 'selected' : '' ?>>Pending</option>
                            <option value="Approved" <?= ($billing_data->insurance_claim_status == 'Approved') ? 'selected' : '' ?>>Approved</option>
                            <option value="Rejected" <?= ($billing_data->insurance_claim_status == 'Rejected') ? 'selected' : '' ?>>Rejected</option>
                        </select>
                    </div>

                    <!-- Add more details as needed -->
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="<?= base_url('SecretaryController/order_management') ?>" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
