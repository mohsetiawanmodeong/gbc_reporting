<div class="container-fluid">
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-desktop me-1"></i>
            <?= $menu . " Management" ?>
        </div>
        <div class="card-body h-40">
            <a href="<?= BASE_URL?>reports/" class="btn btn-warning mb-3" ><i class="fas fa-arrow-left me-1"></i> Back</a>
            <!-- Tombol dengan ikon -->
            <div class="row">
                <div class="col-md-4">
                    <h3>
                        <?= $date_shift . " Crew " .$_SESSION["crew"] . " " . $shift  ?>
                        <input readonly class="d-none" tyCpe="date" name="date" id="date" value="<?php
                            $now = date("H:i");
                            if ($now >= "00:01" && $now <= "06:00") {
                                echo date("Y-m-d", strtotime("-1 day")); // yesterday
                            } else {
                                echo date("Y-m-d"); // today
                            }
                        ?>">
                        <input readonly class="btn btn-outline-secondary " type="datetime-local" name="date_man" id="date_man" value="<?=  date('Y-m-d H:i:s');?>">
                    </h3>
                </div> 
            </div>
<div class="row">
   <div class="col-md-4">
<table class="table table-striped table-hover align-middle">
  <thead>
    <tr>
      <th>Name</th>
      <th>Status</th>
    </tr>
  </thead>
  <tbody>
    <?php $i=1; foreach ($employees as $data): ?>
      <tr>
        <td>
          <input readonly type="text" class="form-control-plaintext" value="<?= htmlspecialchars($data['name']) ?>">
        </td>
        <td>
          <select class="form-control status-select"  data-id="<?= $data["id"]; ?>" id="status<?= $i?>" name="status<?= $i++?>" required>
                        <option value="0">Select Status</option>
                        <option value="6" <?php foreach($reports as $data2):?><?= $data2["status"] == "6" &&  $data["id"] == $data2["id_employee"]? "selected" : ""; ?> <?php endforeach; ?>>Supervisior</option>
                        <option style="color:red;" value="1" <?php foreach($reports as $data2):?><?= $data2["status"] == "1" &&  $data["id"] == $data2["id_employee"]? "selected" : ""; ?> <?php endforeach; ?>>(Onboard) DMLZ</option>
                        <option style="color:red;" value="2" <?php foreach($reports as $data2):?><?= $data2["status"] == "2" &&  $data["id"] == $data2["id_employee"]? "selected" : ""; ?> <?php endforeach; ?>>(Onboard) BG</option>
                        <!-- <option style="color:red;" value="3" <?php foreach($reports as $data2):?><?= $data2["status"] == "3" &&  $data["id"] == $data2["id_employee"]? "selected" : ""; ?> <?php endforeach; ?>>(Onboard) PB4</option> -->
                        <option style="color:red;" value="4" <?php foreach($reports as $data2):?><?= $data2["status"] == "4" &&  $data["id"] == $data2["id_employee"]? "selected" : ""; ?> <?php endforeach; ?>>(Onboard) OB4</option>
                        <option style="color:red;" value="5" <?php foreach($reports as $data2):?><?= $data2["status"] == "5" &&  $data["id"] == $data2["id_employee"]? "selected" : ""; ?> <?php endforeach; ?>>(Onboard) TERA</option>
                        <option style="color:red;" value="7" <?php foreach($reports as $data2):?><?= $data2["status"] == "7" &&  $data["id"] == $data2["id_employee"]? "selected" : ""; ?> <?php endforeach; ?>>(Onboard) Leave</option>
                        <option style="color:red;" value="8" <?php foreach($reports as $data2):?><?= $data2["status"] == "8" &&  $data["id"] == $data2["id_employee"]? "selected" : ""; ?> <?php endforeach; ?>>(Onboard) MCU</option>
                        <option style="color:red;" value="9" <?php foreach($reports as $data2):?><?= $data2["status"] == "9" &&  $data["id"] == $data2["id_employee"]? "selected" : ""; ?> <?php endforeach; ?>>(Onboard) Sick</option>
                        <option style="color:red;" value="10" <?php foreach($reports as $data2):?><?= $data2["status"] == "10" &&  $data["id"] == $data2["id_employee"]? "selected" : ""; ?> <?php endforeach; ?>>(Onboard) Change Off</option>
                        <option style="color:red;" value="11" <?php foreach($reports as $data2):?><?= $data2["status"] == "11" &&  $data["id"] == $data2["id_employee"]? "selected" : ""; ?> <?php endforeach; ?>>(Onboard) Training</option>
                        <option style="color:red;" value="12" <?php foreach($reports as $data2):?><?= $data2["status"] == "12" &&  $data["id"] == $data2["id_employee"]? "selected" : ""; ?> <?php endforeach; ?>>(Onboard) Permit</option>
                        <option style="color:red;" value="13" <?php foreach($reports as $data2):?><?= $data2["status"] == "13" &&  $data["id"] == $data2["id_employee"]? "selected" : ""; ?> <?php endforeach; ?>>(Onboard) Annual Refresher</option>
                        <option style="color:red;" value="14" <?php foreach($reports as $data2):?><?= $data2["status"] == "14" &&  $data["id"] == $data2["id_employee"]? "selected" : ""; ?> <?php endforeach; ?>>(Onboard) No Info</option>
                        <option style="color:green;" value="15" <?php foreach($reports as $data2):?><?= $data2["status"] == "15" &&  $data["id"] == $data2["id_employee"]? "selected" : ""; ?> <?php endforeach; ?>>(Offboard) DMLZ</option>
                        <option style="color:green;" value="16" <?php foreach($reports as $data2):?><?= $data2["status"] == "16" &&  $data["id"] == $data2["id_employee"]? "selected" : ""; ?> <?php endforeach; ?>>(Offboard) BG</option>
                        <!-- <option style="color:green;" value="17" <?php foreach($reports as $data2):?><?= $data2["status"] == "17" &&  $data["id"] == $data2["id_employee"]? "selected" : ""; ?> <?php endforeach; ?>>(Offboard) PB 4</option> -->
                        <!-- <option style="color:green;" value="18" <?php foreach($reports as $data2):?><?= $data2["status"] == "18" &&  $data["id"] == $data2["id_employee"]? "selected" : ""; ?> <?php endforeach; ?>>(Offboard) OB 4</option> -->
                        <!-- <option style="color:green;" value="19" <?php foreach($reports as $data2):?><?= $data2["status"] == "19" &&  $data["id"] == $data2["id_employee"]? "selected" : ""; ?> <?php endforeach; ?>>(Offboard) TERA</option> -->
                        <option style="color:green;" value="20" <?php foreach($reports as $data2):?><?= $data2["status"] == "20" &&  $data["id"] == $data2["id_employee"]? "selected" : ""; ?> <?php endforeach; ?>>(Offboard) Leave</option>
                        <option style="color:green;" value="21" <?php foreach($reports as $data2):?><?= $data2["status"] == "21" &&  $data["id"] == $data2["id_employee"]? "selected" : ""; ?> <?php endforeach; ?>>(Offboard) MCU</option>
                        <option style="color:green;" value="22" <?php foreach($reports as $data2):?><?= $data2["status"] == "22" &&  $data["id"] == $data2["id_employee"]? "selected" : ""; ?> <?php endforeach; ?>>(Offboard) Sick</option>
                        <option style="color:green;" value="23" <?php foreach($reports as $data2):?><?= $data2["status"] == "23" &&  $data["id"] == $data2["id_employee"]? "selected" : ""; ?> <?php endforeach; ?>>(Offboard) Change off</option>
                        <option style="color:green;" value="24" <?php foreach($reports as $data2):?><?= $data2["status"] == "24" &&  $data["id"] == $data2["id_employee"]? "selected" : ""; ?> <?php endforeach; ?>>(Offboard) Training</option>
                        <option style="color:green;" value="25" <?php foreach($reports as $data2):?><?= $data2["status"] == "25" &&  $data["id"] == $data2["id_employee"]? "selected" : ""; ?> <?php endforeach; ?>>(Offboard) Permit</option>
                        <option style="color:green;" value="26" <?php foreach($reports as $data2):?><?= $data2["status"] == "26" &&  $data["id"] == $data2["id_employee"]? "selected" : ""; ?> <?php endforeach; ?>>(Offboard) Annual Refresher</option>
                        <option style="color:green;" value="27" <?php foreach($reports as $data2):?><?= $data2["status"] == "27" &&  $data["id"] == $data2["id_employee"]? "selected" : ""; ?> <?php endforeach; ?>>(Offboard) No Info</option>
                        <option style="color:blue;" value="28" <?php foreach($reports as $data2):?><?= $data2["status"] == "28" &&  $data["id"] == $data2["id_employee"]? "selected" : ""; ?> <?php endforeach; ?>>(Haulage) DMLZ</option>
                        <!-- <option style="color:blue;" value="29" <?php foreach($reports as $data2):?><?= $data2["status"] == "29" &&  $data["id"] == $data2["id_employee"]? "selected" : ""; ?> <?php endforeach; ?>>(Haulage) BG</option> -->
                        <!-- <option style="color:blue;" value="30" <?php foreach($reports as $data2):?><?= $data2["status"] == "30" &&  $data["id"] == $data2["id_employee"]? "selected" : ""; ?> <?php endforeach; ?>>(Haulage) PB 4</option> -->
                        <!-- <option style="color:blue;" value="31" <?php foreach($reports as $data2):?><?= $data2["status"] == "31" &&  $data["id"] == $data2["id_employee"]? "selected" : ""; ?> <?php endforeach; ?>>(Haulage) OB 4</option> -->
                        <!-- <option style="color:blue;" value="32" <?php foreach($reports as $data2):?><?= $data2["status"] == "32" &&  $data["id"] == $data2["id_employee"]? "selected" : ""; ?> <?php endforeach; ?>>(Haulage) TERA</option> -->
                        <option style="color:blue;" value="33" <?php foreach($reports as $data2):?><?= $data2["status"] == "33" &&  $data["id"] == $data2["id_employee"]? "selected" : ""; ?> <?php endforeach; ?>>(Haulage) Leave</option>
                        <option style="color:blue;" value="34" <?php foreach($reports as $data2):?><?= $data2["status"] == "34" &&  $data["id"] == $data2["id_employee"]? "selected" : ""; ?> <?php endforeach; ?>>(Haulage) MCU</option>
                        <option style="color:blue;" value="35" <?php foreach($reports as $data2):?><?= $data2["status"] == "35" &&  $data["id"] == $data2["id_employee"]? "selected" : ""; ?> <?php endforeach; ?>>(Haulage) Sick</option>
                        <option style="color:blue;" value="36" <?php foreach($reports as $data2):?><?= $data2["status"] == "36" &&  $data["id"] == $data2["id_employee"]? "selected" : ""; ?> <?php endforeach; ?>>(Haulage) Change off</option>
                        <option style="color:blue;" value="37" <?php foreach($reports as $data2):?><?= $data2["status"] == "37" &&  $data["id"] == $data2["id_employee"]? "selected" : ""; ?> <?php endforeach; ?>>(Haulage) Training</option>
                        <option style="color:blue;" value="38" <?php foreach($reports as $data2):?><?= $data2["status"] == "38" &&  $data["id"] == $data2["id_employee"]? "selected" : ""; ?> <?php endforeach; ?>>(Haulage) Permit</option>
                        <option style="color:blue;" value="39" <?php foreach($reports as $data2):?><?= $data2["status"] == "39" &&  $data["id"] == $data2["id_employee"]? "selected" : ""; ?> <?php endforeach; ?>>(Haulage) Annual Refresher</option>
                        <option style="color:blue;" value="40" <?php foreach($reports as $data2):?><?= $data2["status"] == "40" &&  $data["id"] == $data2["id_employee"]? "selected" : ""; ?> <?php endforeach; ?>>(Haulage) No Info</option>
                </select>

        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
   </div> 
</div>

        </div>  
    </div>
</div>


<script>
const BASE_URL = "<?= BASE_URL ?>"; 
</script>