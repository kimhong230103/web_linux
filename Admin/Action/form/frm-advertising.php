<div class="row mt-4">
    <div class="col-2"></div>
    <div class="col-8">
        <div class="form-box w-100 px-3 pb-3 bg-light">
            <div class="w-100 d-flex justify-content-between align-items-center py-3 form-head">
                <h3>Advertising</h3>
                <i class="fa-solid fa-xmark btn-cancel-form"></i>
            </div>
            <div class="border"></div>
            <form class="frm-data mt-2">
                <div class="row">
                    <div class="col-4 d-flex justify-content-center flex-column align-items-center">
                        <label for="photo">Upload photo <span class="text-danger"></span></label>
                        <div class="photo mt-2">
                            <input type="file" name="img" id="img">
                        </div>
                        <input type="text" style="opacity: 0" name="txt-img" id="txt-img">
                    </div>
                    <div class="col-8">
                        <div class="row">
                            <input type="text" name="check-upd" id="check-upd" value='0' style="display: none">
                            <div class="col-12" style="display: none">
                                <label for="id">ID</label>
                                <input type="text" name="id" id="id" placeholder="ID" class="form-control mt-2" readonly>
                            </div>
                            <div class="col-12">
                                <label for="type">Type <span class="text-danger">*</span></label>
                                <select name="type" id="type" class="form-select mt-2">
                                    <option value="0">Please select type</option>
                                    <option value="1">Banner</option>
                                    <option value="2">Link From Youtube</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="url">Url <span class="text-danger"></span></label>
                                <input type="text" name="url" id="url" placeholder="url" class="form-control mt-2">
                            </div>
                            <div class="col-12">
                                <label for="location">Location <span class="text-danger">*</span></label>
                                <select name="location" id="location" class="form-control mt-2">
                                    <option value="0">Please select</option>
                                    <option value="1">Home Page</option>
                                    <option value="2">Detail Page</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="status">Status</label>
                                <select name="status" id="status" class="form-control mt-2">
                                    <option value="1">Enable</option>
                                    <option value="0">Disable</option>
                                </select>
                            </div>
                            <div class="col-12 d-flex justify-content-end">
                                <span class="btn-save btn btn-primary mt-3"><i class="fa-regular fa-floppy-disk"></i> Save</span>
                                <span class="btn-save-new btn btn-primary mt-3 ms-2"><i class="fa-regular fa-floppy-disk"></i> Save New</span>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="col-2"></div>
</div>