<?php
    include "../connect/connect.php";
    include "../Composible/Enum/StatusType.php";
    $sql = "SELECT * FROM category WHERE Status = ".StatusType::ENABLE." ORDER BY OD,Category_ID DESC";

?>
<div class="row mt-4">
    <div class="col-2"></div>
    <div class="col-8">
        <div class="form-box w-100 px-3 pb-3 bg-light">
            <div class="w-100 d-flex justify-content-between align-items-center py-3 form-head">
                <h3>News</h3>
                <i class="fa-solid fa-xmark btn-cancel-form"></i>
            </div>
            <div class="border"></div>
            <form class="frm-data mt-2">
                <div class="row">
                    <div class="col-12 col-lg-4 d-flex justify-content-center flex-column align-items-center">
                        <label for="photo">Upload photo</label>
                        <div class="photo mt-2">
                        <input type="file" name="img" id="img">
                        </div>
                        <input type="text" style="opacity: 0" name="txt-img" id="txt-img">
                    </div>
                    <div class="col-12 col-lg-8">
                        <div class="row">
                            <div class="col-12" style="display: none">
                                <label for="id">ID <span class="text-danger">*</span></label>
                                <input type="text" name="id" id="id" placeholder="News ID" class="form-control mt-2" readonly>
                            </div>
                            <div class="col-12">
                                <input type="text" name="check-upd" id="check-upd" value='0' style="display: none">
                                <label for="category_id">Category <span class="text-danger">*</span></label>
                                <select name="category_id" id="category_id" class="form-control mt-2">
                                    <option value="0">Please select</option>
                                    <?php
                                        $result = $con->query($sql);
                                        while($col = $result->fetch_array()){
                                            ?>
                                            <option value="<?php echo $col[0]?>"><?php echo $col[1]?></option>
                                            <?php
                                        }
                                    ?>
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="title">Title <span class="text-danger">*</span></label>
                                <input type="text" name="title" id="title" placeholder="Title" class="form-control mt-2">
                            </div>
                            <div class="col-12">
                                <label for="is_live">Is live</label>
                                <select name="is_live" id="is_live" class="form-control mt-2">
                                    <option value="1">No Live</option>
                                    <option value="2">Live</option>
                                </select>
                            </div>
                            <div class="col-12 box-live">
                                <label for="live">Live <span class="text-danger">*</span></label>
                                <input type="text" name="live" id="live" placeholder="Live" class="form-control mt-2">
                            </div>
                            <div class="col-12">
                                <label for="status">Status</label>
                                <select name="status" id="status" class="form-control mt-2">
                                    <option value="1">Enable</option>
                                    <option value="0">Disable</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-6">
                        <label for="location">Location</label>
                        <select name="location" id="location" class="form-control mt-2">
                            <option value="0">Please select</option>
                            <option value="1">Top News</option>
                            <option value="2">Second News</option>
                        </select>
                    </div>
                    <div class="col-12 col-lg-6">
                        <label for="od">Order<span class="text-danger">*</span></label>
                        <input type="text" name="od" id="od" placeholder="Order" class="form-control mt-2">
                    </div>
                    <div class="col-12">
                        <label for="description">Description</label>
                        <textarea name="description" id="description" class="form-control mt-2" placeholder="Description">

                        </textarea>
                    </div>
                    <div class="border my-2 mt-3"></div>
                    <div class="col-12 d-flex justify-content-end">
                    <span class="btn-save btn btn-primary mt-3"><i class="fa-regular fa-floppy-disk"></i> Save</span>
                    <span class="btn-save-new btn btn-primary mt-3 ms-2"><i class="fa-regular fa-floppy-disk"></i> Save New</span>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="col-2"></div>
</div>