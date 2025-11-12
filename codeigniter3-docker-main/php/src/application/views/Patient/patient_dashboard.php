<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">

<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Appointment Management</h1>
    <p class="mb-4"> Table: </p>
    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Appointment ID</th>
                            <th>Appointment Date</th>
                            <th>Appointment Time</th>
                            <th>Appointment Status</th>
                        </tr>
                    </thead>
                        <tfoot>
                        <tr>
                            <th>Appointment ID</th>
                            <th>Appointment Date</th>
                            <th>Appointment Time</th>
                            <th>Appointment Status</th>
                        </tr>
                    </tfoot>
                    <tbody>
                        <?php foreach ($appointments as $appointment): ?>
                            <?php $datetime = new DateTime($appointment->appointment_date); ?>
                            <tr>
                                <td><?= $appointment->appointment_id ?></td>
                                <td><?= $datetime->format('Y-m-d') ?></td>
                                <td><?= $datetime->format('H:i:s') ?></td>
                                <td><?= $appointment->status ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
               
            </div>
        </div>
    </div>
