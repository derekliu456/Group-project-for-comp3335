<div class="container-xl px-4 mt-n10">
    <div class="card mb-4">
        <div class="card-header">Account Details</div>
        <div class="card-body">
            <form>
                <!-- Form Group (username)-->
                <div class="mb-3">
                    <label class="small mb-1" for="inputUsername">Username (how your name will appear to other users on the site)</label>
                    <input class="form-control" id="inputUsername" type="text" placeholder="Enter your username" value=<?= $patient->patient_id ?> />
                </div>
                <!-- Form Row-->
                <div class="row gx-3 mb-3">
                    <!-- Form Group (full name)-->
                    <div class="col-md-6">
                        <label class="small mb-1" for="inputFullName">Full name</label>
                        <input class="form-control" id="inputFullName" type="text" placeholder="Enter your full name" value=<?= $patient->name ?> />
                    </div>
                    <!-- Form Group (HKID)-->
                    <div class="col-md-6">
                        <label class="small mb-1" for="inputHKID">HKID</label>
                        <input class="form-control" id="inputHKID" type="text" placeholder="Enter your HKID" value=<?= $patient->HKID ?> />
                    </div>
                </div>
                <!-- Form Row-->
                <div class="row gx-3 mb-3">
                    <!-- Form Group (phone number)-->
                    <div class="col-md-6">
                        <label class="small mb-1" for="inputPhone">Phone number</label>
                        <input class="form-control" id="inputPhone" type="tel" placeholder="Enter your phone number" value=<?= $patient->phone ?> />
                    </div>
                    <!-- Form Group (birthday)-->
                    <div class="col-md-6">
                        <label class="small mb-1" for="inputBirthday">Birthday</label>
                        <input class="form-control" id="inputBirthday" type="text" name="birthday" placeholder="Enter your birthday" value=<?= $patient->date_of_birth ?> />
                    </div>
                </div>
                <!-- Save changes button-->
                <button class="btn btn-primary" type="button">Save changes</button>
            </form>
        </div>
    </div>