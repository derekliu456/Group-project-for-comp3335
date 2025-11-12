<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">

<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Test Catalog Management</h1>
    <p class="mb-4"> Table: </p>
    <!-- DataTales Example -->
    <div class="card shadow mb-4">

        <?php if ($this->session->flashdata('success_message')): ?>
            <div class="alert alert-success">
                <?= $this->session->flashdata('success_message') ?>
            </div>
        <?php endif; ?>

        <div class="card-header py-3">
            <div class="row">
                <div class="col">
                    <h6 class="m-0 font-weight-bold text-primary">Test Catalog List</h6>
                </div>
                <div class="col" align="right">
                    <a href="<?= base_url('LabStaffController/create_testsCatalog') ?>" class="btn btn-success btn-circle btn-sm" role="button"><i class="fas fa-plus"></i></a>
                </div>
            </div>
        </div>
        
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Test Code</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Cost</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                        <tfoot>
                        <tr>
                            <th>Test Code</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Cost</th>
                            <th>Action</th>
                        </tr>
                    </tfoot>
                    <tbody>
                        <?php foreach ($TestsCatalog as $row): ?>
                            <tr>
                                <td><?php echo $row['test_code']; ?></td>
                                <td><?php echo $row['name']; ?></td>
                                <td><?php echo $row['description']; ?></td>
                                <td><?php echo $row['cost']; ?></td>
                                <td>
                                    <a href="<?= base_url('LabStaffController/getTestsCatalog/' . $row['test_code']) ?>" class="btn btn-info">View</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
