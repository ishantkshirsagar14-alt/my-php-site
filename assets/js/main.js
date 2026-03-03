$(document).ready(function() {
    // Handle Like Button Click via AJAX
    $(document).on('click', '.btn-like', function(e) {
        e.preventDefault();
        
        let btn = $(this);
        let dressId = btn.data('id');
        
        $.ajax({
            url: base_url + 'pages/like_handler.php',
            type: 'POST',
            data: { dress_id: dressId },
            dataType: 'json',
            success: function(response) {
                if(response.status === 'success') {
                    // Update like count in the UI
                    btn.siblings('.like-count').text(response.likes + ' Likes');
                    
                    // Toggle the 'liked' class to visually show state
                    if(response.action === 'liked') {
                        btn.addClass('liked');
                        btn.find('i').removeClass('fa-regular').addClass('fa-solid');
                    } else if(response.action === 'unliked') {
                        btn.removeClass('liked');
                        btn.find('i').removeClass('fa-solid').addClass('fa-regular');
                    }
                } else if(response.status === 'unauthorized') {
                    alert('Please log in to like this design!');
                    window.location.href = base_url + 'pages/login.php';
                } else {
                    alert(response.message);
                }
            },
            error: function(xhr, status, error) {
                console.error("AJAX Error:", error);
            }
        });
    });

    // Auto-dismiss alerts after 4 seconds
    window.setTimeout(function() {
        $(".alert-auto-dismiss").fadeTo(500, 0).slideUp(500, function(){
            $(this).remove(); 
        });
    }, 4000);
});
