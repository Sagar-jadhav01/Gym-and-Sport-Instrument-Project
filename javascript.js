/*-- this section for number conunter---*/
$(document).ready(function() {

$('.counter').each(function () {
$(this).prop('Counter',0).animate({
Counter: $(this).text()
}, {
duration: 4000,
easing: 'swing',
step: function (now) {
$(this).text(Math.ceil(now));
}
});
});

});

/*----this section for card clickble---*/
$(".card-dumbbles").click(function(){
    window.location=$(this).find("a").attr("href");
     return false;
});
$(".card-rod").click(function(){
    window.location=$(this).find("a").attr("href");
     return false;
});
$(".card-kettlebell").click(function(){
    window.location=$(this).find("a").attr("href");
     return false;
});
$(".card-bench").click(function(){
    window.location=$(this).find("a").attr("href");
     return false;
});
$(".card-4").click(function(){
    window.location=$(this).find("a").attr("href");
     return false;
});
$(".card-home-gym").click(function(){
    window.location=$(this).find("a").attr("href");
     return false;
});
$(".card-dips-station").click(function(){
    window.location=$(this).find("a").attr("href");
     return false;
});
$(".card-traidmills").click(function(){
    window.location=$(this).find("a").attr("href");
     return false;
});
$(".card-equipments").click(function(){
    window.location=$(this).find("a").attr("href");
     return false;
});

/*-- this is clickable view it--*/
$(".card-mats").click(function(){
    window.location=$(this).find("a").attr("href");
     return false;
});
