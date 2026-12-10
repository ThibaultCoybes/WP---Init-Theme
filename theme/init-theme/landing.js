(function () {
    'use strict';

    // 1. Les yeux de Gribouille suivent la souris (ou le doigt)
    var yeux = document.querySelectorAll('.oeil');
    var svg = document.querySelector('.mascotte');

    function bougerYeux(x, y) {
        if (!svg) { return; }
        var rect = svg.getBoundingClientRect();
        var echelle = rect.width / 320; // le viewBox fait 320 de large

        yeux.forEach(function (oeil) {
            var pupille = oeil.querySelector('.pupille');
            var cx = rect.left + parseFloat(oeil.dataset.cx) * echelle;
            var cy = rect.top + parseFloat(oeil.dataset.cy) * echelle;
            var angle = Math.atan2(y - cy, x - cx);
            var dist = Math.min(11, Math.hypot(x - cx, y - cy) / 12);
            pupille.setAttribute('cx', parseFloat(oeil.dataset.cx) + Math.cos(angle) * dist);
            pupille.setAttribute('cy', parseFloat(oeil.dataset.cy) + Math.sin(angle) * dist);
        });
    }

    document.addEventListener('pointermove', function (e) {
        bougerYeux(e.clientX, e.clientY);
    });

    // 2. Marqueur "humain" : ajouté au formulaire à la première vraie interaction
    //    (un robot qui poste directement n'aura jamais ce champ)
    var formulaire = document.querySelector('.formulaire');

    function marquerHumain() {
        if (!formulaire || formulaire.querySelector('input[name="js"]')) { return; }
        var champ = document.createElement('input');
        champ.type = 'hidden';
        champ.name = 'js';
        champ.value = 'ok';
        formulaire.appendChild(champ);
    }

    ['pointerdown', 'keydown', 'touchstart'].forEach(function (evt) {
        document.addEventListener(evt, marquerHumain, { once: true, passive: true });
    });
})();