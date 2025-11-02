jQuery(function($) {
  $('#search-input').on('input', function() {

    let valueInput = $(this).val();
    $.ajax( {
      url: $(this).attr('data-url'),
      type: 'POST',
      data: {
        action: 'test_ajax_function',
        value: valueInput,
      },
      success: function(response) {
        if($.trim($('#search-input').val()) === '') {

          $('#result').empty();
          return
        }
        $('#result').html(response.data.html)
      }
    });
  })
});

jQuery(function($) {
  $('.header__search').on('click', function() {
    var searchInput = $(this).find('.search-input')
    searchInput.addClass("active");
  })
})