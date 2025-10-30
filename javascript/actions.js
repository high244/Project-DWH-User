document.querySelectorAll('.action-btn').forEach(button => {
    button.addEventListener('click', function () {
        const postId = this.dataset.postId;
        const actionType = this.dataset.actionType;

        fetch('actions.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                post_id: postId,
                user_id: 1, // ID pengguna (hardcoded untuk sementara)
                action_type: actionType
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                alert('Action recorded!');
            }
        });
    });
});
