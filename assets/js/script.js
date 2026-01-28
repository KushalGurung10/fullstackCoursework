// Live ticket quantity + / -
function adjustQty(inputId, delta){
    const input = document.getElementById(inputId);
    let val = parseInt(input.value) || 1;
    val += delta;
    if(val<1) val=1;
    input.value = val;
}
