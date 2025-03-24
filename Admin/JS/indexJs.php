<script>
    // import { showMain } from "../composibles/method";
$(document).ready(function(){
    let body = $('body');
    let tbl= $('.tbl-data');
    let popup= `<div class="w-100 h-100 position-fixed top-0 start-0 popup"></div>`;
    let popup_white= `<div class="w-100 h-100 position-fixed top-0 start-0 popup_white"></div>`;
    let loading=`<div class="w-100 h-100 position-fixed top-0 start-0 popup d-flex justify-content-center align-items-center">
                    <div class="loading">
                        <img width="230px" src="../Image/loading.gif" alt="">
                    </div>
                </div>`;
    
    var form_name=[
        'frm-category',
        'frm-news',
        'frm-advertising',
        '',
        '',
        'frm-faq'
    ];
    var field_option_search=[
        {
            "0 0":"ID",
            "1 1":"Name"
        },
        {
            "0 0":"ID",
            "1 1":"Title",
            "2 1":"Category"
        },
        {
            "0 0":"ID",
            "1 0":"Location",
            "2 0":"Type"
        },
        {},{},
        {
            "0 0":"ID",
            "1 1":"Question",
            "2 1":"Answer"
        }
    ]
    var field_option_sort=[
        {
            "0 0":"ID",
            "1 1":"Name",
            "2 2":"Order"
        },
        {
            "0 0":"ID",
            "1 1":"Title",
            "2 2":"View",
            "3 3":"Order"
        },
        {
            "0 0":"ID",
            "1 1":"Location",
            "2 2":"Type",
            "3 3":"Status"
        },{},{},
        {
            "0 0":"ID",
            "1 1":"Question",
            "2 2":"Answer",
            "3 3":"Order"
        }
    ]
    const table_array=['category','news','advertising','content','content','content'];
    const acction_array=['category-action','news-action','advertising-action','about-action','contact-action','faq-action'];
    var frm_li= -1;
    var trIndex=0;
    var num_page=0;
    var stand_page=1;
    var num_record= $('#num-record').val();
    var start=0;
    var end = $('#num-record').val();
    var count = 0;
    var field_search='';
    var text_search='';
    var isSearch=0;
    var field_sort_by='';
    var order_by=body.find('#order').val();
    var isSort = false;
    const showMain =(liOut)=>{
    if(liOut < 0){
        $('.main').hide();
    }else{
        $('.main').show();
    }
}
    $('.btn-add').click(function(){
        body.append(popup);
        body.append(loading);
        body.find('.popup').first().load("../Action/form/"+form_name[frm_li]+".php", function(responseTxt, statusTxt, xhr){
            if(statusTxt == "success"){
                getAutoID();
                body.find('.frm-data .btn-save-new').show();
                body.find('.frm-data .btn-save').html('<i class="fa-regular fa-floppy-disk"></i> Save');
                body.find('.popup').last().remove();
                if(frm_li==1){
                    let is_live = body.find('.frm-data #is_live').val();
                    checkLive(is_live);
                }
            }
                
            if(statusTxt == "error")
              alert("Error: " + xhr.status + ": " + xhr.statusText);
          });
    });

    body.on('click','.side-bar ul li',function(){
        frm_li = $(this).data('li');
        
        showMain(frm_li);
        start=0;
        end = $('#num-record').val();
        if(frm_li==0){
            getDataTableCategory();
        }
        else if(frm_li==1){
            getDataTableNews();
        }
        else if(frm_li==2){
            getDataTableAdvertising();
        }
        else if(frm_li==5){
            getDataTableFAQ();
        }
        var field = field_option_search[frm_li];
        var optionSearch = '<option value="0">----- Please select option ------</option>';
        for(var key in field){
            optionSearch += '<option value="'+key+'">'+field[key]+'</option>';
            // $('#field-search').append('<option value="'+key+'">'+field[key]+'</option>');
        }
        $('#field-search').html(optionSearch);

        var optionSort = ' <option value="0">Sort by</option>';
        var sort_field = field_option_sort[frm_li];
        for(var key in sort_field){
            optionSort += '<option value="'+key+'">'+sort_field[key]+'</option>';
            // $('#sort_by').append('<option value="'+key+'">'+sort_field[key]+'</option>');
        }
        $('#sort_by').html(optionSort);
    })

    body.on('change','#order',function(){
        body.find('#sort_by').val(0);
    })

    //Sort by
    
    body.on('change','#sort_by',function(){
        // alert($(this).val());
        // alert(body.find('#order').val());
        if($(this).val()==0){
            start=0;
            end = $('#num-record').val();
            field_sort_by='';
            order_by="desc";
            body.find('#order').val('desc');
            getDataTableCategory();
            return;
        }
        isSort = true;
        order_by = body.find('#order').val();
        field_sort_by = $(this).val();
        if(frm_li==0){
            getDataTableCategory();
        }else if(frm_li==1){
            getDataTableNews();
        }else if(frm_li==2){
            getDataTableAdvertising();
        }
        else if(frm_li==5){
            getDataTableFAQ();
        }
        
        isSort = false;
    })

    body.on('click','.btn-cancel-form',function(){
        body.find('.popup').remove();
    })

    //Save  date to database
    body.on('click','.btn-save',function(){
        save($(this),'btnSave');
    })
    //Save new  date to database
    body.on('click','.btn-save-new',function(){
        save($(this));
    })

    //save data

    function save(btn_this,typeBtn=null){
        var check_upd=body.find('.frm-data #check-upd').val();
        body.append(loading);
        var btnType=typeBtn;
        var eThis = btn_this;
        var frm = eThis.closest('form.frm-data');
        var frm_data = new FormData(frm[0]);
        $.ajax({
            url:'../Action/activities/'+acction_array[frm_li]+'.php',
            type:'POST',
            data:frm_data,
            contentType:false,
            cache:false,
            processData:false,
            dataType:"json",
            beforeSend:function(){
                    //work before success    
            },
            success:function(data){   
                    //work after success  
                // if(data['upd']){
                //     if(frm_li==0){
                //         tbl.find('tr:eq('+trIndex+')').find('td:eq(1)').text(body.find('.frm-data #name').val());
                //         tbl.find('tr:eq('+trIndex+')').find('td:eq(2) img').attr('alt',body.find('.frm-data #txt-img').val());
                //         tbl.find('tr:eq('+trIndex+')').find('td:eq(2) img').attr('src','../Action/Move_Image/'+body.find('.frm-data #txt-img').val());
                //         tbl.find('tr:eq('+trIndex+')').find('td:eq(3)').text(body.find('.frm-data #od').val());
                //         var status_num=body.find('.frm-data #status').val();
                //         if(status_num==1){
                //             var status=`<span class="btn status-enable">Enable</span>`
                //         }else{
                //             var status=`<span class="btn status-disable">Disable</span>`
                //         }
                //         tbl.find('tr:eq('+trIndex+')').find('td:eq(4)').html(status);
                //         body.find('.frm-data').find('.photo').css({"background-image":"url(../Image/photo_Placeholder.jpg"});
                //         body.find('.frm-data').find('#txt-img').val('');
                //     }
                    
                // }else{
                    if(frm_li==0){
                        getDataTableCategory();
                    }
                    else if(frm_li==1){
                        getDataTableNews();
                    }
                    else if(frm_li==2){
                        getDataTableAdvertising();
                    }
                    else if(frm_li==5){
                        getDataTableFAQ();
                    }
                // }
                body.find('.popup').last().remove();  
                if(btnType=='btnSave'){
                    body.find('.popup').remove();
                } 
                getAutoID();
                // getDataTableCategory();    
                
            }				
        }); 
    }

    //Search

    body.on('click','.btn-search',function(){
        isSearch=1;
        text_search = body.find('#txt-text-search').val();
        field_search = body.find('#field-search').val();
        if(text_search==''){
            alert('Please input text to search');
            body.find('#txt-text-search').focus();
            return
        }
        if(field_search==''){
            alert('Please select field to search');
            return
        }
        start=0;
        end = $('#num-record').val();
        if(frm_li==0){
            getDataTableCategory();
        }else if(frm_li==1){
            getDataTableNews();
        }else if(frm_li==2){
            getDataTableAdvertising();
        }
        else if(frm_li==5){
            getDataTableFAQ();
        }
        isSearch=0;
        body.find('#txt-text-search').val('');
        body.find('#field-search').val(0);
    })

    //choose image

    body.on('change','.frm-data #img',function(){
        body.append(loading);
        var eThis=$(this);
        var frm = eThis.closest('form.frm-data');
        var frm_data = new FormData(frm[0]);
        $.ajax({
            url:'../Action/activities/MoveImageAction.php',
            type:'POST',
            data:frm_data,
            contentType:false,
            cache:false,
            processData:false,
            dataType:"json",
            beforeSend:function(){
                    //work before success    
            },
            success:function(data){   
                    //work after success 
                $('.photo').css({"background-image":"url(../Action/Move_Image/"+data['imgName']+")"});
                $('#txt-img').val(data['imgName']);
                body.find('.popup').last().remove();
            }				
        });
    })


    //style to control side bar , header , and main
    $('.side-bar').on('click',"ul li",function(){
        $('.side-bar ul li').removeClass('active');
        $(this).addClass('active');
    })
    $('.fa-list').click(function(){
        $(this).hide();
        $('.fa-table-cells-large').show();
        $('.side-bar ul li span').hide();
        $('.logo-news').hide();
        $('.side-bar').addClass('side-bar-edit');
        $('.head-admin').addClass('head-admin-edit');
        $('.main').addClass('main-edit');
    })
    $('.fa-table-cells-large').click(function(){
        $(this).hide();
        $('.fa-list').show();
        $('.side-bar ul li span').show();
        $('.logo-news').show();
        $('.side-bar').removeClass('side-bar-edit');
        $('.head-admin').removeClass('head-admin-edit');
        $('.main').removeClass('main-edit');
    });

    //Change num record

    body.on('change','#num-record',function(){
        num_record=$(this).val();
        stand_page=1;
        start=0;
        end=num_record;
        if(frm_li==0){
            getDataTableCategory();
        }
        else if(frm_li==1){
            getDataTableNews();
        }
        else if(frm_li==2){
            getDataTableAdvertising();
        }
        else if(frm_li==5){
            getDataTableFAQ();
        }
    })
    //next page

    body.on('click','.next',function(){
        stand_page++;
        start+=parseInt(end);
        if(stand_page>num_page){
            stand_page=1;
            start=0;
        }
        if(frm_li==0){
            getDataTableCategory();
        }
        else if(frm_li==1){
            getDataTableNews();
        }
        else if(frm_li==2){
            getDataTableAdvertising();
        }
        else if(frm_li==5){
            getDataTableFAQ();
        }
    })

    //back page

    body.on('click','.back',function(){
        stand_page--;
        start-=parseInt(end);
        if(stand_page<=0){
            stand_page=num_page;
            var mod = count%num_record;
            if(mod==0){
                start=count-num_record;
            }else{
                start=count-mod;
            }
        }
        if(frm_li==0){
            getDataTableCategory();
        }
        else if(frm_li==1){
            getDataTableNews();
        }
        else if(frm_li==2){
            getDataTableAdvertising();
        }
        else if(frm_li==5){
            getDataTableFAQ();
        }
    })

    //get data for table category

    function getDataTableCategory(){
        count = 0;
        body.append(loading)
        var tr=`<tr>
                    <th width="80px">ID</th>
                    <th>Name</th>
                    <th width="80px">Image</th>
                    <th width="80px">Order</th>
                    <th width="100px">Status</th>
                    <th width="120px">Action</th>
                </tr>`;
                $.ajax({
                    url:'../Action/activities/getDataTableCategory.php',
                    type:'POST',
                    data:{
                        start:start,
                        end:end,
                        isSearch:isSearch,
                        field_search:field_search,
                        text_search:text_search,
                        field_sort_by:field_sort_by,
                        order_by:order_by,
                        isSort:isSort
                    },
                    // contentType:false,
                    cache:false,
                    // processData:false,
                    dataType:"json",
                    beforeSend:function(){
                            //work before success    
                    },
                    success:function(data){   
                            //work after success  
                        data.forEach(item=>{
                            count = item.count;
                            if(item.Status==1){
                                var status=`<span class="btn status-enable">Enable</span>`
                            }else{
                                var status=`<span class="btn status-disable">Disable</span>`
                            }
                            tr+=`<tr>
                                    <td>${item.Category_ID}</td>
                                    <td>${item.Name}</td>
                                    <td><img src="../Action/Move_Image/${item.Img}" alt="${item.Img}"></td>
                                    <td>${item.OD}</td>
                                    <td>${status}</td>
                                    <td>
                                        <div class="dropdown">
                                            <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                Action
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li class="btn-edit"><a class="dropdown-item" href="#">Update</a></li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>`
                        })
                        num_page = Math.ceil(count/num_record);
                        $('.num-page').text(num_page);
                        $('.stand-page').text(stand_page);
                        tbl.html(tr);   
                        body.find('.popup').remove();     
                    }				
                }); 
        
    }

    //get data for table news

    function getDataTableNews(){
        count = 0;
        body.append(loading)
        var tr=`<tr>
                    <th width="80px">ID</th>
                    <th width="100px">Category</th>
                    <th>Title</th>
                    <th width="80px">Image</th>
                    <th width="80px">Views</th>
                    <th width="90px">Location</th>
                    <th width="80px">User</th>
                    <th width="80px">Order</th>
                    <th width="100px">Status</th>
                    <th width="110px">PostDate</th>
                    <th width="120px">Action</th>
                </tr>`;
                $.ajax({
                    url:'../Action/activities/getDataTableNews.php',
                    type:'POST',
                    data:{
                        start:start,
                        end:end,
                        isSearch:isSearch,
                        field_search:field_search,
                        text_search:text_search,
                        field_sort_by:field_sort_by,
                        order_by:order_by,
                        isSort:isSort
                    },
                    // contentType:false,
                    cache:false,
                    // processData:false,
                    dataType:"json",
                    beforeSend:function(){
                            //work before success    
                    },
                    success:function(data){   
                            //work after success  
                        data.forEach(item=>{
                            count = item.count;
                            if(item.status==1){
                                var status=`<span class="btn status-enable">Enable</span>`
                            }else{
                                var status=`<span class="btn status-disable">Disable</span>`
                            }
                            if(item.location==1){
                                var location=`<span data-location="${item.location}">Top news</span>`
                            }else{
                                var location=`<span data-location="${item.location}">Second news</span>`
                            }
                            tr+=`<tr>
                                    <td>${item.id}</td>
                                    <td data-category_id="${item.category_id}">${item.category_name}</td>
                                    <td>${item.title}</td>
                                    <td>
                                        <img src="../Action/Move_Image/${item.image}" alt="${item.image}">
                                    </td>
                                    <td>${item.view}</td>
                                    <td>${location}</td>
                                    <td>${item.user_id}</td>
                                    <td>${item.od}</td>
                                    <td>
                                        ${status}
                                    </td>
                                    <td>${item.post_date}</td>
                                    <td>
                                        <div class="dropdown">
                                            <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                Action
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li class="btn-edit"><a class="dropdown-item" href="#">Update</a></li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>`
                        })
                        num_page = Math.ceil(count/num_record);
                        $('.num-page').text(num_page);
                        $('.stand-page').text(stand_page);
                        tbl.html(tr);   
                        body.find('.popup').remove();     
                    }				
                }); 
        
    }

     //get data for table advertising

     function getDataTableAdvertising(){
        count = 0;
        body.append(loading)
        var tr=`<tr>
                    <th width="80px">ID</th>
                    <th width="100px">User</th>
                    <th width="80px">Image</th>
                    <th>Url</th>
                    <th width="100px">Type</th>
                    <th width="100px">Location</th>
                    <th width="100px">Status</th>
                    <th width="120px">Action</th>
                </tr>`;
                $.ajax({
                    url:'../Action/activities/getDataTableAdvertising.php',
                    type:'POST',
                    data:{
                        start:start,
                        end:end,
                        isSearch:isSearch,
                        field_search:field_search,
                        text_search:text_search,
                        field_sort_by:field_sort_by,
                        order_by:order_by,
                        isSort:isSort
                    },
                    // contentType:false,
                    cache:false,
                    // processData:false,
                    dataType:"json",
                    beforeSend:function(){
                            //work before success    
                    },
                    success:function(data){   
                            //work after success  
                        data.forEach(item=>{
                            count = item.count;
                            if(item.status==1){
                                var status=`<span class="btn status-enable">Enable</span>`
                            }else{
                                var status=`<span class="btn status-disable">Disable</span>`
                            }
                            if(item.type==1){
                                var type=`<span data-type="${item.type}">Banner</span>`
                            }else{
                                var type=`<span data-type="${item.type}">Link From Youtube</span>`
                            }
                            if(item.location==1){
                                var location=`<span data-location="${item.location}">Home Page</span>`
                            }
                            else{
                                var location=`<span data-location="${item.location}">Detail Page</span>`
                            }
                            tr+=`<tr>
                                    <td>${item.id}</td>
                                    <td>${item.user_id}</td>
                                    <td><img src="../Action/Move_Image/${item.image}" alt="${item.image}"></td>
                                    <td>${item.url}</td>
                                    <td>${type}</td>
                                    <td>${location}</td>
                                    <td>${status}</td>
                                    <td>
                                        <div class="dropdown">
                                            <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                Action
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li class="btn-edit"><a class="dropdown-item" href="#">Update</a></li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>`
                        })
                        num_page = Math.ceil(count/num_record);
                        $('.num-page').text(num_page);
                        $('.stand-page').text(stand_page);
                        tbl.html(tr);   
                        body.find('.popup').remove();     
                    }				
                }); 
        
    }

    
    //get data for table faq

    function getDataTableFAQ(){
        count = 0;
        body.append(loading)
        var tr=`<tr>
                    <th width="330px">Question</th>
                    <th>Answer</th>
                    <th width="80px">Order</th>
                    <th width="100px">Status</th>
                    <th width="120px">Action</th>
                </tr>`;
                $.ajax({
                    url:'../Action/activities/getDataTableContentFAQ.php',
                    type:'POST',
                    data:{
                        start:start,
                        end:end,
                        isSearch:isSearch,
                        field_search:field_search,
                        text_search:text_search,
                        field_sort_by:field_sort_by,
                        order_by:order_by,
                        isSort:isSort
                    },
                    // contentType:false,
                    cache:false,
                    // processData:false,
                    dataType:"json",
                    beforeSend:function(){
                            //work before success    
                    },
                    success:function(data){   
                            //work after success 
                            console.log("data168",data);
                             
                        data.forEach(item=>{
                            count = item.count;
                            if(item.Status==1){
                                var status=`<span class="btn status-enable">Enable</span>`
                            }else{
                                var status=`<span class="btn status-disable">Disable</span>`
                            }
                            tr+=`<tr>
                                    <td class="d-none">${item.id}</td>
                                    <td>${item.question}</td>
                                    <td>${item.answer}</td>
                                    <td>${item.OD}</td>
                                    <td>${status}</td>
                                    <td>
                                        <div class="dropdown">
                                            <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                Action
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li class="btn-edit"><a class="dropdown-item" href="#">Update</a></li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>`
                        })
                        num_page = Math.ceil(count/num_record);
                        $('.num-page').text(num_page);
                        $('.stand-page').text(stand_page);
                        tbl.html(tr);   
                        body.find('.popup').remove();     
                    }				
                }); 
        
    }

    //Insert category one row
    
    function insertCategory(){
        var id=body.find('.frm-data #id').val();
        var name=body.find('.frm-data #name').val();
        var od=body.find('.frm-data #od').val();
        var status_num=body.find('.frm-data #status').val();
        var img=body.find('.frm-data #txt-img').val();
        if(status_num==1){
            var status=`<span class="btn status-enable">Enable</span>`
        }else{
            var status=`<span class="btn status-disable">Disable</span>`
        }
        var tr =`<tr>
                    <td>${id}</td>
                    <td>${name}</td>
                    <td><img src="../Action/Move_Image/${img}" alt="${img}"></td>
                    <td>${od}</td>
                    <td>${status}</td>
                    <td>
                        <div class="dropdown">
                            <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Action
                            </button>
                            <ul class="dropdown-menu">
                                <li class="btn-edit"><a class="dropdown-item" href="#">Update</a></li>
                            </ul>
                        </div>
                    </td>
                </tr>`;
        tbl.find('tr:eq(0)').after(tr);
        body.find('.frm-data #name').val('');
        body.find('.frm-data #status').val(1);
        body.find('.frm-data').find('.photo').css({"background-image":"url(../Image/photo_Placeholder.jpg"});
        body.find('.frm-data').find('#txt-img').val('');
    }
    
    //Insert news one row
    
    function insertNews(){
        var id=body.find('.frm-data #id').val();
        var name=body.find('.frm-data #name').val();
        var od=body.find('.frm-data #od').val();
        var status_num=body.find('.frm-data #status').val();
        var img=body.find('.frm-data #txt-img').val();
        if(status_num==1){
            var status=`<span class="btn status-enable">Enable</span>`
        }else{
            var status=`<span class="btn status-disable">Disable</span>`
        }
        var tr =`<tr>
                    <td>${id}</td>
                    <td>${name}</td>
                    <td><img src="../Action/Move_Image/${img}" alt="${img}"></td>
                    <td>${od}</td>
                    <td>${status}</td>
                    <td>
                        <div class="dropdown">
                            <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Action
                            </button>
                            <ul class="dropdown-menu">
                                <li class="btn-edit"><a class="dropdown-item" href="#">Update</a></li>
                            </ul>
                        </div>
                    </td>
                </tr>`;
        tbl.find('tr:eq(0)').after(tr);
        body.find('.frm-data #name').val('');
        body.find('.frm-data #status').val(1);
        body.find('.frm-data').find('.photo').css({"background-image":"url(../Image/photo_Placeholder.jpg"});
        body.find('.frm-data').find('#txt-img').val('');
    }

    //Update 

    tbl.on('click','tr td .btn-edit',function(){
        var tr=$(this).parents('tr');
        trIndex=tr.index();
        var eid=tr.find('td:eq(0)').text();
        if(frm_li==0){
            var ename=tr.find('td:eq(1)').text().trim();
            var eod=tr.find('td:eq(3)').text();
            var status=tr.find('td:eq(4) span').text();
            var img=tr.find('td:eq(2) img').attr('alt');
        }else if(frm_li==1){
            var ecategory_id = tr.find('td:eq(1)').data('category_id');
            var etitle = tr.find('td:eq(2)').text().trim();
            var eimg = tr.find('td:eq(3) img').attr('alt');
            var eod=tr.find('td:eq(7)').text();
            var status=tr.find('td:eq(8) span').text();
            var elocation = tr.find('td:eq(5) span').data('location');
            var eIsLive = null;
            var eliveLink = '';
            var edescription = '';
            $.ajax({
                url:'../Action/activities/getNewsByID.php',
                type:'POST',
                data:{id:eid},
                // contentType:false,
                cache:false,
                // processData:false,
                dataType:"json",
                beforeSend:function(){
                        //work before success    
                },
                success:function(data){   
                    data.forEach(element => {
                        eIsLive = element.is_live;
                        checkLive(eIsLive)
                        eliveLink = element.live_link;
                        edescription = element.description;
                    })
                }				
            }); 
        }
        else if(frm_li==2){
            var eimg=tr.find('td:eq(2) img').attr('alt');
            var eurl = tr.find('td:eq(3)').text().trim(); 
            var etype = tr.find('td:eq(4) span').data('type');
            var elocation = tr.find('td:eq(5) span').data('location');
            var status=tr.find('td:eq(6) span').text();
        }
        else if (frm_li==5){
            var equestion = tr.find('td:eq(1)').text().trim();
            var eanswer = tr.find('td:eq(2)').text().trim();
            var eod=tr.find('td:eq(3)').text();
            var status=tr.find('td:eq(4) span').text();
        }
        if(status=="Enable"){
            var status_num=1;
        }else{
            var status_num=0;
        }
        body.append(popup);
        body.append(loading);
        body.find('.popup').first().load("../Action/form/"+form_name[frm_li]+".php", function(responseTxt, statusTxt, xhr){
            if(statusTxt == "success"){

                body.find('.frm-data .btn-save-new').hide();
                body.find('.frm-data .btn-save').html('<i class="fa-regular fa-pen-to-square"></i> Update');
                body.find('.frm-data #check-upd').val(trIndex);
                body.find('.frm-data #id').val(eid);
                if(frm_li==0){
                    body.find('.frm-data #name').val(ename);
                    body.find('.frm-data #od').val(eod);
                    body.find('.frm-data #status').val(status_num);
                    body.find('.frm-data #txt-img').val(img);
                    $('.photo').css({"background-image":"url(../Action/Move_Image/"+img+")"});
                    body.find('.popup').last().remove();
                }
                else if(frm_li==1){
                    body.find('.frm-data #category_id').val(ecategory_id);
                    body.find('.frm-data #title').val(etitle);
                    body.find('.frm-data #od').val(eod);
                    body.find('.frm-data #status').val(status_num);
                    body.find('.frm-data #location').val(elocation);
                    $.ajax({
                        url:'../Action/activities/getNewsByID.php',
                        type:'POST',
                        data:{id:eid},
                        // contentType:false,
                        cache:false,
                        // processData:false,
                        dataType:"json",
                        beforeSend:function(){
                                //work before success    
                        },
                        success:function(data){   
                            data.forEach(element => {
                                eIsLive = element.is_live;
                                eliveLink = element.live_link;
                                edescription = element.description;
                            })
                            body.find('.frm-data #is_live').val(eIsLive);
                            body.find('.frm-data #live').val(eliveLink);
                            body.find('.frm-data #description').val(edescription);
                        }				
                    }); 
                    body.find('.frm-data #txt-img').val(eimg);
                    $('.photo').css({"background-image":"url(../Action/Move_Image/"+eimg+")"});
                    body.find('.popup').last().remove();
                }
                else if(frm_li==2){
                    body.find('.frm-data #status').val(status_num);
                    body.find('.frm-data #location').val(elocation);
                    body.find('.frm-data #type').val(etype);
                    body.find('.frm-data #url').val(eurl);
                    body.find('.frm-data #txt-img').val(eimg);
                    $('.photo').css({"background-image":"url(../Action/Move_Image/"+eimg+")"});
                    body.find('.popup').last().remove();
                }
                else if(frm_li==5){
                    body.find('.frm-data #question').val(equestion);
                    body.find('.frm-data #answer').val(eanswer);
                    body.find('.frm-data #od').val(eod);
                    body.find('.frm-data #status').val(status_num);
                    body.find('.popup').last().remove();
                }
            }
                
            if(statusTxt == "error")
              alert("Error: " + xhr.status + ": " + xhr.statusText);
          });
    })


    //Get auto ID

    showMain(frm_li);
    const getAutoID = ()=>{
        $.ajax({
            url:'../Action/activities/getAutoID.php',
            type:'POST',
            data:{tableName:table_array[frm_li],frm_li:frm_li},
            // contentType:false,
            cache:false,
            // processData:false,
            dataType:"json",
            beforeSend:function(){
                    //work before success    
            },
            success:function(data){   
                    //work after success  
                var getID = data['id'];
                body.find('.frm-data').find('#id').val(getID)
                if(frm_li==0 || frm_li==1 || frm_li==5){
                    body.find('.frm-data').find('#od').val(getID)
                }
                
            }				
        }); 
    }

    //Check is live 

    
    body.on('change','#is_live',function(){
        let is_live=$(this).val();
        checkLive(is_live);
    })
    const checkLive = (is_live)=>{
        if(is_live==1){
            body.find('.frm-data .box-live').hide();
        }else if(is_live==2){
            body.find('.frm-data .box-live').show();
        }
    }

    //Show side bar menu  popup
    body.on('click','.fa-bars',function(){
        body.find('.side-bar').addClass('side-bar-left');
        body.append(popup_white)
    });
    body.on('click','.popup_white',function(){
        body.find('.side-bar').removeClass('side-bar-left');
        body.find('.popup_white').remove();
    });

    $('.setting-bar').click(function(){
        $('.list-of-setting').slideToggle(150);
    })
})
</script>