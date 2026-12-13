</main>

<div id="offline-banner" style="display:none; position:fixed; bottom:0; left:0; right:0; background:#dc2626; color:white; padding:12px; text-align:center; font-weight:bold; z-index: 9999;">
    ⚠ Vous etes hors ligne. Verifiez votre connexion.
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // 1. Gestion du bouton d'envoi et du mode hors ligne
    window.disableButton = function(form) {
        if (!navigator.onLine) {
            return true;
        }
        var btn = form.querySelector('button[type="submit"]');
        if (btn) {
            if (!btn.getAttribute('data-original-text')) {
                btn.setAttribute('data-original-text', btn.textContent);
            }
            btn.disabled = true;
            btn.textContent = 'Envoi...';
        }
        return true;
    };

    function updateOnlineStatus() {
        var banner = document.getElementById('offline-banner');
        if (banner) {
            banner.style.display = navigator.onLine ? 'none' : 'block';
        }
    }

    window.addEventListener('online', updateOnlineStatus);
    window.addEventListener('offline', updateOnlineStatus);
    updateOnlineStatus();

    var forms = document.querySelectorAll('form');
    forms.forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (!navigator.onLine) {
                e.preventDefault();
                var btn = form.querySelector('button[type="submit"]');
                if (btn) {
                    btn.disabled = false;
                    btn.textContent = btn.getAttribute('data-original-text') || 'Enregistrer';
                }
                alert('Vous etes hors ligne. Verifiez votre connexion avant d\'envoyer.');
            }
        });
    });

    // 2. Gestion de l'œil pour afficher/masquer le mot de passe (générique)
    // Fonctionne sur TOUTES les pages : il suffit d'avoir des boutons
    // avec la classe .toggle-password et l'attribut data-target
    document.querySelectorAll('.toggle-password').forEach(function (btn) {
        // Le champ à contrôler est indiqué par data-target dans le HTML
        var input = document.getElementById(btn.getAttribute('data-target'));
        // Les icônes sont cherchées à l'intérieur de CE bouton précis
        var eyeOpen = btn.querySelector('.eye-open');
        var eyeClosed = btn.querySelector('.eye-closed');

        // Si le HTML est incomplet, on ignore ce bouton (évite une erreur JS)
        if (!input || !eyeOpen || !eyeClosed) return;

        // Met l'icône à jour d'après l'état RÉEL du champ
        function refreshIcon() {
            var isHidden = (input.type === 'password');
            eyeClosed.style.display = isHidden ? 'block' : 'none'; // caché -> œil barré
            eyeOpen.style.display = isHidden ? 'none' : 'block';   // visible -> œil ouvert
        }

        btn.addEventListener('click', function () {
            // 1) on change le type du champ
            input.type = (input.type === 'password') ? 'text' : 'password';
            // 2) on met l'icône en accord avec le nouveau type
            refreshIcon();
        });

        refreshIcon(); // état correct dès le chargement
    });

    // 3. Effet de parallaxe fluide pour l'image de fond
    var body = document.body;
    var isScrolling = false;

    window.addEventListener('scroll', function () {
        if (!isScrolling) {
            window.requestAnimationFrame(function () {
                var scrollY = window.scrollY;
                // On ajuste la position verticale du fond
                body.style.backgroundPosition = 'center calc(50% + ' + (scrollY * 0.3) + 'px)';
                isScrolling = false;
            });
            isScrolling = true;
        }
    });

});
</script>
</body>
</html>