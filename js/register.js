// register.js
$(document).ready(function() {
    $('#registerBtn').click(function() {
        const username = $('#username').val();
        const email = $('#email').val();
        const password = $('#password').val();

        console.log('Captured values:', username, email, password);  // Debug: Check if values are grabbed

        if (!username || !email || !password) {
            $('#message').html('<p class="error">All fields are required.</p>');
            return;
        }

        console.log('Sending AJAX...');  // Debug: Confirm AJAX starts

        $.ajax({
            url: 'php/register.php',
            type: 'POST',
            data: { username: username, email: email, password: password },
            success: function(response) {
                console.log('AJAX Response:', response);  // Debug: Should show an object, not a string
                if (response.success) {
                    $('#message').html('<p class="success">Registration successful. <a href="login.html">Login here</a></p>');
                } else {
                    $('#message').html('<p class="error">' + response.message + '</p>');
                }
            },
            error: function(xhr, status, error) {
                console.log('AJAX Error:', status, error);  // Debug: Check for network issues
                $('#message').html('<p class="error">An error occurred.</p>');
            }
        });
    });
});