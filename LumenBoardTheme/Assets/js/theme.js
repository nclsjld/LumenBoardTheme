(function () {
    'use strict';
    // Close modal when clicking on the backdrop (#modal-overlay) outside #modal-box
    document.addEventListener('click', function (e) {
        var overlay = document.getElementById('modal-overlay');
        if (overlay && e.target === overlay) {
            var btn = document.getElementById('modal-close-button');
            if (btn) { btn.click(); }
        }
    });
}());
