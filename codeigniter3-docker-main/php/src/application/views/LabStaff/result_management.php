<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Result Management</h1>
    <p class="mb-4"> Table: </p>

    <div class="card shadow mb-4">
        <?php if ($this->session->flashdata('success_message')): ?>
            <div class="alert alert-success">
                <?= $this->session->flashdata('success_message') ?>
            </div>
        <?php endif; ?>
        
        <div class="card-header py-3">
            <div class="row">
                <div class="col">
                    <h6 class="m-0 font-weight-bold text-primary">Results List</h6>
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
                            <th>Result</th>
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
                                <?php 
                                    if(!isset($order->result_id)){?>
                                    <td>
                                        <a href="<?= base_url('LabStaffController/create_result/' . $order->order_id) ?>" class="btn btn-success">Insert</a>
                                    </td>

                                <?php } else { ?>

                                <td>
                                    <a href="<?= base_url('LabStaffController/view_result/' . $order->order_id) ?>" class="btn btn-primary">View</a>
                                </td>
                                <?php } ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>