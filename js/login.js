// login.js
$(document).ready(function() {
    $('#loginBtn').click(function() {
        const loginUsername = $('#loginUsername').val();
        const loginPassword = $('#loginPassword').val();

        console.log('Captured values:', loginUsername, loginPassword);  // Debug

        if (!loginUsername || !loginPassword) {
            $('#message').html('<p class="error">All fields are required.</p>');
            return;
        }

        console.log('Sending AJAX...');  // Debug

        $.ajax({
            url: 'php/login.php',
            type: 'POST',
            data: { username: loginUsername, password: loginPassword },
            success: function(response) {
                console.log('AJAX Response:', response);  // Debug
                if (response.success) {
                    localStorage.setItem('sessionToken', response.token);
                    window.location.href = 'profile.html';
                } else {
                    $('#message').html('<p class="error">' + response.message + '</p>');
                }
            },
            error: function(xhr, status, error) {
                console.log('AJAX Error:', status, error);  // Debug
                $('#message').html('<p class="error">An error occurred.</p>');
            }
        });
    });
});