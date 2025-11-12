<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Order Management</h1>
    <p class="mb-4"> Table: </p>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <div class="row">
                <div class="col">
                    <h6 class="m-0 font-weight-bold text-primary">Order List</h6>
                </div>
                <div class="col" align="right">
                    <a href="<?= base_url('SecretaryController/create_order_billing') ?>" class="btn btn-success btn-circle btn-sm" role="button"><i class="fas fa-plus"></i></a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Patient Name</th>
                            <th>Test Name</th>
                            <th>Ordering Physician</th>
                            <th>Order Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td><?= $order->order_id ?></td>
                                <td><?= $order->patient_name ?></td>
                                <td><?= $order->test_name ?></td> <!-- Use the correct field name for the test name -->
                                <td><?= $order->ordering_physician ?></td>
                                <td><?= $order->order_date ?></td>
                                <td><?= $order->status ?></td>
                                <td>
                                    <a href="<?= base_url('SecretaryController/view_billing/' . $order->order_id) ?>" class="btn btn-sm btn-primary">Billing</a>
                                    <a href="<?= base_url('SecretaryController/view_result/' . $order->order_id) ?>" class="btn btn-sm btn-danger" target="_blank"><i class="fas fa-file-pdf"></i> Result PDF</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>