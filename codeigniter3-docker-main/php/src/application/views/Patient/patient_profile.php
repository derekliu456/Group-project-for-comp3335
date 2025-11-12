<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Profile</title>
</head>

<body>

    <h1>Patient Detail</h1>
    <form action="" method="post">
        <input type="hidden" name="patient_id" value="<?= $patient->patient_id ?>" />

    <p><strong>Patient ID:</strong> <?= $patient->patient_id ?></p>
    <p><strong>Name:</strong> <?= $patient->name ?></p>

    <p><strong>Date of Birth:</strong> <input type="date" id="dob" name="trip-start" value="<?= $patient->date_of_birth ?>" readonly /></p>
    <p><strong>Contact Information:</strong><input type="text" id="contact" name="contact" value="<?= $patient->phone ?>" required maxlength="20" size="10" readonly /></p>
    <input class="Edit" type="button" value="Edit Patient" onclick="enableEdit('dob', 'contact')" />
    <input type="submit" value="Submit Changes" id="submitBtnId"  />
    </form>

    <h1>Insurance Detail</h1>

    <p><strong>Insurance Plan ID:</strong> <?= $insurance->insurance_plan_id ?></p>
    <p><strong>Insurance Number:</strong> <?= $insurance->insurance_number ?></p>
    <p><strong>Company Name:</strong> <?= $insurance->company_name ?></p>
    <p><strong>Company Email:</strong> <?= $insurance->email ?></p>
    <p><strong>Company Phone:</strong> <?= $insurance->phone ?></p>

    <script>
        function enableEdit(dobId, contactId) {
            document.getElementById(dobId).readOnly = false;
            document.getElementById(contactId).readOnly = false;
            document.getElementById(submitBtnId).readOnly = false;

        }
    </script>

</body>

</html>
