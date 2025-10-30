// Check if the success query parameter is present in the URL
window.onload = function() {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('success') === 'true') {
        // Trigger the modal to open
        const myModal = new bootstrap.Modal(document.getElementById('announcementModal'));
        myModal.show();
    }
};
