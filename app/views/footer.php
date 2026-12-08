</main>
<script>
function disableButton(form) {
    var btn = form.querySelector('button[type="submit"]');
    if (btn) {
        btn.disabled = true;
        btn.textContent = 'Envoi...';
    }
    return true;
}
</script>
</body>
</html>