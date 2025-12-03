<script>
(function () {
    'use strict';
    document.addEventListener('click', function (e) {
        var overlay = document.getElementById('modal-overlay');
        /* Ferme la modale si le clic est directement sur le backdrop
           (pas sur #modal-box ni sur un élément enfant) */
        if (overlay && e.target === overlay) {
            var btn = document.getElementById('modal-close-button');
            if (btn) { btn.click(); }
        }
    });
}());
</script>
