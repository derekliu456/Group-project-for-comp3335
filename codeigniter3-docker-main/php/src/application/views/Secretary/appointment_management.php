<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">

<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Appointment Management</h1>
    <p class="mb-4"> Table: </p>
    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <div class="row">
                <div class="col">
                    <h6 class="m-0 font-weight-bold text-primary">Appointment List</h6>
                </div>
                <div class="col" align="right">
                    <a href="<?= base_url('SecretaryController/create_appointment') ?>" class="btn btn-success btn-circle btn-sm" role="button"><i class="fas fa-plus"></i></a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Appointment ID</th>
                            <th>Patient Name</th>
                            <th>Appointment Date</th>
                            <th>Appointment Time</th>
                            <th>Appointment Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($appointments as $appointment): ?>
                            <tr>
                                <td><?= $appointment->appointment_id ?></td>
                                <td><?= $appointment->patient_name ?></td>
                                <td><?= $appointment->appointment_date ?></td>
                                <td><?= $appointment->appointment_time ?></td>
                                <td><?= $appointment->appointment_status ?></td>
                                <td>
                                    <a href="<?= base_url('SecretaryController/view_patient/' . $appointment->patient_id) ?>" class="btn btn-info btn-circle btn-sm view_button"><i class="fas fa-eye"></i></a>
                                    <a href="<?= base_url('SecretaryController/edit_appointment/' . $appointment->appointment_id) ?>" class="btn btn-warning btn-circle btn-sm edit_button"><i class="fas fa-edit"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
