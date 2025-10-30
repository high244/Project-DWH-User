$(document).ready(function() {
    // When the Edit button is clicked
    $('.edit-btn').click(function() {
        var user_id = $(this).data('id'); // Get user id
        
        // Fetch the user details from the server using AJAX
        $.ajax({
            url: 'get_user_details.php', // PHP script to fetch user details
            type: 'GET',
            data: { id: user_id },
            success: function(response) {
                var user = JSON.parse(response);
                
                // Populate the modal fields with user data
                $('#user_id').val(user.id);
                $('#full_name').val(user.full_name);
                $('#gender').val(user.gender);
                $('#phone_number').val(user.phone_number);
                $('#address').val(user.address);
                $('#status').val(user.status);
                
                // Show the modal
                $('#editUserModal').modal('show');
            }
        });
    });

    // Handle form submission to update user data
    $('#editUserForm').submit(function(e) {
        e.preventDefault();

        var formData = $(this).serialize(); // Get the form data

        // Send data to the server to update the user
        $.ajax({
            url: 'update_user.php', // PHP script to update user
            type: 'POST',
            data: formData,
            success: function(response) {
                alert(response); // Show success message
                $('#editUserModal').modal('hide'); // Close the modal
                location.reload(); // Reload the page to reflect the changes
            }
        });
    });
});
