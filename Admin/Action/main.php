<div class="main">
    <div class="row mx-0 head-main py-3 rounded pe-3">
        <div class="col-6 col-lg-3">
            <span class="btn-add btn btn-primary">
                <i class="fa-solid fa-plus"></i>
                Add
            </span>
        </div>
        <div class="col-6 col-lg-3 d-flex justify-content-center align-items-center box-sort">
            <select name="sort_by" id="sort_by">
               
            </select>
            <select name="order" id="order">
                <option value="desc">desc</option>
                <option value="asc">asc</option>
            </select>
        </div>
        <div class="mt-2 d-lg-none w-100"></div>
        <div class="col-12 col-lg-6 box-search d-flex pe-0">
            <input class="h-100" type="text" name="txt-text-search" id="txt-text-search" placeholder="Input text to search">
            <select class="h-100" name="field-search" id="field-search">
                
            </select>
            <div class="h-100 d-flex justify-content-center align-items-center btn-search">
                <i class="fa-solid fa-magnifying-glass"></i>
            </div>
        </div>
    </div>
    <div class="w-100 mt-3 box-table rounded">
        <table class="table table-bordered table-hover tbl-data">
            <!-- <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Gender</th>
                <th>Phone</th>
                <th>Address</th>
            </tr>
            <tr>
                <td>1</td>
                <td>Heng</td>
                <td>Male</td>
                <td>0987654321</td>
                <td>Phnom Penh</td>
            </tr>
            <tr>
                <td>1</td>
                <td>Heng</td>
                <td>Male</td>
                <td>0987654321</td>
                <td>Phnom Penh</td>
            </tr> -->
        </table>
    </div>
    <div class="row mx-0 mt-3 box-pagination rounded">
        <div class="col-12 d-flex justify-content-end">
            <div class="pagination d-flex gap-2">
                <select name="num-select" id="num-record">
                    <option value="2">2</option>
                    <option value="5">5</option>
                    <option value="10">10</option>
                    <option value="20">20</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                    <option value="250">250</option>
                </select>
                <div class="back px-4" style="cursor: pointer;">
                    <i class="fa-solid fa-angles-left"></i>
                </div>
                <div class="detail-page"><span class="stand-page"></span> / <span class="num-page"></span> page</div>
                <div class="next px-4" style="cursor: pointer;">
                <i class="fa-solid fa-angles-right"></i>
                </div>
            </div>
        </div>
    </div>
</div>