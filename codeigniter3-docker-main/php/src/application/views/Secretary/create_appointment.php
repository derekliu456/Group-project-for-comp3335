<div class="container-xl px-4 mt-n10">
    <h1 class="h3 mb-2 text-gray-800">Create Appointment</h1>
    <div class="card mb-4">
        <div class="card-body">
            <!-- Form for creating appointments -->
            <form action="<?= base_url('SecretaryController/save_appointment') ?>" method="post">

                <div class="mb-3">
                    <label for="patient_id" class="form-label">Patient ID:</label>
                    <input type="text" name="patient_id" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="appointment_date" class="form-label">Appointment Date:</label>
                    <input type="date" name="appointment_date" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="appointment_time" class="form-label">Appointment Time:</label>
                    <input type="time" name="appointment_time" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary">Create</button>
                <a href="<?= base_url('SecretaryController/appointment_management') ?>" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>