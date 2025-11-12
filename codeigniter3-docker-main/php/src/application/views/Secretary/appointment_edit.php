<div class="container-xl px-4 mt-n10">
<h1 class="h3 mb-2 text-gray-800">Edit Appointment</h1>
<div class="card mb-4">
    <div class="card-body">
        <?= form_open('SecretaryController/update_appointment/' . $appointment->appointment_id, 'class="mb-4"'); ?>

        <div class="form-group" class="mb-3">
            <label for="appointment_date" class="form-label">Appointment Date:</label>
            <input type="date" name="appointment_date" value="<?= date('Y-m-d', strtotime($appointment->appointment_date)) ?>" class="form-control" />
        </div>

        <div class="form-group">
            <label for="appointment_time" class="form-label">Appointment Time:</label>
            <input type="time" name="appointment_time" value="<?= date('H:i', strtotime($appointment->appointment_date)) ?>" class="form-control" />
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        
        <a href="<?= base_url('SecretaryController/appointment_management') ?>" class="btn btn-secondary">Back</a>
        
        <?= form_close(); ?>
    </div>
</div>