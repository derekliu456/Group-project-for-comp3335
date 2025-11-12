<div class="container-xl px-4 mt-n10">
    <h1 class="h3 mb-2 text-gray-800">Patient Detail</h1>

    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title">Patient Information</h5>
            <p class="card-text"><strong>Patient ID:</strong> <?= $patient->patient_id ?></p>
            <p class="card-text"><strong>Name:</strong> <?= $patient->name ?></p>
            <p class="card-text"><strong>Date of Birth:</strong> <?= $patient->date_of_birth ?></p>
            <p class="card-text"><strong>Contact Information:</strong> <?= $patient->phone ?></p>
        </div>
    </div>

    <?php if (isset($insurance_details)): ?>
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Insurance Detail</h5>
                <p class="card-text"><strong>Insurance Plan ID:</strong> <?= $insurance_details->insurance_plan_id ?></p>
                <p class="card-text"><strong>Insurance Number:</strong> <?= $insurance_details->insurance_number ?></p>
                <p class="card-text"><strong>Company Name:</strong> <?= $insurance_details->company_name ?></p>
                <p class="card-text"><strong>Email:</strong> <?= $insurance_details->email ?></p>
                <p class="card-text"><strong>Phone:</strong> <?= $insurance_details->phone ?></p>
            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-info mt-4" role="alert">
            <strong>No Insurance Details Available</strong>
        </div>
    <?php endif; ?>

    <a href="<?= base_url('SecretaryController/appointment_management') ?>" class="btn btn-primary mt-4">Back</a>