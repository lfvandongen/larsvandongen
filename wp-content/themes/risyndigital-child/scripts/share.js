// Share button in the header.
document.querySelectorAll('[data-risyn-share]').forEach((button) => {
    button.addEventListener('click', (event) => {
        event.preventDefault();
        if (!navigator.share) {
            alert('Sharing is not supported on this browser.');
            return;
        }
        navigator.share({ title: document.title, url: location.href }).catch((error) => {
            if (error.name !== 'AbortError') {
                console.error('Sharing failed:', error);
            }
        });
    });
});
