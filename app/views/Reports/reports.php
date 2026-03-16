<div class="container-fluid">
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-desktop me-1"></i>
            <?= $menu . " Management" ?>
        </div>
        <div class="card-body h-40">
            <!-- Tombol dengan ikon -->
            <div class="row justify-content-center">
                <div class="col-xl-12">
                    <?= Flash::renderFromSession()?>
                </div>
                <?php  if(is_logged_in()) :?>
                <div class="col-xl-4 text-center">
                    <a href="<?= BASE_URL?>reports/set_up_manpower" class="btn-modern btn-colour4">Set Up Manpower <span class="icon-lg">✏️</span></a>
                </div>
                <div class="col-xl-4 text-center">
                    <a href="<?= BASE_URL?>machines/equipment_status" class="btn-modern btn-colour5">Equipment Status <span class="icon-lg">🛻</span></a>
                </div>
                <!-- <div class="col-xl-4 text-center">
                    <a href="<?= BASE_URL?>reports/export_om" class="btn-modern btn-colour6">Export OM Report  <span class="icon-lg">📑</span></a>
                </div> -->
                <?php endif;?>
            </div>
            <div class="row justify-content-center">
                <div class="col-xl-4 text-center">
                    <a href="<?= BASE_URL?>reports/onboard" class="btn-modern btn-colour1">Onboard <span class="icon-lg">👷🏼‍♂️</span></a>
                </div>
                <div class="col-xl-4 text-center">
                    <a href="<?= BASE_URL?>reports/offboard" class="btn-modern btn-colour2">Offboard <span class="icon-lg">👷🏼</span></a>
                </div>
                <!-- <div class="col-xl-4 text-center">
                    <a href="<?= BASE_URL?>reports/haulage" class="btn-modern btn-colour3">Haulage <span class="icon-lg">👷🏽</span></a>
                </div> -->
            </div> 
        </div>  
    </div>
</div>
