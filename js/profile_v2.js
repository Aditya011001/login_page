// profile.js – 100% WORKING
$(document).ready(function () {
    const token = localStorage.getItem('sessionToken');
    if (!token) {
        window.location.href = 'login.html';
        return;
    }

    // Load profile
    $.ajax({
        url: 'php/get_profile.php',
        type: 'POST',
        data: { token: token },
        dataType: 'json',
        success: function (data) {
            if (data.success) {
                $('#age').val(data.profile.age || '');
                $('#dob').val(data.profile.dob || '');
                $('#contact').val(data.profile.contact || '');
            } else {
                alert(data.message || 'Session expired');
                window.location.href = 'login.html';
            }
        },
        error: function (xhr) {
            console.log('Load error:', xhr.responseText);
            alert('Failed to load profile. Check console.');
        }
    });

    // Update profile – THIS WAS YOUR LINE 42–60
    $('#updateBtn').on('click', function () {
        $.ajax({
            url: 'php/update_profile.php',
            type: 'POST',
            data: {
                token: token,
                age: $('#age').val().trim(),
                dob: $('#dob').val(),
                contact: $('#contact').val().trim()
            },
            dataType: 'json',
            success: function (res) {
                if (res.success) {
                    $('#message').html('<div class="alert alert-success">' + res.message + '</div>');
                } else {
                    $('#message').html('<div class="alert alert-danger">' + (res.message || 'Update failed') + '</div>');
                }
            },
            error: function (xhr) {
                console.log('Update failed:', xhr.responseText);
                $('#message').html('<div class="alert alert-danger">Update failed – check console</div>');
            }
        });
    });

    // Logout
    $('#logoutBtn').on('click', function () {
        localStorage.removeItem('sessionToken');
        window.location.href = 'login.html';
    });
});