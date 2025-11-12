<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">

<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Order Management</h1>
    <p class="mb-4"> Table: </p>
    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                        <th>Order ID</th>
                        <th>Test Name</th>
                        <th>Ordering Physician</th>
                        <th>Order Date</th>
                        <th>Status</th>
                        <th>Action</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                        <th>Order ID</th>
                        <th>Test Name</th>
                        <th>Ordering Physician</th>
                        <th>Order Date</th>
                        <th>Status</th>
                        <th>Action</th>
                        </tr>
                    </tfoot>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td><?= $order->order_id ?></td>
                                <td><?= $order->test_name ?></td>
                                <td><?= $order->ordering_physician ?></td>
                                <td><?= $order->order_date ?></td>
                                <td><?= $order->status ?></td>
                                <td>
                                    <a href="<?= base_url('PatientController/view_billing/' . $order->order_id) ?>"  class="btn btn-primary">Billing</a>
                                    <a href="<?= base_url('PatientController/view_result/' . $order->order_id) ?>"  class="btn btn-success">Result</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
