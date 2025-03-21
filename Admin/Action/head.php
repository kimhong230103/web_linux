<div class="position-fixed top-0 head-admin">
    <div class="row h-100">
        <div class="col-3 h-00 d-flex align-items-center" style="font-size: 20px">
            <i class="fa-solid fa-bars min-992-disable"></i>
            <i class="fa-solid fa-list max-992-disable"></i>
            <i class="fa-solid fa-table-cells-large max-992-disable"></i> &nbsp;&nbsp;
            <?php if(isset($_GET['logout'])){echo '<span class="text-danger">Logout</span>';}else{echo '<span>'.$_SESSION['email'].'</span>';} ?>
        </div>
        <div class="col-5"></div>
        <div class="col-4 h-100 d-flex justify-content-end align-items-center gap-2 position-relative">
            <img class="rounded-circle" style="width: 35px; height: 35px;object-fit:cover;" src="../Image/profile.png" alt="">
            <span style="border-right: thin solid #ccc; padding-right: 10px"><?php echo $_SESSION['username']; ?>(  <?php echo $_SESSION['role']; ?>)</span>
            <i class="fa-solid fa-gear setting-bar" style="font-size: 20px"></i>
            <ul class="list-of-setting card">
                <li><i class="fa-solid fa-gear" style="font-size: 18px"></i> Setting</li>
                <li>
                    <a href="?logout" class="text-danger">
                        <i class="fa-solid fa-right-from-bracket"></i> 
                        Logout
                    </a>
                </li>
            </ul>
        </div>
        </div>
</div>