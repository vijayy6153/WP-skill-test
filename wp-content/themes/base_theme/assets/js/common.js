
// Add class on pageLoad
jQuery(window).ready(function(){
  setInterval(function(){ 
    jQuery('body').addClass("pageLoad")
  }, 100);
});
