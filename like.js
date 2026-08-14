$(document).ready(function() {
    $('.like-btn').on('click', function() {
        var $button = $(this)

        var object_id = $button.closest('.post-info').data('object-id')

        $.ajax({
            url: "like-handler.php",
            method: 'POST',
            dataType: 'json',
            data: {
                id: object_id,
                action: "like"
            }
        })
        .done(function(response) {
            if (response.success) {
                $button.text(response.new_count)
                if (response.user_action === 'liked') {
                    $button.addClass('liked').removeClass('unliked');
                    $button.attr('aria-pressed', 'true');
                } else {
                    $button.addClass('unliked').removeClass('liked');
                    $button.attr('aria-pressed', 'false');
                }
            }

            console.log(response.message)
        })
        .fail(function(xhr, status, error) {
            console.error('Ошибка Ajax:', error)
        })
    })
})