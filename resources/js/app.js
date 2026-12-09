// When a form is sent, turn its button into "One moment..." so people
// know it's working and don't click twice while the server catches up.
document.addEventListener('submit', function (event) {
    // Skip it if a "Are you sure?" box was cancelled
    if (event.defaultPrevented) {
        return;
    }

    const button = event.submitter;

    if (!button || button.tagName !== 'BUTTON') {
        return;
    }

    // Wait a moment so the form is sent before the button turns off
    setTimeout(function () {
        button.disabled = true;
        button.textContent = 'One moment...';
    }, 0);
});

// Going back to a page can show the old "One moment..." button,
// so reload it fresh when that happens
window.addEventListener('pageshow', function (event) {
    if (event.persisted) {
        window.location.reload();
    }
});
