export const showMain =(li)=>{
    if(li < 0){
        $('.main').hide();
    }else{
        $('.main').show();
    }
}