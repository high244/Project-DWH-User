// Show comment modal when 'comment-btn' is clicked
document.querySelectorAll('.comment-btn').forEach(button => {
    button.addEventListener('click', (event) => {
        const postId = event.target.closest('.post').dataset.postId;
        document.getElementById('commentModal').style.display = 'block';
        
        // Load the comments for the selected post
        fetch(`load_comments.php?post_id=${postId}`)
            .then(response => response.text())
            .then(data => document.getElementById('commentsList').innerHTML = data);
    });
});

// Close the modal when the close button is clicked
document.querySelector('.close-btn').addEventListener('click', () => {
    document.getElementById('commentModal').style.display = 'none';
});

// Submit a new comment
document.querySelector('.submit-comment-btn').addEventListener('click', () => {
    const commentText = document.getElementById('commentInput').value;
    const postId = document.querySelector('.comment-btn').closest('.post').dataset.postId;

    if (commentText.trim() !== '') {
        fetch('post_comment.php', {
            method: 'POST',
            body: new URLSearchParams({
                'post_id': postId,
                'comment': commentText
            })
        }).then(response => {
            if (response.ok) {
                // Refresh the comments list
                fetch(`load_comments.php?post_id=${postId}`)
                    .then(response => response.text())
                    .then(data => document.getElementById('commentsList').innerHTML = data);
                document.getElementById('commentInput').value = ''; // Clear the input
            }
        });
    }
});
