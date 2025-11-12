<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Insurance Management</h1>
    <p class="mb-4"> Table: </p>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <div class="row">
                <div class="col">
                    <h6 class="m-0 font-weight-bold text-primary">Insurance List</h6>
                </div>
                <div class="col" align="right">
                    <a href="<?= base_url('SecretaryController/create_insurance_plan') ?>" class="btn btn-success btn-circle btn-sm" role="button"><i class="fas fa-plus"></i></a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Insurance Plan ID</th>
                            <th>Patient Name</th>
                            <th>Insurance Number</th>
                            <th>Insurance Company</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($insurancePlans as $insurancePlan): ?>
                            <tr>
                                <td><?= $insurancePlan->insurance_plan_id ?></td>
                                <td><?= $insurancePlan->patient_name ?></td>
                                <td><?= $insurancePlan->insurance_number ?></td>
                                <td><?= $insurancePlan->company_name ?></td>
                                <td>
                                    <a href="<?= base_url('SecretaryController/edit_insurance_plan/' . $insurancePlan->insurance_plan_id) ?>" class="btn btn-warning btn-circle btn-sm edit_button"><i class="fas fa-edit"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>  
</table>