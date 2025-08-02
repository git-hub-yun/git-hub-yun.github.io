var t = setInterval(function() {
  var date = new Date();
  var hours = date.getHours() % 12;
  var minutes = date.getMinutes();
  var seconds = date.getSeconds();
  
  //var minutes = 42;
  //var seconds = 42;
  $('.clock').each(function() {
    $(this).find('span').removeClass('active active-minute active-second')

    $(this).find('.hours span').eq(hours - 1).addClass('active');
    $(this).find('.minutes span').eq(minutes).addClass('active-minute');
    $(this).find('.minutes span').eq(seconds).addClass('active-second');
  });
  
}, 1000);